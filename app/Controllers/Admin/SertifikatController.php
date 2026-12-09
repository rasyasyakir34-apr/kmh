<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\CertificateService;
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

        // Hitung jumlah penerima per request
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
        }

        return view('admin/sertifikat/index', [
            'title'           => $isOrmawa ? 'Pengajuan Sertifikat & LPJ Ormawa' : 'Verifikasi LPJ & Generate Sertifikat',
            'activeNav'       => 'sertifikat',
            'items'           => $items,
            'recipientCounts' => $counts,
            'isOrmawa'        => $isOrmawa,
            'isSuperAdmin'    => ($user['role'] ?? '') === 'admin',
            'activeStatus'    => $status,
        ]);
    }

    public function create()
    {
        $user     = $this->currentUser();
        $isOrmawa = ($user['role'] ?? '') === 'mahasiswa';
        if (! $isOrmawa) {
            return redirect()->to(base_url('admin/sertifikat'))
                ->with('error', 'Pengajuan sertifikat & LPJ hanya dilakukan oleh akun Ormawa.');
        }

        return view('admin/sertifikat/create', [
            'title'     => 'Ajukan Sertifikat (Upload LPJ Proker)',
            'activeNav' => 'sertifikat',
            'isOrmawa'  => true,
            'orgs'      => [],
        ]);
    }

    public function store()
    {
        $user     = $this->currentUser();
        $isOrmawa = ($user['role'] ?? '') === 'mahasiswa';
        if (! $isOrmawa) {
            return redirect()->to(base_url('admin/sertifikat'))
                ->with('error', 'Pengajuan sertifikat & LPJ hanya dilakukan oleh akun Ormawa.');
        }
        $orgId    = (int) ($user['organization_id'] ?? 0);

        if ($orgId <= 0) {
            return redirect()->back()->withInput()->with('error', 'Akun Anda belum tertaut ke organisasi mahasiswa.');
        }

        $rules = [
            'program_name' => 'required|min_length[3]|max_length[200]',
            'event_date'   => 'permit_empty|valid_date[Y-m-d]',
            'description'  => 'permit_empty|max_length[2000]',
            'lpj_file'     => 'uploaded[lpj_file]|max_size[lpj_file,10240]|ext_in[lpj_file,pdf,doc,docx]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $file     = $this->request->getFile('lpj_file');
        $origName = $file ? $file->getClientName() : '';
        $saved    = save_uploaded_media($file, 'sertifikat_lpj');
        if (! $saved) {
            return redirect()->back()->withInput()->with('error', 'Gagal mengunggah file LPJ.');
        }

        $now      = date('Y-m-d H:i:s');
        $reqModel = new CertificateRequestModel();
        $reqModel->insert([
            'organization_id'   => $orgId,
            'user_id'           => (int) ($user['id'] ?? 0),
            'program_name'      => trim((string) $this->request->getPost('program_name')),
            'event_date'        => $this->request->getPost('event_date') ?: null,
            'description'       => trim((string) ($this->request->getPost('description') ?? '')),
            'lpj_file_path'     => $saved,
            'lpj_original_name' => $origName,
            'status'            => 'lpj_pending',
        ]);
        $reqId = (int) $reqModel->getInsertID();

        (new CertificateRevisionModel())->insert([
            'request_id'      => $reqId,
            'sender_user_id'  => (int) ($user['id'] ?? 0),
            'sender_role'     => (string) ($user['role'] ?? 'mahasiswa'),
            'action_type'     => 'submit_lpj',
            'section_note'    => 'Pengajuan Awal LPJ',
            'message'         => 'LPJ laporan program kerja telah diunggah untuk diverifikasi admin.',
            'attachment_path' => $saved,
            'attachment_name' => $origName,
            'created_at'      => $now,
        ]);

        return redirect()->to(base_url("admin/sertifikat/{$reqId}"))
            ->with('success', 'Pengajuan sertifikat & LPJ berhasil dikirim. Menunggu review admin.');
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
            'director'   => [
                'name'    => $sec['director_name'] ?? '',
                'nip'     => $sec['director_nip'] ?? '',
                'title'   => $sec['director_title'] ?? '',
                'has_ttd' => ! empty($sec['director_signature_image']),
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
            'admin_notes'      => $note !== '' ? $note : 'LPJ disetujui. Silakan lanjut unggah file Excel daftar nama penerima sertifikat.',
            'reviewed_by'      => (int) ($user['id'] ?? 0),
            'reviewed_at'      => $now,
        ]);

        (new CertificateRevisionModel())->insert([
            'request_id'     => $id,
            'sender_user_id' => (int) ($user['id'] ?? 0),
            'sender_role'    => (string) ($user['role'] ?? 'admin'),
            'action_type'    => 'approve_lpj',
            'section_note'   => 'LPJ Disetujui (ACC)',
            'message'        => $note !== '' ? $note : 'LPJ disetujui oleh admin. Ormawa dapat mengunggah daftar nama peserta (.xlsx/.csv).',
            'created_at'     => $now,
        ]);

        return redirect()->to(base_url("admin/sertifikat/{$id}"))
            ->with('success', 'LPJ berhasil di-ACC. Ormawa kini dapat mengirim Excel daftar nama.');
    }

    /**
     * Admin mengirim catatan revisi (bagian mana yang direvisi + catatan detail).
     */
    public function requestRevision(int $id)
    {
        if (! $this->isAdminRole()) {
            return redirect()->to(base_url("admin/sertifikat/{$id}"))->with('error', 'Hanya admin yang dapat meminta revisi LPJ.');
        }

        $this->authorizeRequest($id);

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

        return redirect()->to(base_url("admin/sertifikat/{$id}"))
            ->with('success', 'Catatan revisi berhasil dikirim ke Ormawa.');
    }

    /**
     * Ormawa membalas revisi admin dengan mengunggah ulang LPJ perbaikan + pesan balasan.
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
            'reply_message' => 'required|min_length[3]|max_length[3000]',
            'lpj_file'      => 'permit_empty|max_size[lpj_file,10240]|ext_in[lpj_file,pdf,doc,docx]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $user    = $this->currentUser();
        $message = trim((string) $this->request->getPost('reply_message'));
        $now     = date('Y-m-d H:i:s');

        $updateData = [
            'status' => 'lpj_pending',
        ];
        $attachPath = null;
        $attachName = null;

        $file = $this->request->getFile('lpj_file');
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $attachName = $file->getClientName();
            $saved      = save_uploaded_media($file, 'sertifikat_lpj', $row['lpj_file_path'] ?? null);
            if ($saved) {
                $attachPath                    = $saved;
                $updateData['lpj_file_path']     = $saved;
                $updateData['lpj_original_name'] = $attachName;
            }
        }

        (new CertificateRequestModel())->update($id, $updateData);

        (new CertificateRevisionModel())->insert([
            'request_id'      => $id,
            'sender_user_id'  => (int) ($user['id'] ?? 0),
            'sender_role'     => (string) ($user['role'] ?? 'mahasiswa'),
            'action_type'     => 'reply_revision',
            'section_note'    => $row['revision_section'] ?? 'Perbaikan LPJ',
            'message'         => $message,
            'attachment_path' => $attachPath,
            'attachment_name' => $attachName,
            'created_at'      => $now,
        ]);

        return redirect()->to(base_url("admin/sertifikat/{$id}"))
            ->with('success', 'Balasan revisi & LPJ perbaikan berhasil dikirim ke admin.');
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
            'excel_file' => 'uploaded[excel_file]|max_size[excel_file,5120]|ext_in[excel_file,xlsx,csv]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $file     = $this->request->getFile('excel_file');
        $origName = $file->getClientName();
        $ext      = strtolower($file->getExtension() ?: pathinfo($origName, PATHINFO_EXTENSION));
        $tmpPath  = $file->getTempName();

        try {
            $parsed = CertificateService::parseSpreadsheetRecipients($tmpPath, $ext);
        } catch (Throwable $e) {
            return redirect()->back()->with('error', 'Gagal membaca file Excel: ' . $e->getMessage());
        }

        $savedExcel = save_uploaded_media($file, 'sertifikat_excel', $row['excel_file_path'] ?? null);
        $now        = date('Y-m-d H:i:s');
        $user       = $this->currentUser();

        $recModel = new CertificateRecipientModel();
        $recModel->where('request_id', $id)->delete();

        $batch = [];
        foreach ($parsed as $p) {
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
        $recModel->insertBatch($batch);

        (new CertificateRequestModel())->update($id, [
            'excel_file_path'     => $savedExcel ?: ($row['excel_file_path'] ?? null),
            'excel_original_name' => $origName,
            'status'              => 'excel_submitted',
        ]);

        (new CertificateRevisionModel())->insert([
            'request_id'      => $id,
            'sender_user_id'  => (int) ($user['id'] ?? 0),
            'sender_role'     => (string) ($user['role'] ?? 'mahasiswa'),
            'action_type'     => 'submit_excel',
            'section_note'    => 'Upload Daftar Nama Sertifikat',
            'message'         => 'File daftar nama (' . count($parsed) . ' penerima) berhasil diajukan untuk di-generate admin.',
            'attachment_path' => $savedExcel,
            'attachment_name' => $origName,
            'created_at'      => $now,
        ]);

        return redirect()->to(base_url("admin/sertifikat/{$id}"))
            ->with('success', 'Daftar nama berhasil diunggah (' . count($parsed) . ' peserta). Menunggu admin menekan tombol Generate dengan PIN keamanan.');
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

            $recModel->update((int) $rec['id'], [
                'certificate_no'    => $certNo,
                'verification_code' => $vCode,
                'digital_signature' => $signature,
            ]);
        }

        $batchSig = hash_hmac('sha256', $id . '|' . count($recipients) . '|' . $signedAt . '|' . $dirName, $secret);

        (new CertificateRequestModel())->update($id, [
            'status'         => 'generated',
            'signed_by'      => (int) ($user['id'] ?? 0),
            'signed_at'      => $signedAt,
            'director_name'  => $dirName,
            'director_nip'   => $dirNip,
            'director_title' => $dirTitle,
            'signature_hash' => $batchSig,
        ]);

        (new CertificateRevisionModel())->insert([
            'request_id'     => $id,
            'sender_user_id' => (int) ($user['id'] ?? 0),
            'sender_role'    => (string) ($user['role'] ?? 'admin'),
            'action_type'    => 'generate',
            'section_note'   => 'Generate & TTD Digital Direktur',
            'message'        => count($recipients) . ' sertifikat berhasil di-generate menggunakan Dompdf dengan tanda tangan digital direktur dan terverifikasi QR.',
            'created_at'     => $signedAt,
        ]);

        return redirect()->to(base_url("admin/sertifikat/{$id}"))
            ->with('success', count($recipients) . ' sertifikat berhasil di-generate & ditandatangani secara digital.');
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

        if ($kind === 'lpj') {
            $relPath  = $row['lpj_file_path'] ?? null;
            $origName = $row['lpj_original_name'] ?: 'LPJ_Program_Kerja.pdf';
        } elseif ($kind === 'excel') {
            $relPath  = $row['excel_file_path'] ?? null;
            $origName = $row['excel_original_name'] ?: 'Daftar_Peserta.xlsx';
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
            'director_name'  => 'required|min_length[3]|max_length[160]',
            'director_nip'   => 'permit_empty|max_length[80]',
            'director_title' => 'required|max_length[160]',
            'ttd_image'      => 'permit_empty|is_image[ttd_image]|max_size[ttd_image,2048]|mime_in[ttd_image,image/png,image/jpeg,image/webp]',
            'new_pin'        => 'permit_empty|min_length[4]|max_length[16]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $sec = CertificateService::getSecuritySettings();
        $sec['director_name']  = trim((string) $this->request->getPost('director_name'));
        $sec['director_nip']   = trim((string) $this->request->getPost('director_nip'));
        $sec['director_title'] = trim((string) $this->request->getPost('director_title'));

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
