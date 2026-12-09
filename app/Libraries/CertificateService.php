<?php

namespace App\Libraries;

use chillerlan\QRCode\Output\QRMarkupSVG;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Config\Database;
use Dompdf\Dompdf;
use Dompdf\Options;
use RuntimeException;
use SimpleXMLElement;
use ZipArchive;

class CertificateService
{
    private static bool $schemaReady = false;

    /**
     * Pastikan tabel-tabel fitur sertifikat sudah tersedia di DB (lokal & TiDB Cloud).
     */
    public static function ensureSchema(): void
    {
        if (self::$schemaReady) {
            return;
        }

        $db = Database::connect();

        $db->query(
            'CREATE TABLE IF NOT EXISTS `certificate_requests` ('
            . '`id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,'
            . '`organization_id` INT(11) UNSIGNED NOT NULL,'
            . '`user_id` INT(11) UNSIGNED NOT NULL,'
            . '`program_name` VARCHAR(200) NOT NULL,'
            . '`event_date` DATE NULL,'
            . '`description` TEXT NULL,'
            . '`lpj_file_path` VARCHAR(255) NULL,'
            . '`lpj_original_name` VARCHAR(255) NULL,'
            . '`excel_file_path` VARCHAR(255) NULL,'
            . '`excel_original_name` VARCHAR(255) NULL,'
            . '`status` VARCHAR(40) NOT NULL DEFAULT \'lpj_pending\','
            . '`revision_section` VARCHAR(200) NULL,'
            . '`admin_notes` TEXT NULL,'
            . '`reviewed_by` INT(11) UNSIGNED NULL,'
            . '`reviewed_at` DATETIME NULL,'
            . '`signed_by` INT(11) UNSIGNED NULL,'
            . '`signed_at` DATETIME NULL,'
            . '`director_name` VARCHAR(160) NULL,'
            . '`director_nip` VARCHAR(80) NULL,'
            . '`director_title` VARCHAR(160) NULL,'
            . '`signature_hash` VARCHAR(128) NULL,'
            . '`created_at` DATETIME NULL,'
            . '`updated_at` DATETIME NULL,'
            . 'PRIMARY KEY (`id`),'
            . 'KEY `idx_cert_req_org` (`organization_id`),'
            . 'KEY `idx_cert_req_status` (`status`)'
            . ') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci'
        );

        $db->query(
            'CREATE TABLE IF NOT EXISTS `certificate_revisions` ('
            . '`id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,'
            . '`request_id` INT(11) UNSIGNED NOT NULL,'
            . '`sender_user_id` INT(11) UNSIGNED NOT NULL,'
            . '`sender_role` VARCHAR(30) NOT NULL,'
            . '`action_type` VARCHAR(40) NOT NULL,'
            . '`section_note` VARCHAR(200) NULL,'
            . '`message` TEXT NULL,'
            . '`attachment_path` VARCHAR(255) NULL,'
            . '`attachment_name` VARCHAR(255) NULL,'
            . '`created_at` DATETIME NULL,'
            . 'PRIMARY KEY (`id`),'
            . 'KEY `idx_cert_rev_req` (`request_id`)'
            . ') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci'
        );

        $db->query(
            'CREATE TABLE IF NOT EXISTS `certificate_recipients` ('
            . '`id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,'
            . '`request_id` INT(11) UNSIGNED NOT NULL,'
            . '`recipient_name` VARCHAR(180) NOT NULL,'
            . '`role_label` VARCHAR(120) NOT NULL DEFAULT \'Peserta\','
            . '`identifier_no` VARCHAR(100) NULL,'
            . '`certificate_no` VARCHAR(120) NULL,'
            . '`verification_code` VARCHAR(64) NOT NULL,'
            . '`digital_signature` VARCHAR(128) NOT NULL,'
            . '`created_at` DATETIME NULL,'
            . 'PRIMARY KEY (`id`),'
            . 'UNIQUE KEY `uniq_cert_verify` (`verification_code`),'
            . 'KEY `idx_cert_rec_req` (`request_id`)'
            . ') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci'
        );

        self::$schemaReady = true;
    }

