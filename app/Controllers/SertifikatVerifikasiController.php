<?php

namespace App\Controllers;

use App\Libraries\CertificateService;
use App\Models\CertificateRecipientModel;
use App\Models\CertificateRequestModel;

class SertifikatVerifikasiController extends BaseController
{
    public function index(?string $code = null)
    {
        CertificateService::ensureSchema();

        $codeInput = trim((string) ($code ?? ($this->request->getGet('kode') ?? '')));
        $result    = null;
        $isValid   = false;

        if ($codeInput !== '') {
            $rec = (new CertificateRecipientModel())
                ->where('verification_code', $codeInput)
                ->orWhere('certificate_no', $codeInput)
                ->first();

            if ($rec) {
                $req = (new CertificateRequestModel())
                    ->select('certificate_requests.*, organizations.name AS org_name, organizations.type AS org_type')
                    ->join('organizations', 'organizations.id = certificate_requests.organization_id', 'left')
                    ->find((int) $rec['request_id']);

                if ($req && $req['status'] === 'generated') {
                    $sec      = CertificateService::getSecuritySettings();
                    $expected = CertificateService::computeSignature([
                        'certificate_no'    => $rec['certificate_no'],
                        'recipient_name'    => $rec['recipient_name'],
                        'role_label'        => $rec['role_label'],
                        'program_name'      => $req['program_name'],
                        'organization_name' => $req['org_name'] ?? '',
                        'director_name'     => $req['director_name'] ?: ($sec['director_name'] ?? ''),
                        'director_nip'      => $req['director_nip'] ?? '',
                        'signed_at'         => $req['signed_at'] ?? '',
                        'verification_code' => $rec['verification_code'],
                    ], (string) $sec['signing_secret']);

                    $isValid = hash_equals($expected, (string) $rec['digital_signature']);
                    $result  = [
                        'recipient' => $rec,
                        'request'   => $req,
                    ];
                }
            }
        }

        return view('public/sertifikat_cek', [
            'title'           => 'Verifikasi Tanda Tangan Digital Sertifikat – Kemahasiswaan Polsri',
            'metaDescription' => 'Cek keaslian sertifikat dan tanda tangan digital Direktur Politeknik Negeri Sriwijaya.',
            'activeNav'       => 'layanan',
            'codeInput'       => $codeInput,
            'result'          => $result,
            'isValid'         => $isValid,
        ]);
    }
}
