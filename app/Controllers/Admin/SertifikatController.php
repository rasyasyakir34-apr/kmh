<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\CertificateService;
use App\Libraries\NotificationService;
use App\Models\CertificateRecipientModel;
use App\Models\CertificateRequestModel;
use App\Models\CertificateRevisionModel;
use App\Models\OrganizationModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use Throwable;

class SertifikatController extends BaseController
{
    public function __construct()
    {
        helper(['form', 'url', 'asset']);
        CertificateService::ensureSchema();
    }

    private function currentUser(): array
    {
        return (array) (session('user') ?? []);
    }

    private function isAdminRole(): bool
    {
        $role = $this->currentUser()['role'] ?? '';
        return in_array($role, ['admin', 'wadir'], true);
    }

    private function authorizeRequest(int $id): ?array
    {
        $reqModel = new CertificateRequestModel();
        $row      = $reqModel
            ->select('certificate_requests.*, organizations.name AS org_name, organizations.type AS org_type, users.name AS submitter_name')
            ->join('organizations', 'organizations.id = certificate_requests.organization_id', 'left')
            ->join('users', 'users.id = certificate_requests.user_id', 'left')
            ->find($id);

        if (! $row) {
            throw PageNotFoundException::forPageNotFound('Pengajuan sertifikat tidak ditemukan.');
        }

        $user = $this->currentUser();
        if (($user['role'] ?? '') === 'mahasiswa') {
            $myOrgId = (int) ($user['organization_id'] ?? 0);
            if ($myOrgId <= 0 || (int) $row['organization_id'] !== $myOrgId) {
                return null;
            }
        }

        return $row;
    }

    public function index()
    {
        $user     = $this->currentUser();
        $isOrmawa = ($user['role'] ?? '') === 'mahasiswa';
        $status   = trim((string) ($this->request->getGet('status') ?? ''));

        $model = new CertificateRequestModel();
        $builder = $model
            ->select('certificate_requests.*, organizations.name AS org_name, organizations.type AS org_type, users.name AS submitter_name')
            ->join('organizations', 'organizations.id = certificate_requests.organization_id', 'left')
            ->join('users', 'users.id = certificate_requests.user_id', 'left')
            ->orderBy('certificate_requests.id', 'DESC');

        if ($isOrmawa) {
            $myOrgId = (int) ($user['organization_id'] ?? 0);
            $builder->where('certificate_requests.organization_id', $myOrgId);
        }

        if ($status !== '' && in_array($status, ['lpj_pending', 'revision_needed', 'lpj_approved', 'excel_submitted', 'generated'], true)) {
            $builder->where('certificate_requests.status', $status);
        }

        $items = $builder->findAll(200);

        // Hitung jumlah penerima per request (prioritaskan jumlah aktual di DB atau recipient_total arsip GDrive)
        $counts = [];
        if (! empty($items)) {
            $ids = array_column($items, 'id');
            $recRows = (new CertificateRecipientModel())
                ->select('request_id, COUNT(*) AS total')
                ->whereIn('request_id', $ids)
                ->groupBy('request_id')
                ->findAll();
            foreach ($recRows as $r) {
                $counts[(int) $r['request_id']] = (int) $r['total'];
            }
            foreach ($items as $it) {
                $rid = (int) $it['id'];
                if (empty($counts[$rid]) && ! empty($it['recipient_total'])) {
                    $counts[$rid] = (int) $it['recipient_total'];
                }
            }
        }

        return view('admin/sertifikat/index', [
            'title'           => $isOrmawa ? 'Pengajuan Sertifikat, Proposal & LPJ Ormawa' : 'Verifikasi Proposal, LPJ & Generate Sertifikat',
            'activeNav'       => 'sertifikat',
            'items'           => $items,
            'recipientCounts' => $counts,
            'isOrmawa'        => $isOrmawa,
            'isSuperAdmin'    => ($user['role'] ?? '') === 'admin',
            'activeStatus'    => $status,
            'sheetLinks'      => $isOrmawa ? CertificateService::googleSheetLinks() : [],
        ]);
    }

    public function create()
    {
        $user     = $this->currentUser();
        $isOrmawa = ($user['role'] ?? '') === 'mahasiswa';
        if (! $isOrmawa) {
            return redirect()->to(base_url('admin/sertifikat'))
                ->with('error', 'Pengajuan sertifikat, Proposal & LPJ hanya dilakukan oleh akun Ormawa.');
        }

        return view('admin/sertifikat/create', [
            'title'      => 'Ajukan Sertifikat (Upload Proposal & LPJ)',
            'activeNav'  => 'sertifikat',
            'isOrmawa'   => true,
            'orgs'       => [],
            'sheetLinks' => CertificateService::googleSheetLinks(),
        ]);
    }