    /**
     * Ambil pengaturan keamanan TTD Digital Direktur & PIN Admin dari tabel settings.
     */
    public static function getSecuritySettings(): array
    {
        self::ensureSchema();
        $db  = Database::connect();
        $row = $db->table('settings')->where('key', 'certificate_security')->get()->getRowArray();

        $data = $row && ! empty($row['value']) ? (json_decode((string) $row['value'], true) ?: []) : [];
        $dirty = false;

        if (empty($data['director_name'])) {
            $data['director_name'] = 'Direktur Politeknik Negeri Sriwijaya';
            $dirty = true;
        }
        if (! array_key_exists('director_nip', $data)) {
            $data['director_nip'] = '';
            $dirty = true;
        }
        if (empty($data['director_title'])) {
            $data['director_title'] = 'Direktur Politeknik Negeri Sriwijaya';
            $dirty = true;
        }
        if (! array_key_exists('director_signature_image', $data)) {
            $data['director_signature_image'] = '';
            $dirty = true;
        }
        if (empty($data['pin_hash'])) {
            $data['pin_hash'] = password_hash('123456', PASSWORD_BCRYPT);
            $dirty = true;
        }
        if (empty($data['signing_secret'])) {
            $data['signing_secret'] = bin2hex(random_bytes(32));
            $dirty = true;
        }

        if (! $row || $dirty) {
            self::saveSecuritySettings($data);
        }

        return $data;
    }

    public static function saveSecuritySettings(array $data): void
    {
        $db  = Database::connect();
        $now = date('Y-m-d H:i:s');
        $row = $db->table('settings')->where('key', 'certificate_security')->get()->getRowArray();
        $val = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        if ($row) {
            $db->table('settings')->where('id', (int) $row['id'])->update([
                'value'      => $val,
                'updated_at' => $now,
            ]);
        } else {
            $db->table('settings')->insert([
                'key'        => 'certificate_security',
                'value'      => $val,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public static function verifyAdminPin(string $pin): bool
    {
        $pin = trim($pin);
        if ($pin === '') {
            return false;
        }
        $sec = self::getSecuritySettings();
        return password_verify($pin, (string) ($sec['pin_hash'] ?? ''));
    }

    /**
     * Hitung HMAC-SHA256 digital signature agar keaslian sertifikat dan TTD Direktur tidak dapat dipalsukan.
     */
    public static function computeSignature(array $payload, string $secret): string
    {
        $canonical = implode('|', [
            trim((string) ($payload['certificate_no'] ?? '')),
            trim((string) ($payload['recipient_name'] ?? '')),
            trim((string) ($payload['role_label'] ?? '')),
            trim((string) ($payload['program_name'] ?? '')),
            trim((string) ($payload['organization_name'] ?? '')),
            trim((string) ($payload['director_name'] ?? '')),
            trim((string) ($payload['director_nip'] ?? '')),
            trim((string) ($payload['signed_at'] ?? '')),
            trim((string) ($payload['verification_code'] ?? '')),
        ]);

        return hash_hmac('sha256', $canonical, $secret);
    }

    /**
     * Ambil byte file media baik dari FCPATH, WRITEPATH, maupun tabel media_uploads (Vercel).
     *
     * @return array{bytes: string, mime: string}|null
     */
    public static function readStoredMedia(?string $relPath): ?array
    {
        $rel = ltrim(trim((string) $relPath), '/');
        if ($rel === '') {
            return null;
        }

        $candidates = [];
        if (str_starts_with($rel, 'uploads/')) {
            $sub          = str_replace('/', DIRECTORY_SEPARATOR, $rel);
            $candidates[] = rtrim(FCPATH, '/\\') . DIRECTORY_SEPARATOR . $sub;
            $candidates[] = rtrim(WRITEPATH, '/\\') . DIRECTORY_SEPARATOR . $sub;
        } elseif (str_starts_with($rel, 'media/')) {
            $sub          = str_replace('/', DIRECTORY_SEPARATOR, substr($rel, strlen('media/')));
            $candidates[] = rtrim(WRITEPATH, '/\\') . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . $sub;
        } else {
            $candidates[] = rtrim(FCPATH, '/\\') . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $rel);
        }

        foreach ($candidates as $path) {
            if (is_file($path)) {
                $bytes = @file_get_contents($path);
                if ($bytes !== false) {
                    $mime = function_exists('mime_content_type') ? (@mime_content_type($path) ?: '') : '';
                    if ($mime === '') {
                        $extMap = [
                            'jpg'  => 'image/jpeg',
                            'jpeg' => 'image/jpeg',
                            'png'  => 'image/png',
                            'webp' => 'image/webp',
                            'svg'  => 'image/svg+xml',
                            'pdf'  => 'application/pdf',
                            'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                            'csv'  => 'text/csv',
                            'doc'  => 'application/msword',
                            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                        ];
                        $ext  = strtolower((string) pathinfo($path, PATHINFO_EXTENSION));
                        $mime = $extMap[$ext] ?? 'application/octet-stream';
                    }
                    return [
                        'bytes' => $bytes,
                        'mime'  => $mime,
                    ];
                }
            }
        }

        try {
            $db  = Database::connect();
            $alt = str_starts_with($rel, 'media/') ? 'uploads/' . substr($rel, 6) : 'media/' . ltrim(preg_replace('#^uploads/#', '', $rel), '/');
            $row = $db->query(
                'SELECT `mime`, `data` FROM `media_uploads` WHERE `path` IN (?, ?) LIMIT 1',
                [$rel, $alt]
            )->getRowArray();

            if ($row && isset($row['data'])) {
                return [
                    'bytes' => (string) $row['data'],
                    'mime'  => (string) ($row['mime'] ?: 'application/octet-stream'),
                ];
            }
        } catch (\Throwable $e) {
            // Tabel media_uploads mungkin belum ada di lokal
        }

        return null;
    }

    public static function mediaDataUri(?string $relPath): string
    {
        $media = self::readStoredMedia($relPath);
        if (! $media || $media['bytes'] === '') {
            return '';
        }
        return 'data:' . $media['mime'] . ';base64,' . base64_encode($media['bytes']);
    }

    /**
     * Kembalikan data URI gambar yang aman untuk Dompdf meski ext-gd tidak aktif (misal di Vercel).
     * JPEG dan SVG didukung penuh tanpa ext-gd; PNG/WEBP dikonversi ke JPEG jika GD tersedia.
     */
    public static function dompdfImageDataUri(?string $relPath): string
    {
        $media = self::readStoredMedia($relPath);
        if (! $media || $media['bytes'] === '') {
            return '';
        }

        $mime = strtolower((string) $media['mime']);
        if ($mime === 'image/jpeg' || $mime === 'image/jpg' || $mime === 'image/svg+xml') {
            $outMime = ($mime === 'image/jpg') ? 'image/jpeg' : $mime;
            return 'data:' . $outMime . ';base64,' . base64_encode($media['bytes']);
        }

        if (function_exists('imagecreatefromstring') && function_exists('imagejpeg')) {
            $im = @imagecreatefromstring($media['bytes']);
            if ($im !== false) {
                $w  = imagesx($im);
                $h  = imagesy($im);
                $bg = imagecreatetruecolor($w, $h);
                imagefill($bg, 0, 0, imagecolorallocate($bg, 255, 255, 255));
                imagecopy($bg, $im, 0, 0, 0, 0, $w, $h);
                ob_start();
                imagejpeg($bg, null, 92);
                $jpgBytes = (string) ob_get_clean();
                if ($jpgBytes !== '') {
                    return 'data:image/jpeg;base64,' . base64_encode($jpgBytes);
                }
            }
        }

        return '';
    }

    /**
     * Parse file Excel (.xlsx) atau CSV menjadi daftar penerima sertifikat.
     *
     * @return list<array{recipient_name: string, role_label: string, identifier_no: string}>
     */
    public static function parseSpreadsheetRecipients(string $filePath, string $ext): array
    {
        $ext = strtolower(trim($ext));
        if ($ext === 'csv' || $ext === 'txt') {
            $rows = self::readCsvRows($filePath);
        } elseif ($ext === 'xlsx') {
            $rows = self::readXlsxRows($filePath);
        } else {
            throw new RuntimeException('Format file tidak didukung. Gunakan file Excel (.xlsx) atau CSV (.csv).');
        }

        if (empty($rows)) {
            throw new RuntimeException('File Excel kosong atau tidak memiliki baris data.');
        }

        $nameCol = 0;
        $roleCol = 1;
        $idCol   = 2;
        $start   = 0;

        $firstRow = array_map(static fn ($v) => strtolower(trim((string) $v)), $rows[0]);
        $hasHeader = false;
        foreach ($firstRow as $idx => $cell) {
            if (in_array($cell, ['nama', 'nama lengkap', 'name', 'peserta'], true) || str_contains($cell, 'nama')) {
                $nameCol   = $idx;
                $hasHeader = true;
            } elseif (in_array($cell, ['peran', 'sebagai', 'jabatan', 'kategori', 'role'], true) || str_contains($cell, 'peran') || str_contains($cell, 'sebagai')) {
                $roleCol   = $idx;
                $hasHeader = true;
            } elseif (in_array($cell, ['nim', 'npm', 'nis', 'instansi', 'prodi', 'keterangan', 'no_id', 'id'], true) || str_contains($cell, 'nim') || str_contains($cell, 'instansi')) {
                $idCol     = $idx;
                $hasHeader = true;
            }
        }
        if ($hasHeader) {
            $start = 1;
        }

        $recipients = [];
        for ($i = $start, $n = count($rows); $i < $n; $i++) {
            $r    = $rows[$i];
            $name = trim((string) ($r[$nameCol] ?? ''));
            if ($name === '') {
                continue;
            }
            $role = trim((string) ($r[$roleCol] ?? ''));
            $ident = trim((string) ($r[$idCol] ?? ''));

            $recipients[] = [
                'recipient_name' => mb_substr($name, 0, 180),
                'role_label'     => mb_substr($role !== '' ? $role : 'Peserta', 0, 120),
                'identifier_no'  => mb_substr($ident, 0, 100),
            ];
        }

        if (empty($recipients)) {
            throw new RuntimeException('Tidak ada baris nama penerima yang valid di dalam file Excel.');
        }

        return $recipients;
    }

    private static function readCsvRows(string $filePath): array
    {
        $content = @file_get_contents($filePath);
        if ($content === false) {
            throw new RuntimeException('Gagal membaca file CSV.');
        }
        $content = preg_replace('/^\xEF\xBB\xBF/', '', $content);
        $lines   = preg_split("/\r\n|\n|\r/", (string) $content) ?: [];
        $first   = $lines[0] ?? '';
        $delim   = substr_count($first, ';') > substr_count($first, ',') ? ';' : ',';

        $rows = [];
        $fh   = fopen('php://temp', 'r+');
        fwrite($fh, (string) $content);
        rewind($fh);
        while (($data = fgetcsv($fh, 0, $delim)) !== false) {
            if (count(array_filter($data, static fn ($v) => trim((string) $v) !== '')) > 0) {
                $rows[] = $data;
            }
        }
        fclose($fh);
        return $rows;
    }

    private static function readXlsxRows(string $filePath): array
    {
        if (! class_exists(ZipArchive::class)) {
            throw new RuntimeException('Ekstensi ZipArchive tidak tersedia untuk membaca .xlsx.');
        }

        $zip = new ZipArchive();
        if ($zip->open($filePath) !== true) {
            throw new RuntimeException('File .xlsx tidak valid atau rusak.');
        }

        $sharedStrings = [];
        $ssXml = $zip->getFromName('xl/sharedStrings.xml');
        if ($ssXml !== false) {
            $sx = @simplexml_load_string($ssXml);
            if ($sx instanceof SimpleXMLElement) {
                foreach ($sx->si as $si) {
                    if (isset($si->t)) {
                        $sharedStrings[] = (string) $si->t;
                    } elseif (isset($si->r)) {
                        $txt = '';
                        foreach ($si->r as $run) {
                            $txt .= (string) ($run->t ?? '');
                        }
                        $sharedStrings[] = $txt;
                    } else {
                        $sharedStrings[] = '';
                    }
                }
            }
        }

        // Ambil sheet pertama (biasanya xl/worksheets/sheet1.xml)
        $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
        if ($sheetXml === false) {
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $stat = $zip->statIndex($i);
                if ($stat && preg_match('#^xl/worksheets/sheet\d+\.xml$#i', $stat['name'])) {
                    $sheetXml = $zip->getFromIndex($i);
                    break;
                }
            }
        }
        $zip->close();

        if ($sheetXml === false) {
            throw new RuntimeException('Worksheet tidak ditemukan di dalam file .xlsx.');
        }

        $xml = @simplexml_load_string($sheetXml);
        if (! ($xml instanceof SimpleXMLElement) || ! isset($xml->sheetData)) {
            throw new RuntimeException('Struktur XML worksheet .xlsx tidak valid.');
        }

        $rows = [];
        foreach ($xml->sheetData->row as $row) {
            $rowVals = [];
            foreach ($row->c as $c) {
                $ref    = (string) ($c['r'] ?? '');
                $colIdx = self::columnRefToIndex($ref);
                $type   = (string) ($c['t'] ?? '');
                $val    = '';

                if ($type === 's') {
                    $idx = (int) ($c->v ?? -1);
                    $val = $sharedStrings[$idx] ?? '';
                } elseif ($type === 'inlineStr') {
                    $val = (string) ($c->is->t ?? '');
                    if ($val === '' && isset($c->is->r)) {
                        foreach ($c->is->r as $run) {
                            $val .= (string) ($run->t ?? '');
                        }
                    }
                } else {
                    $val = (string) ($c->v ?? '');
                }

                $rowVals[$colIdx] = $val;
            }
            if (! empty($rowVals)) {
                $maxCol = max(array_keys($rowVals));
                $dense  = [];
                for ($k = 0; $k <= $maxCol; $k++) {
                    $dense[] = $rowVals[$k] ?? '';
                }
                if (count(array_filter($dense, static fn ($v) => trim((string) $v) !== '')) > 0) {
                    $rows[] = $dense;
                }
            }
        }

        return $rows;
    }

    private static function columnRefToIndex(string $cellRef): int
    {
        $letters = preg_replace('/[^A-Z]/', '', strtoupper($cellRef));
        if ($letters === '') {
            return 0;
        }
        $idx = 0;
        for ($i = 0, $len = strlen($letters); $i < $len; $i++) {
            $idx = $idx * 26 + (ord($letters[$i]) - ord('A') + 1);
        }
        return max(0, $idx - 1);
    }

    /**
     * Buat file template .xlsx minimal siap isi untuk Ormawa.
     */
    public static function buildTemplateXlsxBytes(): string
    {
        $sampleRows = [
            ['Nama Lengkap', 'Sebagai / Peran', 'NIM / Instansi'],
            ['Budi Santoso', 'Peserta', '062240830001 - Polsri'],
            ['Siti Aminah', 'Panitia', '062240830002 - Polsri'],
        ];

        $sheetRowsXml = '';
        $cols         = ['A', 'B', 'C'];
        foreach ($sampleRows as $rIdx => $row) {
            $rNum = $rIdx + 1;
            $sheetRowsXml .= '<row r="' . $rNum . '">';
            foreach ($row as $cIdx => $val) {
                $cellRef = $cols[$cIdx] . $rNum;
                $escaped = htmlspecialchars($val, ENT_XML1 | ENT_QUOTES, 'UTF-8');
                $sheetRowsXml .= '<c r="' . $cellRef . '" t="inlineStr"><is><t>' . $escaped . '</t></is></c>';
            }
            $sheetRowsXml .= '</row>';
        }

        $contentTypes = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '</Types>';

        $rels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>';

        $wbRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '</Relationships>';

        $workbook = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" '
            . 'xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets><sheet name="Daftar Sertifikat" sheetId="1" r:id="rId1"/></sheets>'
            . '</workbook>';

        $sheet = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<sheetData>' . $sheetRowsXml . '</sheetData>'
            . '</worksheet>';

        $tmp = tempnam(sys_get_temp_dir(), 'tpl_xlsx_');
        $zip = new ZipArchive();
        if ($zip->open($tmp, ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('Gagal membuat template Excel.');
        }
        $zip->addFromString('[Content_Types].xml', $contentTypes);
        $zip->addFromString('_rels/.rels', $rels);
        $zip->addFromString('xl/_rels/workbook.xml.rels', $wbRels);
        $zip->addFromString('xl/workbook.xml', $workbook);
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheet);
        $zip->close();

        $bytes = (string) file_get_contents($tmp);
        @unlink($tmp);
        return $bytes;
    }

    /**
     * Render PDF sertifikat (satu atau multi halaman) via Dompdf.
     */
    public static function renderCertificatesPdf(array $request, array $recipients, array $security): string
    {
        $logoData = self::dompdfImageDataUri('img/logo-polsri.jpg');
        if ($logoData === '') {
            $logoData = self::dompdfImageDataUri('img/logo-polsri.png');
        }

        $orgLogoData = '';
        if (! empty($request['organization_id'])) {
            try {
                $orgRow = Database::connect()->table('organizations')
                    ->select('logo')
                    ->where('id', (int) $request['organization_id'])
                    ->get()
                    ->getRowArray();
                if ($orgRow && ! empty($orgRow['logo'])) {
                    $orgLogoData = self::dompdfImageDataUri($orgRow['logo']);
                }
            } catch (\Throwable $e) {
                $orgLogoData = '';
            }
        }

        $ttdData = self::dompdfImageDataUri($security['director_signature_image'] ?? '');

        $qrOpts = new QROptions([
            'outputInterface' => QRMarkupSVG::class,
            'svgViewBoxSize'  => 240,
            'outputBase64'    => true,
        ]);
        $qrMaker = new QRCode($qrOpts);

        $cards = [];
        foreach ($recipients as $rec) {
            $verifyUrl = base_url('sertifikat/cek/' . $rec['verification_code']);
            $qrUri     = $qrMaker->render($verifyUrl);
            $cards[]   = [
                'recipient' => $rec,
                'qrUri'     => $qrUri,
                'verifyUrl' => $verifyUrl,
            ];
        }

        $html = view('admin/sertifikat/pdf_template', [
            'requestRow'  => $request,
            'cards'       => $cards,
            'security'    => $security,
            'logoData'    => $logoData,
            'orgLogoData' => $orgLogoData,
            'ttdData'     => $ttdData,
        ]);

        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', false);
        $options->set('defaultFont', 'DejaVu Sans');
        $tempDir = rtrim(WRITEPATH, '/\\') . DIRECTORY_SEPARATOR . 'cache';
        if (! is_dir($tempDir)) {
            @mkdir($tempDir, 0775, true);
        }
        $options->set('tempDir', $tempDir);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        return (string) $dompdf->output();
    }

    public static function renderCertificatesZip(array $request, array $recipients, array $security): string
    {
        $tmp = tempnam(sys_get_temp_dir(), 'cert_zip_');
        $zip = new ZipArchive();
        if ($zip->open($tmp, ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('Gagal membuat arsip ZIP sertifikat.');
        }

        foreach ($recipients as $idx => $rec) {
            $pdfBytes = self::renderCertificatesPdf($request, [$rec], $security);
            $safeName = preg_replace('/[^a-zA-Z0-9_\-]+/', '_', (string) $rec['recipient_name']);
            $fileName = sprintf('%03d_%s.pdf', $idx + 1, trim((string) $safeName, '_') ?: 'sertifikat');
            $zip->addFromString($fileName, $pdfBytes);
        }

        $zip->close();
        $bytes = (string) file_get_contents($tmp);
        @unlink($tmp);
        return $bytes;
    }
}