    public function store()
    {
        $user     = $this->currentUser();
        $isOrmawa = ($user['role'] ?? '') === 'mahasiswa';
        if (! $isOrmawa) {
            return redirect()->to(base_url('admin/sertifikat'))
                ->with('error', 'Pengajuan sertifikat, Proposal & LPJ hanya dilakukan oleh akun Ormawa.');
        }
        $orgId = (int) ($user['organization_id'] ?? 0);

        if ($orgId <= 0) {
            return redirect()->back()->withInput()->with('error', 'Akun Anda belum tertaut ke organisasi mahasiswa.');
        }

        $rules = [
            'program_name'       => 'required|min_length[3]|max_length[200]',
            'event_date'         => 'permit_empty|valid_date[Y-m-d]',
            'description'        => 'permit_empty|max_length[2000]',
            'proposal_gdrive_url'=> 'permit_empty|valid_url_strict|max_length[500]',
            'lpj_gdrive_url'     => 'permit_empty|valid_url_strict|max_length[500]',
            'proposal_file'      => 'permit_empty|max_size[proposal_file,10240]|ext_in[proposal_file,pdf,doc,docx]',
            'lpj_file'           => 'permit_empty|max_size[lpj_file,10240]|ext_in[lpj_file,pdf,doc,docx]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $propLink     = trim((string) ($this->request->getPost('proposal_gdrive_url') ?? ''));
        $lpjLink      = trim((string) ($this->request->getPost('lpj_gdrive_url') ?? ''));
        $proposalFile = $this->request->getFile('proposal_file');
        $lpjFile      = $this->request->getFile('lpj_file');
        $hasProposal  = $proposalFile && $proposalFile->isValid() && ! $proposalFile->hasMoved();
        $hasLpj       = $lpjFile && $lpjFile->isValid() && ! $lpjFile->hasMoved();

        if (! $hasProposal && ! $hasLpj && $propLink === '' && $lpjLink === '') {
            return redirect()->back()->withInput()
                ->with('error', 'Harap isi Link Google Drive atau unggah minimal satu berkas: Proposal dan/atau LPJ.');
        }

        $proposalPath = null;
        $proposalName = null;
        if ($hasProposal) {
            $proposalName = $proposalFile->getClientName();
            $proposalPath = save_uploaded_media($proposalFile, 'sertifikat_proposal');
            if (! $proposalPath) {
                return redirect()->back()->withInput()->with('error', 'Gagal mengunggah file Proposal.');
            }
        }

        $lpjPath = null;
        $lpjName = null;
        if ($hasLpj) {
            $lpjName = $lpjFile->getClientName();
            $lpjPath = save_uploaded_media($lpjFile, 'sertifikat_lpj');
            if (! $lpjPath) {
                return redirect()->back()->withInput()->with('error', 'Gagal mengunggah file LPJ.');
            }
        }

        $programName = trim((string) $this->request->getPost('program_name'));
        $now         = date('Y-m-d H:i:s');
        $reqModel    = new CertificateRequestModel();
        $reqModel->insert([
            'organization_id'        => $orgId,
            'user_id'                => (int) ($user['id'] ?? 0),
            'program_name'           => $programName,
            'event_date'             => $this->request->getPost('event_date') ?: null,
            'description'            => trim((string) ($this->request->getPost('description') ?? '')),
            'proposal_file_path'     => $proposalPath,
            'proposal_original_name' => $proposalName,
            'proposal_gdrive_url'    => $propLink !== '' ? $propLink : null,
            'lpj_file_path'          => $lpjPath,
            'lpj_original_name'      => $lpjName,
            'lpj_gdrive_url'         => $lpjLink !== '' ? $lpjLink : null,
            'status'                 => 'lpj_pending',
        ]);
        $reqId = (int) $reqModel->getInsertID();

        $uploadedLabels = [];
        if ($proposalPath || $propLink !== '') $uploadedLabels[] = 'Proposal';
        if ($lpjPath || $lpjLink !== '')       $uploadedLabels[] = 'LPJ';
        $labelStr = implode(' & ', $uploadedLabels);

        (new CertificateRevisionModel())->insert([
            'request_id'      => $reqId,
            'sender_user_id'  => (int) ($user['id'] ?? 0),
            'sender_role'     => (string) ($user['role'] ?? 'mahasiswa'),
            'action_type'     => 'submit_lpj',
            'section_note'    => 'Pengajuan Awal (' . $labelStr . ')',
            'message'         => 'Berkas ' . $labelStr . ' program kerja telah diunggah untuk diverifikasi admin.',
            'attachment_path' => $lpjPath ?: $proposalPath,
            'attachment_name' => $lpjName ?: $proposalName,
            'created_at'      => $now,
        ]);

        $orgLabel = trim((string) ($user['org_name'] ?? $user['name'] ?? 'Ormawa'));
        NotificationService::notifyAdmins(
            'sertifikat_submit',
            'Pengajuan Sertifikat Baru (' . $labelStr . ')',
            $orgLabel . ' mengajukan ' . $labelStr . ' untuk kegiatan "' . $programName . '".',
            'admin/sertifikat/' . $reqId
        );

        return redirect()->to(base_url("admin/sertifikat/{$reqId}"))
            ->with('success', 'Pengajuan sertifikat (' . $labelStr . ') berhasil dikirim. Menunggu review admin.');
    }

    public function show(int $id)
    {
        $row = $this->authorizeRequest($id);
        if ($row === null) {
            return redirect()->to(base_url('admin/sertifikat'))->with('error', 'Akses ditolak.');
        }

        $user     = $this->currentUser();
        $isOrmawa = ($user['role'] ?? '') === 'mahasiswa';

        $revisions = (new CertificateRevisionModel())
            ->select('certificate_revisions.*, users.name AS sender_name')
            ->join('users', 'users.id = certificate_revisions.sender_user_id', 'left')
            ->where('request_id', $id)
            ->orderBy('certificate_revisions.id', 'ASC')
            ->findAll();

        $recipients = (new CertificateRecipientModel())
            ->where('request_id', $id)
            ->orderBy('id', 'ASC')
            ->findAll();

        $sec = CertificateService::getSecuritySettings();

        return view('admin/sertifikat/show', [
            'title'      => 'Detail Pengajuan Sertifikat',
            'activeNav'  => 'sertifikat',
            'row'        => $row,
            'revisions'  => $revisions,
            'recipients' => $recipients,
            'isOrmawa'   => $isOrmawa,
            'isAdmin'    => $this->isAdminRole(),
            'sheetLinks' => $isOrmawa ? CertificateService::googleSheetLinks() : [],
            'director'   => [
                'name'    => $sec['director_name'] ?? '',
                'nip'     => $sec['director_nip'] ?? '',
                'title'   => $sec['director_title'] ?? '',
                'has_ttd' => ! empty($sec['director_signature_image']),
            ],
            'gdriveConfig' => [
                'has_webhook' => trim((string) ($sec['gdrive_webhook_url'] ?? '')) !== '',
                'folder_url'  => trim((string) ($sec['gdrive_folder_url'] ?? '')),
            ],
        ]);
    }

    /**
     * Admin ACC LPJ langsung agar Ormawa bisa lanjut mengunggah Excel daftar nama sertifikat.
     */
    public function approveLpj(int $id)
    {
        if (! $this->isAdminRole()) {
            return redirect()->to(base_url("admin/sertifikat/{$id}"))->with('error', 'Hanya admin yang dapat menyetujui LPJ.');
        }

        $row  = $this->authorizeRequest($id);
        $user = $this->currentUser();
        $note = trim((string) ($this->request->getPost('admin_notes') ?? ''));
        $now  = date('Y-m-d H:i:s');

        (new CertificateRequestModel())->update($id, [
            'status'           => 'lpj_approved',
            'revision_section' => null,
            'admin_notes'      => $note !== '' ? $note : 'Proposal/LPJ disetujui. Silakan lanjut unggah file Excel daftar nama penerima sertifikat.',
            'reviewed_by'      => (int) ($user['id'] ?? 0),
            'reviewed_at'      => $now,
        ]);

        (new CertificateRevisionModel())->insert([
            'request_id'     => $id,
            'sender_user_id' => (int) ($user['id'] ?? 0),
            'sender_role'    => (string) ($user['role'] ?? 'admin'),
            'action_type'    => 'approve_lpj',
            'section_note'   => 'Proposal & LPJ Disetujui (ACC)',
            'message'        => $note !== '' ? $note : 'Berkas Proposal/LPJ disetujui oleh admin. Ormawa dapat mengunggah daftar nama peserta (.xlsx/.csv).',
            'created_at'     => $now,
        ]);

        NotificationService::notifyOrmawa(
            (int) ($row['organization_id'] ?? 0),
            'sertifikat_approved',
            'Proposal & LPJ Disetujui (ACC)',
            'Pengajuan "' . ($row['program_name'] ?? '') . '" telah disetujui admin. Silakan lanjut unggah daftar nama Excel.',
            'admin/sertifikat/' . $id
        );

        return redirect()->to(base_url("admin/sertifikat/{$id}"))
            ->with('success', 'Proposal/LPJ berhasil di-ACC. Ormawa kini dapat mengirim Excel daftar nama.');
    }

    /**
     * Admin mengirim catatan revisi (bagian mana yang direvisi + catatan detail).
     */
    public function requestRevision(int $id)
    {
        if (! $this->isAdminRole()) {
            return redirect()->to(base_url("admin/sertifikat/{$id}"))->with('error', 'Hanya admin yang dapat meminta revisi.');
        }

        $row = $this->authorizeRequest($id);

        $rules = [
            'revision_section' => 'required|min_length[2]|max_length[200]',
            'admin_notes'      => 'required|min_length[3]|max_length[3000]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $user    = $this->currentUser();
        $section = trim((string) $this->request->getPost('revision_section'));
        $notes   = trim((string) $this->request->getPost('admin_notes'));
        $now     = date('Y-m-d H:i:s');

        (new CertificateRequestModel())->update($id, [
            'status'           => 'revision_needed',
            'revision_section' => $section,
            'admin_notes'      => $notes,
            'reviewed_by'      => (int) ($user['id'] ?? 0),
            'reviewed_at'      => $now,
        ]);

        (new CertificateRevisionModel())->insert([
            'request_id'     => $id,
            'sender_user_id' => (int) ($user['id'] ?? 0),
            'sender_role'    => (string) ($user['role'] ?? 'admin'),
            'action_type'    => 'request_revision',
            'section_note'   => $section,
            'message'        => $notes,
            'created_at'     => $now,
        ]);

        NotificationService::notifyOrmawa(
            (int) ($row['organization_id'] ?? 0),
            'sertifikat_revision',
            'Revisi Diperlukan: ' . $section,
            'Admin meminta revisi pada "' . ($row['program_name'] ?? '') . '": ' . $notes,
            'admin/sertifikat/' . $id
        );

        return redirect()->to(base_url("admin/sertifikat/{$id}"))
            ->with('success', 'Catatan revisi berhasil dikirim ke Ormawa.');
    }

    /**
     * Ormawa membalas revisi admin / melengkapi berkas Proposal & LPJ perbaikan.
     */
    public function replyRevision(int $id)
    {
        $user = $this->currentUser();
        if (($user['role'] ?? '') !== 'mahasiswa') {
            return redirect()->to(base_url("admin/sertifikat/{$id}"))->with('error', 'Balasan revisi hanya dilakukan oleh akun Ormawa.');
        }

        $row = $this->authorizeRequest($id);
        if ($row === null) {
            return redirect()->to(base_url('admin/sertifikat'))->with('error', 'Akses ditolak.');
        }

        $rules = [
            'reply_message'       => 'required|min_length[3]|max_length[3000]',
            'proposal_gdrive_url' => 'permit_empty|valid_url_strict|max_length[500]',
            'lpj_gdrive_url'      => 'permit_empty|valid_url_strict|max_length[500]',
            'proposal_file'       => 'permit_empty|max_size[proposal_file,10240]|ext_in[proposal_file,pdf,doc,docx]',
            'lpj_file'            => 'permit_empty|max_size[lpj_file,10240]|ext_in[lpj_file,pdf,doc,docx]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $user     = $this->currentUser();
        $message  = trim((string) $this->request->getPost('reply_message'));
        $propLink = trim((string) ($this->request->getPost('proposal_gdrive_url') ?? ''));
        $lpjLink  = trim((string) ($this->request->getPost('lpj_gdrive_url') ?? ''));
        $now      = date('Y-m-d H:i:s');

        $updateData = [
            'status' => 'lpj_pending',
        ];
        if ($propLink !== '') {
            $updateData['proposal_gdrive_url'] = $propLink;
        }
        if ($lpjLink !== '') {
            $updateData['lpj_gdrive_url'] = $lpjLink;
        }
        $attachPath = null;
        $attachName = null;

        $proposalFile = $this->request->getFile('proposal_file');
        if ($proposalFile && $proposalFile->isValid() && ! $proposalFile->hasMoved()) {
            $propName = $proposalFile->getClientName();
            $savedProp = save_uploaded_media($proposalFile, 'sertifikat_proposal', $row['proposal_file_path'] ?? null);
            if ($savedProp) {
                $updateData['proposal_file_path']     = $savedProp;
                $updateData['proposal_original_name'] = $propName;
                $attachPath                           = $savedProp;
                $attachName                           = $propName;
            }
        }

        $lpjFile = $this->request->getFile('lpj_file');
        if ($lpjFile && $lpjFile->isValid() && ! $lpjFile->hasMoved()) {
            $lpjName  = $lpjFile->getClientName();
            $savedLpj = save_uploaded_media($lpjFile, 'sertifikat_lpj', $row['lpj_file_path'] ?? null);
            if ($savedLpj) {
                $updateData['lpj_file_path']     = $savedLpj;
                $updateData['lpj_original_name'] = $lpjName;
                $attachPath                      = $savedLpj;
                $attachName                      = $lpjName;
            }
        }

        (new CertificateRequestModel())->update($id, $updateData);

        (new CertificateRevisionModel())->insert([
            'request_id'      => $id,
            'sender_user_id'  => (int) ($user['id'] ?? 0),
            'sender_role'     => (string) ($user['role'] ?? 'mahasiswa'),
            'action_type'     => 'reply_revision',
            'section_note'    => $row['revision_section'] ?? 'Perbaikan Proposal / LPJ',
            'message'         => $message,
            'attachment_path' => $attachPath,
            'attachment_name' => $attachName,
            'created_at'      => $now,
        ]);

        $orgLabel = trim((string) ($row['org_name'] ?? $user['org_name'] ?? 'Ormawa'));
        NotificationService::notifyAdmins(
            'sertifikat_reply',
            'Balasan Revisi dari Ormawa',
            $orgLabel . ' mengirim perbaikan Proposal/LPJ untuk "' . ($row['program_name'] ?? '') . '".',
            'admin/sertifikat/' . $id
        );

        return redirect()->to(base_url("admin/sertifikat/{$id}"))
            ->with('success', 'Balasan & berkas perbaikan Proposal/LPJ berhasil dikirim ke admin.');
    }

    /**
     * Download template Excel (.xlsx) untuk daftar nama penerima sertifikat.
     */
    public function downloadTemplateExcel()
    {
        $bytes = CertificateService::buildTemplateXlsxBytes();
        return $this->response
            ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->setHeader('Content-Disposition', 'attachment; filename="template_daftar_sertifikat_polsri.xlsx"')
            ->setBody($bytes);
    }

    /**
     * Ormawa mengunggah file Excel (.xlsx / .csv) berisi daftar nama penerima sertifikat setelah LPJ ACC.
     */
    public function uploadExcel(int $id)
    {
        $user = $this->currentUser();
        if (($user['role'] ?? '') !== 'mahasiswa') {
            return redirect()->to(base_url("admin/sertifikat/{$id}"))->with('error', 'Upload daftar nama Excel hanya dilakukan oleh akun Ormawa.');
        }

        $row = $this->authorizeRequest($id);
        if ($row === null) {
            return redirect()->to(base_url('admin/sertifikat'))->with('error', 'Akses ditolak.');
        }

        if (! in_array($row['status'], ['lpj_approved', 'excel_submitted'], true)) {
            return redirect()->to(base_url("admin/sertifikat/{$id}"))
                ->with('error', 'LPJ harus di-ACC admin terlebih dahulu sebelum mengunggah daftar nama.');
        }

        $rules = [
            'excel_gdrive_url' => 'permit_empty|valid_url_strict|max_length[500]',
            'recipient_total'  => 'permit_empty|is_natural|less_than_equal_to[100000]',
            'excel_file'       => 'permit_empty|max_size[excel_file,5120]|ext_in[excel_file,xlsx,csv]',
            'excel_file_2'     => 'permit_empty|max_size[excel_file_2,5120]|ext_in[excel_file_2,xlsx,csv]',
            'excel_file_3'     => 'permit_empty|max_size[excel_file_3,5120]|ext_in[excel_file_3,xlsx,csv]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $excelGdriveUrl = trim((string) ($this->request->getPost('excel_gdrive_url') ?? ''));
        $inputTotal     = (int) ($this->request->getPost('recipient_total') ?? 0);

        $excelInputs = [
            'excel_file'   => ['name_col' => 'excel_original_name'],
            'excel_file_2' => ['name_col' => 'excel_2_original_name'],
            'excel_file_3' => ['name_col' => 'excel_3_original_name'],
        ];

        $parsedAll   = [];
        $updateExcel = ['status' => 'excel_submitted'];
        if ($excelGdriveUrl !== '') {
            $updateExcel['excel_gdrive_url'] = $excelGdriveUrl;
        }
        $uploadedCnt = 0;

        foreach ($excelInputs as $field => $cols) {
            $file = $this->request->getFile($field);
            if (! $file || ! $file->isValid() || $file->hasMoved()) {
                continue;
            }
            $origName = $file->getClientName();
            $ext      = strtolower($file->getExtension() ?: pathinfo($origName, PATHINFO_EXTENSION));
            $tmpPath  = $file->getTempName();

            try {
                $parsed = CertificateService::parseSpreadsheetRecipients($tmpPath, $ext);
            } catch (Throwable $e) {
                return redirect()->back()->with('error', 'Gagal membaca ' . $origName . ': ' . $e->getMessage());
            }

            // Parsing langsung dari file sementara tanpa menyimpan blob biner Excel ke DB agar database tetap ringan
            $parsedAll = array_merge($parsedAll, $parsed);
            $updateExcel[$cols['name_col']] = $origName;
            $uploadedCnt++;
        }

        if ($uploadedCnt === 0 && $excelGdriveUrl === '') {
            return redirect()->back()->withInput()
                ->with('error', 'Harap isi Link Google Sheets/Drive daftar nama ATAU unggah minimal 1 file Excel (.xlsx/.csv).');
        }

        $now  = date('Y-m-d H:i:s');
        $user = $this->currentUser();

        $totalRecipients = ! empty($parsedAll) ? count($parsedAll) : $inputTotal;
        $updateExcel['recipient_total'] = $totalRecipients;

        $recModel = new CertificateRecipientModel();
        if (! empty($parsedAll)) {
            $recModel->where('request_id', $id)->delete();

            $batch = [];
            foreach ($parsedAll as $p) {
                $batch[] = [
                    'request_id'        => $id,
                    'recipient_name'    => $p['recipient_name'],
                    'role_label'        => $p['role_label'],
                    'identifier_no'     => $p['identifier_no'],
                    'certificate_no'    => null,
                    'verification_code' => 'PENDING-' . strtoupper(bin2hex(random_bytes(8))),
                    'digital_signature' => '',
                    'created_at'        => $now,
                ];
            }
            foreach (array_chunk($batch, 500) as $chunk) {
                $recModel->insertBatch($chunk);
            }
        }

        (new CertificateRequestModel())->update($id, $updateExcel);

        $revMsg = $uploadedCnt > 0
            ? ($uploadedCnt . ' file Excel daftar nama (' . count($parsedAll) . ' penerima) berhasil diajukan.')
            : ('Link Google Drive/Sheets daftar nama sertifikat diajukan (' . ($totalRecipients > 0 ? $totalRecipients . ' penerima' : 'tanpa menyimpan file ke DB') . ').');

        (new CertificateRevisionModel())->insert([
            'request_id'     => $id,
            'sender_user_id' => (int) ($user['id'] ?? 0),
            'sender_role'    => (string) ($user['role'] ?? 'mahasiswa'),
            'action_type'    => 'submit_excel',
            'section_note'   => $uploadedCnt > 0 ? ('Daftar Nama Excel (' . $uploadedCnt . ' File)') : 'Link Google Drive Daftar Nama',
            'message'        => $revMsg,
            'created_at'     => $now,
        ]);

        $orgLabel = trim((string) ($row['org_name'] ?? $user['org_name'] ?? 'Ormawa'));
        NotificationService::notifyAdmins(
            'sertifikat_excel',
            'Daftar Nama Sertifikat Diajukan',
            $orgLabel . ' mengirim daftar nama untuk "' . ($row['program_name'] ?? '') . '" (' . ($totalRecipients > 0 ? $totalRecipients . ' peserta' : 'via Google Drive') . ').',
            'admin/sertifikat/' . $id
        );

        return redirect()->to(base_url("admin/sertifikat/{$id}"))
            ->with('success', $revMsg . ' Menunggu admin memproses sertifikat ke Google Drive.');
    }

    /**
     * Admin menerbitkan sertifikat via Link Google Drive (tanpa memenuhi database dengan ribuan PDF/baris).
     */
    public function saveGdriveCertificate(int $id)
    {
        if (! $this->isAdminRole()) {
            return redirect()->to(base_url("admin/sertifikat/{$id}"))->with('error', 'Hanya admin yang dapat menerbitkan link Google Drive sertifikat.');
        }

        $row = $this->authorizeRequest($id);
        $rules = [
            'gdrive_cert_url' => 'required|valid_url_strict|max_length[500]',
            'recipient_total' => 'permit_empty|is_natural|less_than_equal_to[100000]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $gdriveUrl  = trim((string) $this->request->getPost('gdrive_cert_url'));
        $totalInput = (int) ($this->request->getPost('recipient_total') ?? 0);
        $purgeDb    = (bool) $this->request->getPost('purge_db');
        $user       = $this->currentUser();
        $sec        = CertificateService::getSecuritySettings();
        $now        = date('Y-m-d H:i:s');

        $currentDbCount = (int) (new CertificateRecipientModel())->where('request_id', $id)->countAllResults();
        $finalTotal     = $totalInput > 0 ? $totalInput : max((int) ($row['recipient_total'] ?? 0), $currentDbCount);

        (new CertificateRequestModel())->update($id, [
            'status'          => 'generated',
            'gdrive_cert_url' => $gdriveUrl,
            'recipient_total' => $finalTotal,
            'signed_by'       => (int) ($user['id'] ?? 0),
            'signed_at'       => $row['signed_at'] ?: $now,
            'director_name'   => $row['director_name'] ?: ($sec['director_name'] ?? ''),
            'director_nip'    => $row['director_nip'] ?: ($sec['director_nip'] ?? ''),
            'director_title'  => $row['director_title'] ?: ($sec['director_title'] ?? 'Direktur Politeknik Negeri Sriwijaya'),
        ]);

        $purgedMsg = '';
        if ($purgeDb) {
            $removed   = CertificateService::purgeDbPayloadForRequest($id, $row, true, true);
            $purgedMsg = " ({$removed} baris penerima & lampiran file dibersihkan dari DB)";
        }

        (new CertificateRevisionModel())->insert([
            'request_id'     => $id,
            'sender_user_id' => (int) ($user['id'] ?? 0),
            'sender_role'    => (string) ($user['role'] ?? 'admin'),
            'action_type'    => 'generate',
            'section_note'   => 'Sertifikat Terbit di Google Drive',
            'message'        => 'Link Google Drive sertifikat telah diterbitkan oleh admin: ' . $gdriveUrl . $purgedMsg,
            'created_at'     => $now,
        ]);

        NotificationService::notifyOrmawa(
            (int) ($row['organization_id'] ?? 0),
            'sertifikat_generated',
            'Sertifikat Tersedia di Google Drive',
            'Sertifikat untuk "' . ($row['program_name'] ?? '') . '" telah tersedia di Google Drive dan siap diunduh.',
            'admin/sertifikat/' . $id
        );

        return redirect()->to(base_url("admin/sertifikat/{$id}"))
            ->with('success', 'Link Google Drive sertifikat berhasil disimpan' . $purgedMsg . '.');
    }

    /**
     * Bersihkan data penerima & blob file dari database setelah arsip sertifikat aman di Google Drive.
     */
    public function purgeDb(int $id)
    {
        if (! $this->isAdminRole()) {
            return redirect()->to(base_url("admin/sertifikat/{$id}"))->with('error', 'Hanya admin yang dapat membersihkan cache database.');
        }

        $row = $this->authorizeRequest($id);
        if (empty($row['gdrive_cert_url'])) {
            return redirect()->to(base_url("admin/sertifikat/{$id}"))
                ->with('error', 'Simpan Link Google Drive Sertifikat terlebih dahulu sebelum membersihkan data di database.');
        }

        $removed = CertificateService::purgeDbPayloadForRequest($id, $row, true, true);

        return redirect()->to(base_url("admin/sertifikat/{$id}"))
            ->with('success', "Berhasil membersihkan {$removed} baris penerima & berkas lampiran dari database. Link Google Drive tetap aman.");
    }

    /**
     * Admin menekan tombol Generate Sertifikat dengan validasi PIN Keamanan Admin & TTD Digital Direktur.
     */
    public function generate(int $id)
    {
        if (! $this->isAdminRole()) {
            return redirect()->to(base_url("admin/sertifikat/{$id}"))->with('error', 'Hanya admin yang dapat melakukan generate sertifikat.');
        }

        $row = $this->authorizeRequest($id);
        $pin = (string) ($this->request->getPost('security_pin') ?? '');

        if (! CertificateService::verifyAdminPin($pin)) {
            return redirect()->to(base_url("admin/sertifikat/{$id}"))
                ->with('error', 'Sandi PIN keamanan admin salah. Proses generate dan penandatanganan digital dibatalkan.');
        }

        if (! in_array($row['status'], ['excel_submitted', 'generated'], true)) {
            return redirect()->to(base_url("admin/sertifikat/{$id}"))
                ->with('error', 'Daftar nama Excel belum diajukan oleh Ormawa.');
        }

        $recModel   = new CertificateRecipientModel();
        $recipients = $recModel->where('request_id', $id)->orderBy('id', 'ASC')->findAll();
        if (empty($recipients)) {
            return redirect()->to(base_url("admin/sertifikat/{$id}"))
                ->with('error', 'Daftar penerima sertifikat masih kosong.');
        }

        $sec       = CertificateService::getSecuritySettings();
        $secret    = (string) $sec['signing_secret'];
        $dirName   = (string) $sec['director_name'];
        $dirNip    = (string) ($sec['director_nip'] ?? '');
        $dirTitle  = (string) ($sec['director_title'] ?? 'Direktur Politeknik Negeri Sriwijaya');
        $signedAt  = date('Y-m-d H:i:s');
        $year      = date('Y');
        $user      = $this->currentUser();

        $signedCount = count($recipients);
        $updateRows  = [];
        foreach ($recipients as $idx => $rec) {
            $seq       = $idx + 1;
            $certNo    = sprintf('%03d/SRT-KMH/%d/%s', $seq, $id, $year);
            $vCode     = 'POLSRI-' . strtoupper(bin2hex(random_bytes(5)));
            $signature = CertificateService::computeSignature([
                'certificate_no'    => $certNo,
                'recipient_name'    => $rec['recipient_name'],
                'role_label'        => $rec['role_label'],
                'program_name'      => $row['program_name'],
                'organization_name' => $row['org_name'] ?? '',
                'director_name'     => $dirName,
                'director_nip'      => $dirNip,
                'signed_at'         => $signedAt,
                'verification_code' => $vCode,
            ], $secret);

            $updateRows[] = [
                'id'                => (int) $rec['id'],
                'certificate_no'    => $certNo,
                'verification_code' => $vCode,
                'digital_signature' => $signature,
            ];
            $recipients[$idx]['certificate_no']    = $certNo;
            $recipients[$idx]['verification_code'] = $vCode;
            $recipients[$idx]['digital_signature'] = $signature;
        }

        foreach (array_chunk($updateRows, 500) as $chunk) {
            $recModel->updateBatch($chunk, 'id');
        }

        $batchSig      = hash_hmac('sha256', $id . '|' . $signedCount . '|' . $signedAt . '|' . $dirName, $secret);
        $gdriveCertUrl = trim((string) ($row['gdrive_cert_url'] ?? ''));
        $gdriveUploaded = false;

        // Jika Webhook Google Drive dikonfigurasi di Settings, kirim hasil PDF langsung ke Google Drive
        if (trim((string) ($sec['gdrive_webhook_url'] ?? '')) !== '') {
            try {
                $pdfBytes = CertificateService::renderCertificatesPdf($row, $recipients, $sec);
                $safeProg = preg_replace('/[^a-zA-Z0-9_\-]+/', '_', (string) $row['program_name']);
                $fileName = 'Sertifikat_' . (trim((string) $safeProg, '_') ?: $id) . '_' . date('Ymd_His') . '.pdf';
                $gdRes    = CertificateService::uploadBytesToGoogleDriveWebhook($pdfBytes, $fileName, 'application/pdf', $sec);
                if ($gdRes && ! empty($gdRes['url'])) {
                    $gdriveCertUrl  = $gdRes['url'];
                    $gdriveUploaded = true;
                }
            } catch (Throwable $e) {
                log_message('error', 'Auto upload Google Drive failed: ' . $e->getMessage());
            }
        }

        (new CertificateRequestModel())->update($id, [
            'status'          => 'generated',
            'gdrive_cert_url' => $gdriveCertUrl !== '' ? $gdriveCertUrl : null,
            'recipient_total' => $signedCount,
            'signed_by'       => (int) ($user['id'] ?? 0),
            'signed_at'       => $signedAt,
            'director_name'   => $dirName,
            'director_nip'    => $dirNip,
            'director_title'  => $dirTitle,
            'signature_hash'  => $batchSig,
        ]);

        if ($gdriveUploaded && $this->request->getPost('purge_after_gdrive')) {
            CertificateService::purgeDbPayloadForRequest($id, $row, true, true);
        }

        (new CertificateRevisionModel())->insert([
            'request_id'     => $id,
            'sender_user_id' => (int) ($user['id'] ?? 0),
            'sender_role'    => (string) ($user['role'] ?? 'admin'),
            'action_type'    => 'generate',
            'section_note'   => $gdriveUploaded ? 'Generate & Kirim ke Google Drive' : 'Generate & TTD Digital Direktur',
            'message'        => $signedCount . ' sertifikat berhasil di-generate dengan tanda tangan digital direktur dan terverifikasi QR.'
                . ($gdriveUploaded ? ' File PDF otomatis tersimpan di Google Drive: ' . $gdriveCertUrl : ''),
            'created_at'     => $signedAt,
        ]);

        NotificationService::notifyOrmawa(
            (int) ($row['organization_id'] ?? 0),
            'sertifikat_generated',
            'Sertifikat Telah Terbit',
            $signedCount . ' sertifikat untuk "' . ($row['program_name'] ?? '') . '" telah diterbitkan' . ($gdriveUploaded ? ' di Google Drive.' : '. Silakan unduh.'),
            'admin/sertifikat/' . $id
        );

        return redirect()->to(base_url("admin/sertifikat/{$id}"))
            ->with('success', $signedCount . ' sertifikat berhasil di-generate' . ($gdriveUploaded ? ' dan otomatis tersimpan ke Google Drive.' : ' & ditandatangani secara digital.'));
    }

    /**
     * Download PDF satu sertifikat (Dompdf).
     */
    public function downloadOne(int $id, int $recipientId)
    {
        $row = $this->authorizeRequest($id);
        if ($row === null) {
            return redirect()->to(base_url('admin/sertifikat'))->with('error', 'Akses ditolak.');
        }
        if ($row['status'] !== 'generated') {
            return redirect()->to(base_url("admin/sertifikat/{$id}"))->with('error', 'Sertifikat belum di-generate oleh admin.');
        }

        $rec = (new CertificateRecipientModel())
            ->where('id', $recipientId)
            ->where('request_id', $id)
            ->first();
        if (! $rec) {
            throw PageNotFoundException::forPageNotFound('Data penerima tidak ditemukan.');
        }

        $sec      = CertificateService::getSecuritySettings();
        $pdfBytes = CertificateService::renderCertificatesPdf($row, [$rec], $sec);
        $safeName = preg_replace('/[^a-zA-Z0-9_\-]+/', '_', (string) $rec['recipient_name']);
        $filename = 'Sertifikat_' . (trim((string) $safeName, '_') ?: $recipientId) . '.pdf';

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($pdfBytes);
    }

    /**
     * Download gabungan seluruh sertifikat dalam 1 file PDF multi-halaman (Dompdf).
     */
    public function downloadAllPdf(int $id)
    {
        $row = $this->authorizeRequest($id);
        if ($row === null) {
            return redirect()->to(base_url('admin/sertifikat'))->with('error', 'Akses ditolak.');
        }
        if ($row['status'] !== 'generated') {
            return redirect()->to(base_url("admin/sertifikat/{$id}"))->with('error', 'Sertifikat belum di-generate oleh admin.');
        }

        $recipients = (new CertificateRecipientModel())->where('request_id', $id)->orderBy('id', 'ASC')->findAll();
        if (empty($recipients)) {
            return redirect()->to(base_url("admin/sertifikat/{$id}"))->with('error', 'Tidak ada data penerima.');
        }

        $sec      = CertificateService::getSecuritySettings();
        $pdfBytes = CertificateService::renderCertificatesPdf($row, $recipients, $sec);
        $filename = 'Semua_Sertifikat_' . $id . '.pdf';

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($pdfBytes);
    }

    /**
     * Download seluruh sertifikat PDF satuan dalam arsip ZIP.
     */
    public function downloadZip(int $id)
    {
        $row = $this->authorizeRequest($id);
        if ($row === null) {
            return redirect()->to(base_url('admin/sertifikat'))->with('error', 'Akses ditolak.');
        }
        if ($row['status'] !== 'generated') {
            return redirect()->to(base_url("admin/sertifikat/{$id}"))->with('error', 'Sertifikat belum di-generate oleh admin.');
        }

        $recipients = (new CertificateRecipientModel())->where('request_id', $id)->orderBy('id', 'ASC')->findAll();
        if (empty($recipients)) {
            return redirect()->to(base_url("admin/sertifikat/{$id}"))->with('error', 'Tidak ada data penerima.');
        }

        $sec      = CertificateService::getSecuritySettings();
        $zipBytes = CertificateService::renderCertificatesZip($row, $recipients, $sec);
        $filename = 'Sertifikat_' . $id . '.zip';

        return $this->response
            ->setHeader('Content-Type', 'application/zip')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($zipBytes);
    }

    /**
     * Unduh file lampiran (LPJ / Excel / lampiran revisi).
     */
    public function downloadAttachment(int $id, string $kind)
    {
        $row = $this->authorizeRequest($id);
        if ($row === null) {
            return redirect()->to(base_url('admin/sertifikat'))->with('error', 'Akses ditolak.');
        }

        $relPath  = null;
        $origName = null;

        if ($kind === 'proposal') {
            $relPath  = $row['proposal_file_path'] ?? null;
            $origName = $row['proposal_original_name'] ?: 'Proposal_Program_Kerja.pdf';
        } elseif ($kind === 'lpj') {
            $relPath  = $row['lpj_file_path'] ?? null;
            $origName = $row['lpj_original_name'] ?: 'LPJ_Program_Kerja.pdf';
        } elseif ($kind === 'excel') {
            $relPath  = $row['excel_file_path'] ?? null;
            $origName = $row['excel_original_name'] ?: 'Daftar_Peserta_1.xlsx';
        } elseif ($kind === 'excel2') {
            $relPath  = $row['excel_2_file_path'] ?? null;
            $origName = $row['excel_2_original_name'] ?: 'Daftar_Peserta_2.xlsx';
        } elseif ($kind === 'excel3') {
            $relPath  = $row['excel_3_file_path'] ?? null;
            $origName = $row['excel_3_original_name'] ?: 'Daftar_Peserta_3.xlsx';
        } elseif ($kind === 'rev') {
            $revId = (int) ($this->request->getGet('rev_id') ?? 0);
            $rev   = (new CertificateRevisionModel())->where('id', $revId)->where('request_id', $id)->first();
            if ($rev) {
                $relPath  = $rev['attachment_path'] ?? null;
                $origName = $rev['attachment_name'] ?: 'Lampiran_Revisi.pdf';
            }
        }

        $media = CertificateService::readStoredMedia($relPath);
        if (! $media) {
            throw PageNotFoundException::forPageNotFound('File lampiran tidak ditemukan.');
        }

        return $this->response
            ->setHeader('Content-Type', $media['mime'])
            ->setHeader('Content-Disposition', 'attachment; filename="' . addslashes((string) $origName) . '"')
            ->setBody($media['bytes']);
    }

    /**
     * Pengaturan TTD Digital Direktur & Sandi PIN Keamanan Admin.
     */
    public function settings()
    {
        if (! $this->isAdminRole()) {
            return redirect()->to(base_url('admin/sertifikat'))->with('error', 'Akses ditolak.');
        }

        $sec = CertificateService::getSecuritySettings();
        $ttdDataUri = CertificateService::mediaDataUri($sec['director_signature_image'] ?? '');
        $isDefaultPin = password_verify('123456', (string) ($sec['pin_hash'] ?? ''));

        return view('admin/sertifikat/settings', [
            'title'        => 'Pengaturan TTD Digital Direktur & PIN Admin',
            'activeNav'    => 'sertifikat',
            'sec'          => $sec,
            'ttdDataUri'   => $ttdDataUri,
            'isDefaultPin' => $isDefaultPin,
        ]);
    }

    public function saveSettings()
    {
        if (! $this->isAdminRole()) {
            return redirect()->to(base_url('admin/sertifikat'))->with('error', 'Akses ditolak.');
        }

        $rules = [
            'director_name'        => 'required|min_length[3]|max_length[160]',
            'director_nip'         => 'permit_empty|max_length[80]',
            'director_title'       => 'required|max_length[160]',
            'ttd_image'            => 'permit_empty|is_image[ttd_image]|max_size[ttd_image,2048]|mime_in[ttd_image,image/png,image/jpeg,image/webp]',
            'new_pin'              => 'permit_empty|min_length[4]|max_length[16]',
            'gdrive_folder_url'    => 'permit_empty|valid_url_strict|max_length[500]',
            'gdrive_webhook_url'   => 'permit_empty|valid_url_strict|max_length[500]',
            'gdrive_folder_id'     => 'permit_empty|max_length[120]',
            'gdrive_webhook_secret'=> 'permit_empty|max_length[120]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $sec = CertificateService::getSecuritySettings();
        $sec['director_name']        = trim((string) $this->request->getPost('director_name'));
        $sec['director_nip']         = trim((string) $this->request->getPost('director_nip'));
        $sec['director_title']       = trim((string) $this->request->getPost('director_title'));
        $sec['gdrive_folder_url']    = trim((string) ($this->request->getPost('gdrive_folder_url') ?? ''));
        $sec['gdrive_webhook_url']   = trim((string) ($this->request->getPost('gdrive_webhook_url') ?? ''));
        $sec['gdrive_folder_id']     = trim((string) ($this->request->getPost('gdrive_folder_id') ?? ''));
        $sec['gdrive_webhook_secret']= trim((string) ($this->request->getPost('gdrive_webhook_secret') ?? ''));

        $b64Jpg = trim((string) ($this->request->getPost('ttd_image_jpg_b64') ?? ''));
        $savedTtd = null;
        if ($b64Jpg !== '') {
            $savedTtd = CertificateService::saveJpegDataUriMedia($b64Jpg, 'sertifikat_ttd', $sec['director_signature_image'] ?? null);
        }
        if ($savedTtd) {
            $sec['director_signature_image'] = $savedTtd;
        } else {
            $file = $this->request->getFile('ttd_image');
            if ($file && $file->isValid() && ! $file->hasMoved()) {
                $saved = save_uploaded_media($file, 'sertifikat_ttd', $sec['director_signature_image'] ?? null);
                if ($saved) {
                    $sec['director_signature_image'] = $saved;
                }
            }
        }

        $newPin = trim((string) ($this->request->getPost('new_pin') ?? ''));
        if ($newPin !== '') {
            $oldPin = trim((string) ($this->request->getPost('old_pin') ?? ''));
            if (! password_verify($oldPin, (string) ($sec['pin_hash'] ?? ''))) {
                return redirect()->back()->withInput()->with('error', 'PIN lama tidak cocok. PIN keamanan tidak diubah.');
            }
            $sec['pin_hash'] = password_hash($newPin, PASSWORD_BCRYPT);
        }

        CertificateService::saveSecuritySettings($sec);

        return redirect()->to(base_url('admin/sertifikat/settings'))
            ->with('success', 'Pengaturan TTD Digital Direktur & keamanan PIN berhasil disimpan.');
    }
}
