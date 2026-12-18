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
            . '`proposal_file_path` VARCHAR(255) NULL,'
            . '`proposal_original_name` VARCHAR(255) NULL,'
            . '`proposal_gdrive_url` VARCHAR(500) NULL,'
            . '`lpj_file_path` VARCHAR(255) NULL,'
            . '`lpj_original_name` VARCHAR(255) NULL,'
            . '`lpj_gdrive_url` VARCHAR(500) NULL,'
            . '`excel_file_path` VARCHAR(255) NULL,'
            . '`excel_original_name` VARCHAR(255) NULL,'
            . '`excel_2_file_path` VARCHAR(255) NULL,'
            . '`excel_2_original_name` VARCHAR(255) NULL,'
            . '`excel_3_file_path` VARCHAR(255) NULL,'
            . '`excel_3_original_name` VARCHAR(255) NULL,'
            . '`excel_gdrive_url` VARCHAR(500) NULL,'
            . '`gdrive_cert_url` VARCHAR(500) NULL,'
            . '`recipient_total` INT(11) UNSIGNED NOT NULL DEFAULT 0,'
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

        // Pastikan kolom tambahan proposal & 3 excel tersedia pada tabel existing
        try {
            $existingCols = [];
            foreach ($db->query('SHOW COLUMNS FROM `certificate_requests`')->getResultArray() as $col) {
                $existingCols[] = (string) ($col['Field'] ?? '');
            }
            $alterCols = [
                'proposal_file_path'     => 'ADD COLUMN `proposal_file_path` VARCHAR(255) NULL AFTER `description`',
                'proposal_original_name' => 'ADD COLUMN `proposal_original_name` VARCHAR(255) NULL AFTER `proposal_file_path`',
                'proposal_gdrive_url'    => 'ADD COLUMN `proposal_gdrive_url` VARCHAR(500) NULL AFTER `proposal_original_name`',
                'lpj_gdrive_url'         => 'ADD COLUMN `lpj_gdrive_url` VARCHAR(500) NULL AFTER `lpj_original_name`',
                'excel_2_file_path'      => 'ADD COLUMN `excel_2_file_path` VARCHAR(255) NULL AFTER `excel_original_name`',
                'excel_2_original_name'  => 'ADD COLUMN `excel_2_original_name` VARCHAR(255) NULL AFTER `excel_2_file_path`',
                'excel_3_file_path'      => 'ADD COLUMN `excel_3_file_path` VARCHAR(255) NULL AFTER `excel_2_original_name`',
                'excel_3_original_name'  => 'ADD COLUMN `excel_3_original_name` VARCHAR(255) NULL AFTER `excel_3_file_path`',
                'excel_gdrive_url'       => 'ADD COLUMN `excel_gdrive_url` VARCHAR(500) NULL AFTER `excel_3_original_name`',
                'gdrive_cert_url'        => 'ADD COLUMN `gdrive_cert_url` VARCHAR(500) NULL AFTER `excel_gdrive_url`',
                'recipient_total'        => 'ADD COLUMN `recipient_total` INT(11) UNSIGNED NOT NULL DEFAULT 0 AFTER `gdrive_cert_url`',
            ];
            foreach ($alterCols as $colName => $sql) {
                if (! in_array($colName, $existingCols, true)) {
                    $db->query('ALTER TABLE `certificate_requests` ' . $sql);
                }
            }
        } catch (\Throwable $e) {
            log_message('error', 'ensureSchema alter certificate_requests failed: ' . $e->getMessage());
        }

        NotificationService::ensureSchema();

        self::$schemaReady = true;
    }

    /**
     * Daftar 3 tautan Google Sheets Excel untuk pengisian & upload data sertifikat.
     *
     * @return list<array{label: string, subtitle: string, edit_url: string, export_xlsx_url: string}>
     */
    public static function googleSheetLinks(): array
    {
        return [
            [
                'label'           => 'Link Excel 1 (Google Sheets)',
                'subtitle'        => 'Spreadsheet Data Sertifikat 1',
                'edit_url'        => 'https://docs.google.com/spreadsheets/d/1JO8EC6ZRPqMO7AoSnwAhEzPsulqmJNaAw86CeM55Ni0/edit?gid=1439494324#gid=1439494324',
                'export_xlsx_url' => 'https://docs.google.com/spreadsheets/d/1JO8EC6ZRPqMO7AoSnwAhEzPsulqmJNaAw86CeM55Ni0/export?format=xlsx&gid=1439494324',
            ],
            [
                'label'           => 'Link Excel 2 (Google Sheets)',
                'subtitle'        => 'Spreadsheet Data Sertifikat 2',
                'edit_url'        => 'https://docs.google.com/spreadsheets/d/1NWABsIVoULEUHtzjF-xSAhJRLTLbfmHtFJ1_esh38Uw/edit?gid=2137414524#gid=2137414524',
                'export_xlsx_url' => 'https://docs.google.com/spreadsheets/d/1NWABsIVoULEUHtzjF-xSAhJRLTLbfmHtFJ1_esh38Uw/export?format=xlsx&gid=2137414524',
            ],
            [
                'label'           => 'Link Excel 3 (Google Sheets)',
                'subtitle'        => 'Spreadsheet Data Sertifikat 3',
                'edit_url'        => 'https://docs.google.com/spreadsheets/d/1TzEZQIc8eMdst2NhBFzWS2hzAr_n4okUJ7ibO3LaXPU/edit?pli=1&gid=677069117#gid=677069117',
                'export_xlsx_url' => 'https://docs.google.com/spreadsheets/d/1TzEZQIc8eMdst2NhBFzWS2hzAr_n4okUJ7ibO3LaXPU/export?format=xlsx&gid=677069117',
            ],
        ];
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
        foreach (['gdrive_folder_url', 'gdrive_webhook_url', 'gdrive_folder_id', 'gdrive_webhook_secret'] as $gKey) {
            if (! array_key_exists($gKey, $data)) {
                $data[$gKey] = '';
                $dirty       = true;
            }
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

        if ($mime === 'image/png') {
            $svgUri = self::pngBytesToSvgDataUri($media['bytes'], 130);
            if ($svgUri !== '') {
                return $svgUri;
            }
        }

        return '';
    }

    /**
     * Konversi PNG bytes ke SVG data URI secara pure-PHP (tanpa ext-gd) agar PNG TTD/logo
     * tetap dapat dirender Dompdf pada environment serverless seperti Vercel.
     */
    private static function pngBytesToSvgDataUri(string $bytes, int $maxDim = 130): string
    {
        if (strlen($bytes) < 33 || substr($bytes, 0, 8) !== "\x89PNG\r\n\x1a\n" || ! function_exists('gzuncompress')) {
            return '';
        }

        $offset    = 8;
        $len       = strlen($bytes);
        $width     = 0;
        $height    = 0;
        $bitDepth  = 0;
        $colorType = 0;
        $interlace = 0;
        $palette   = [];
        $trns      = [];
        $idat      = '';

        while ($offset + 12 <= $len) {
            $chunkLen  = unpack('N', substr($bytes, $offset, 4))[1];
            $chunkType = substr($bytes, $offset + 4, 4);
            $dataStart = $offset + 8;
            if ($dataStart + $chunkLen + 4 > $len) {
                break;
            }
            $chunkData = $chunkLen > 0 ? substr($bytes, $dataStart, $chunkLen) : '';
            $offset    = $dataStart + $chunkLen + 4;

            if ($chunkType === 'IHDR' && strlen($chunkData) >= 13) {
                $ihdr      = unpack('Nwidth/Nheight/CbitDepth/CcolorType/Ccomp/Cfilter/Cinterlace', $chunkData);
                $width     = (int) $ihdr['width'];
                $height    = (int) $ihdr['height'];
                $bitDepth  = (int) $ihdr['bitDepth'];
                $colorType = (int) $ihdr['colorType'];
                $interlace = (int) $ihdr['interlace'];
            } elseif ($chunkType === 'PLTE') {
                for ($i = 0; $i + 2 < strlen($chunkData); $i += 3) {
                    $palette[] = [ord($chunkData[$i]), ord($chunkData[$i + 1]), ord($chunkData[$i + 2])];
                }
            } elseif ($chunkType === 'tRNS') {
                for ($i = 0; $i < strlen($chunkData); $i++) {
                    $trns[] = ord($chunkData[$i]);
                }
            } elseif ($chunkType === 'IDAT') {
                $idat .= $chunkData;
            } elseif ($chunkType === 'IEND') {
                break;
            }
        }

        if ($width <= 0 || $height <= 0 || $interlace !== 0 || $bitDepth !== 8 || $idat === '') {
            return '';
        }

        $channels = match ($colorType) {
            0       => 1,
            2       => 3,
            3       => 1,
            4       => 2,
            6       => 4,
            default => 0,
        };
        if ($channels === 0) {
            return '';
        }

        $raw = @gzuncompress($idat);
        if ($raw === false) {
            return '';
        }

        $stride   = $width * $channels;
        $rowBytes = $stride + 1;
        if (strlen($raw) < $height * $rowBytes) {
            return '';
        }

        // Unfilter semua scanline PNG
        $prevRow = str_repeat("\x00", $stride);
        $rows    = [];
        for ($y = 0; $y < $height; $y++) {
            $pos    = $y * $rowBytes;
            $filter = ord($raw[$pos]);
            $cur    = substr($raw, $pos + 1, $stride);
            $out    = '';

            for ($i = 0; $i < $stride; $i++) {
                $x = ord($cur[$i]);
                $a = ($i >= $channels) ? ord($out[$i - $channels]) : 0;
                $b = ord($prevRow[$i]);
                $c = ($i >= $channels) ? ord($prevRow[$i - $channels]) : 0;

                $val = match ($filter) {
                    0       => $x,
                    1       => ($x + $a) & 0xFF,
                    2       => ($x + $b) & 0xFF,
                    3       => ($x + intdiv($a + $b, 2)) & 0xFF,
                    4       => ($x + self::paethPredictor($a, $b, $c)) & 0xFF,
                    default => $x,
                };
                $out .= chr($val);
            }
            $rows[]  = $out;
            $prevRow = $out;
        }

        $scale = min(1.0, $maxDim / max($width, $height));
        $outW  = max(1, (int) round($width * $scale));
        $outH  = max(1, (int) round($height * $scale));

        $rects = '';
        for ($oy = 0; $oy < $outH; $oy++) {
            $sy  = min($height - 1, (int) floor($oy / $scale));
            $row = $rows[$sy];

            $runColor = null;
            $runStart = 0;

            for ($ox = 0; $ox <= $outW; $ox++) {
                $hex = null;
                if ($ox < $outW) {
                    $sx  = min($width - 1, (int) floor($ox / $scale));
                    $idx = $sx * $channels;
                    $a   = 255;

                    if ($colorType === 0) {
                        $g = ord($row[$idx]);
                        $r = $g;
                        $b = $g;
                    } elseif ($colorType === 2) {
                        $r = ord($row[$idx]);
                        $g = ord($row[$idx + 1]);
                        $b = ord($row[$idx + 2]);
                    } elseif ($colorType === 3) {
                        $pIdx = ord($row[$idx]);
                        [$r, $g, $b] = $palette[$pIdx] ?? [255, 255, 255];
                        $a = $trns[$pIdx] ?? 255;
                    } elseif ($colorType === 4) {
                        $g = ord($row[$idx]);
                        $r = $g;
                        $b = $g;
                        $a = ord($row[$idx + 1]);
                    } else {
                        $r = ord($row[$idx]);
                        $g = ord($row[$idx + 1]);
                        $b = ord($row[$idx + 2]);
                        $a = ord($row[$idx + 3]);
                    }

                    if ($a >= 25) {
                        // Blend semi-transparan di atas latar putih
                        if ($a < 255) {
                            $af = $a / 255.0;
                            $r  = (int) round($r * $af + 255 * (1.0 - $af));
                            $g  = (int) round($g * $af + 255 * (1.0 - $af));
                            $b  = (int) round($b * $af + 255 * (1.0 - $af));
                        }
                        if ($r < 250 || $g < 250 || $b < 250) {
                            $hex = sprintf('#%02x%02x%02x', $r, $g, $b);
                        }
                    }
                }

                if ($hex !== $runColor) {
                    if ($runColor !== null) {
                        $wRun = $ox - $runStart;
                        $rects .= '<rect x="' . $runStart . '" y="' . $oy . '" width="' . $wRun . '" height="1" fill="' . $runColor . '"/>';
                    }
                    $runColor = $hex;
                    $runStart = $ox;
                }
            }
        }

        if ($rects === '') {
            return '';
        }

        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' . $outW . ' ' . $outH . '">' . $rects . '</svg>';
        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }

    private static function paethPredictor(int $a, int $b, int $c): int
    {
        $p  = $a + $b - $c;
        $pa = abs($p - $a);
        $pb = abs($p - $b);
        $pc = abs($p - $c);
        if ($pa <= $pb && $pa <= $pc) {
            return $a;
        }
        return ($pb <= $pc) ? $b : $c;
    }

    /**
     * Simpan JPEG base64 dari browser canvas (untuk TTD Direktur) ke disk atau DB media_uploads.
     */
    public static function saveJpegDataUriMedia(string $dataUri, string $folder, ?string $oldPath = null): ?string
    {
        if (! str_starts_with($dataUri, 'data:image/jpeg;base64,')) {
            return null;
        }
        $bytes = base64_decode(substr($dataUri, strlen('data:image/jpeg;base64,')), true);
        if ($bytes === false || strlen($bytes) < 100 || strlen($bytes) > 2500000) {
            return null;
        }

        $folder  = trim(basename($folder), '/\\');
        $newName = bin2hex(random_bytes(12)) . '.jpg';
        $isVercel = (bool) (getenv('VERCEL') || getenv('VERCEL_ENV'));

        $publicDir = rtrim(FCPATH, '/\\') . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . $folder;
        $usePublic = ! $isVercel;
        if ($usePublic) {
            if (! is_dir($publicDir)) {
                @mkdir($publicDir, 0775, true);
            }
            $usePublic = is_dir($publicDir) && is_writable($publicDir);
        }

        helper('asset');
        if ($usePublic) {
            @file_put_contents($publicDir . DIRECTORY_SEPARATOR . $newName, $bytes);
            delete_uploaded_media($oldPath);
            return 'uploads/' . $folder . '/' . $newName;
        }

        $writeDir = rtrim(WRITEPATH, '/\\') . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . $folder;
        if (! is_dir($writeDir)) {
            @mkdir($writeDir, 0775, true);
        }
        @file_put_contents($writeDir . DIRECTORY_SEPARATOR . $newName, $bytes);

        $relPath = 'media/' . $folder . '/' . $newName;
        try {
            $db = Database::connect();
            $db->query(
                'CREATE TABLE IF NOT EXISTS `media_uploads` ('
                . '`path` VARCHAR(255) NOT NULL PRIMARY KEY,'
                . '`mime` VARCHAR(100) NOT NULL,'
                . '`data` LONGBLOB NOT NULL,'
                . '`created_at` DATETIME NULL'
                . ') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci'
            );
            $db->query(
                'REPLACE INTO `media_uploads` (`path`, `mime`, `data`, `created_at`) VALUES (?, ?, ?, ?)',
                [$relPath, 'image/jpeg', $bytes, date('Y-m-d H:i:s')]
            );
        } catch (\Throwable $e) {
            log_message('error', 'saveJpegDataUriMedia failed: ' . $e->getMessage());
        }

        delete_uploaded_media($oldPath);
        return $relPath;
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

        $headerRowIdx = 0;
        $noCol        = -1;
        $nameCol      = 0;
        $roleCol      = 1;
        $idCol        = 2;
        $hasHeader    = false;

        $scanLimit = min(25, count($rows));
        for ($rIdx = 0; $rIdx < $scanLimit; $rIdx++) {
            $candidate = array_map(static fn ($v) => strtolower(trim((string) $v)), $rows[$rIdx]);
            $foundName = -1;
            $foundRole = -1;
            $foundId   = -1;
            $foundNo   = -1;

            foreach ($candidate as $idx => $cell) {
                if ($cell === '') {
                    continue;
                }
                if (in_array($cell, ['no', 'no.', 'nomor'], true)) {
                    $foundNo = $idx;
                } elseif (in_array($cell, ['nama', 'nama lengkap', 'name', 'peserta'], true) || str_contains($cell, 'nama lengkap')) {
                    $foundName = $idx;
                } elseif (in_array($cell, ['npm', 'nim', 'nis', 'no_id', 'id'], true) || str_contains($cell, 'nim') || str_contains($cell, 'npm')) {
                    $foundId = $idx;
                } elseif (
                    in_array($cell, ['keterangan', 'peran', 'sebagai', 'jabatan', 'kategori', 'role'], true)
                    || str_contains($cell, 'peran')
                    || str_contains($cell, 'sebagai')
                    || str_contains($cell, 'keterangan')
                ) {
                    $foundRole = $idx;
                }
            }

            if ($foundName !== -1 && ($foundRole !== -1 || $foundId !== -1 || $foundNo !== -1)) {
                $headerRowIdx = $rIdx;
                $noCol        = $foundNo;
                $nameCol      = $foundName;
                $roleCol      = $foundRole !== -1 ? $foundRole : ($foundName + 2);
                $idCol        = $foundId !== -1 ? $foundId : ($foundName + 1);
                $hasHeader    = true;
                break;
            }
        }

        if (! $hasHeader) {
            $firstRow = array_map(static fn ($v) => strtolower(trim((string) $v)), $rows[0]);
            foreach ($firstRow as $idx => $cell) {
                if (in_array($cell, ['nama', 'nama lengkap', 'name', 'peserta'], true) || str_contains($cell, 'nama')) {
                    $nameCol   = $idx;
                    $hasHeader = true;
                } elseif (in_array($cell, ['peran', 'sebagai', 'jabatan', 'kategori', 'role', 'keterangan'], true) || str_contains($cell, 'peran') || str_contains($cell, 'sebagai')) {
                    $roleCol   = $idx;
                    $hasHeader = true;
                } elseif (in_array($cell, ['nim', 'npm', 'nis', 'instansi', 'no_id', 'id'], true) || str_contains($cell, 'nim') || str_contains($cell, 'npm') || str_contains($cell, 'instansi')) {
                    $idCol     = $idx;
                    $hasHeader = true;
                }
            }
        }

        $start      = $hasHeader ? ($headerRowIdx + 1) : 0;
        $recipients = [];

        for ($i = $start, $n = count($rows); $i < $n; $i++) {
            $r     = $rows[$i];
            $noVal = $noCol >= 0 ? trim((string) ($r[$noCol] ?? '')) : '';
            $name  = trim((string) ($r[$nameCol] ?? ''));
            $role  = trim((string) ($r[$roleCol] ?? ''));
            $ident = trim((string) ($r[$idCol] ?? ''));

            // Baris lanjutan dari sel yang ter-wrap (kolom No. dan NPM kosong)
            if ($noCol >= 0 && $noVal === '' && $ident === '' && ! empty($recipients)) {
                $lastIdx = count($recipients) - 1;
                if ($name !== '') {
                    $recipients[$lastIdx]['recipient_name'] = mb_substr(trim($recipients[$lastIdx]['recipient_name'] . ' ' . $name), 0, 180);
                }
                if ($role !== '') {
                    $prevRole = $recipients[$lastIdx]['role_label'] === 'Peserta' ? '' : $recipients[$lastIdx]['role_label'];
                    $recipients[$lastIdx]['role_label'] = mb_substr(trim($prevRole . ' ' . $role), 0, 120) ?: 'Peserta';
                }
                continue;
            }

            if ($name === '') {
                continue;
            }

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
     * Buat file template .xlsx standar Polsri ("Daftar Usulan Nama Penerima Piagam Penghargaan") siap isi untuk Ormawa.
     */
    public static function buildTemplateXlsxBytes(): string
    {
        $cellXml = static function (string $ref, string $val, int $styleIdx): string {
            $escaped = htmlspecialchars($val, ENT_XML1 | ENT_QUOTES, 'UTF-8');
            return '<c r="' . $ref . '" s="' . $styleIdx . '" t="inlineStr"><is><t>' . $escaped . '</t></is></c>';
        };

        $rowsXml = '';

        // Baris 2: Judul Utama (merged A2:D2)
        $rowsXml .= '<row r="2" ht="22" customHeight="1">'
            . $cellXml('A2', 'DAFTAR USULAN NAMA PENERIMA PIAGAM PENGHARGAAN', 1)
            . '<c r="B2" s="1"/><c r="C2" s="1"/><c r="D2" s="1"/>'
            . '</row>';

        // Baris 4-7: Blok Informasi Ormawa & Kepengurusan
        $metaRows = [
            4 => ['Nama Ormawa', ': [Isi Nama Ormawa / HMJ / UKM]'],
            5 => ['Masa Kepengurusan', ': [Contoh: 01 April 2026 - 20 Februari 2027]'],
            6 => ['Tahun Kepengurusan', ': ' . date('Y')],
            7 => ['Jumlah Penerima Piagam Penghargaan', ': [Isi Jumlah Penerima]'],
        ];
        foreach ($metaRows as $rNum => [$label, $val]) {
            $rowsXml .= '<row r="' . $rNum . '">'
                . $cellXml('A' . $rNum, $label, 2)
                . '<c r="B' . $rNum . '" s="2"/>'
                . $cellXml('C' . $rNum, $val, 2)
                . '<c r="D' . $rNum . '" s="2"/>'
                . '</row>';
        }

        // Baris 9: Header Tabel
        $rowsXml .= '<row r="9" ht="20" customHeight="1">'
            . $cellXml('A9', 'No.', 3)
            . $cellXml('B9', 'Nama Lengkap', 3)
            . $cellXml('C9', 'NPM', 3)
            . $cellXml('D9', 'Keterangan', 3)
            . '</row>';

        // Baris 10-12: Contoh Baris Isian
        $sampleRows = [
            10 => ['1.', 'Ahmad Fauzi', '062330901001', 'Ketua Umum'],
            11 => ['2.', 'Siti Nurhaliza', '062330901002', 'Sekretaris Umum'],
            12 => ['3.', 'Budi Santoso', '062430901003', 'Anggota Divisi / Peserta'],
        ];
        foreach ($sampleRows as $rNum => $cols) {
            $rowsXml .= '<row r="' . $rNum . '">'
                . $cellXml('A' . $rNum, $cols[0], 4)
                . $cellXml('B' . $rNum, $cols[1], 5)
                . $cellXml('C' . $rNum, $cols[2], 4)
                . $cellXml('D' . $rNum, $cols[3], 5)
                . '</row>';
        }

        $contentTypes = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '</Types>';

        $rels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>';

        $wbRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>';

        $styles = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<fonts count="3">'
            . '<font><sz val="11"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="12"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="11"/><name val="Calibri"/></font>'
            . '</fonts>'
            . '<fills count="3">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFE2E8F0"/><bgColor indexed="64"/></patternFill></fill>'
            . '</fills>'
            . '<borders count="2">'
            . '<border><left/><right/><top/><bottom/><diagonal/></border>'
            . '<border><left style="thin"><color auto="1"/></left><right style="thin"><color auto="1"/></right><top style="thin"><color auto="1"/></top><bottom style="thin"><color auto="1"/></bottom><diagonal/></border>'
            . '</borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="6">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="1" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="2" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="2" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center" wrapText="1"/></xf>'
            . '</cellXfs>'
            . '</styleSheet>';

        $workbook = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" '
            . 'xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets><sheet name="Sheet1" sheetId="1" r:id="rId1"/></sheets>'
            . '</workbook>';

        $sheet = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<cols>'
            . '<col min="1" max="1" width="7" customWidth="1"/>'
            . '<col min="2" max="2" width="32" customWidth="1"/>'
            . '<col min="3" max="3" width="20" customWidth="1"/>'
            . '<col min="4" max="4" width="38" customWidth="1"/>'
            . '</cols>'
            . '<sheetData>' . $rowsXml . '</sheetData>'
            . '<mergeCells count="1"><mergeCell ref="A2:D2"/></mergeCells>'
            . '</worksheet>';

        $tmp = tempnam(sys_get_temp_dir(), 'tpl_xlsx_');
        $zip = new ZipArchive();
        if ($zip->open($tmp, ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('Gagal membuat template Excel.');
        }
        $zip->addFromString('[Content_Types].xml', $contentTypes);
        $zip->addFromString('_rels/.rels', $rels);
        $zip->addFromString('xl/_rels/workbook.xml.rels', $wbRels);
        $zip->addFromString('xl/styles.xml', $styles);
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

    /**
     * Unggah file (PDF/ZIP) hasil generate ke Google Drive melalui Google Apps Script Web App webhook.
     *
     * @return array{url: string, file_id: string}|null
     */
    public static function uploadBytesToGoogleDriveWebhook(string $bytes, string $filename, string $mimeType, array $security): ?array
    {
        $webhookUrl = trim((string) ($security['gdrive_webhook_url'] ?? ''));
        if ($webhookUrl === '' || ! function_exists('curl_init')) {
            return null;
        }

        $payload = json_encode([
            'token'     => (string) ($security['gdrive_webhook_secret'] ?? ''),
            'folder_id' => (string) ($security['gdrive_folder_id'] ?? ''),
            'filename'  => $filename,
            'mimeType'  => $mimeType,
            'base64'    => base64_encode($bytes),
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        $ch = curl_init($webhookUrl);
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $payload,
            CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_MAXREDIRS      => 5,
            CURLOPT_TIMEOUT        => 45,
        ]);
        $resp = curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if (! is_string($resp) || $code < 200 || $code >= 400) {
            return null;
        }

        $json = json_decode($resp, true);
        if (! is_array($json) || empty($json['url'])) {
            return null;
        }

        return [
            'url'     => (string) $json['url'],
            'file_id' => (string) ($json['fileId'] ?? $json['file_id'] ?? ''),
        ];
    }

    /**
     * Bersihkan blob file lampiran dan ribuan baris penerima dari database setelah masuk Google Drive.
     */
    public static function purgeDbPayloadForRequest(int $requestId, array $row, bool $purgeRecipients = true, bool $purgeAttachments = true): int
    {
        helper('asset');
        $db      = Database::connect();
        $removed = 0;

        if ($purgeRecipients) {
            $cnt = (int) $db->table('certificate_recipients')->where('request_id', $requestId)->countAllResults();
            if ($cnt > 0) {
                if ((int) ($row['recipient_total'] ?? 0) < $cnt) {
                    $db->table('certificate_requests')->where('id', $requestId)->update(['recipient_total' => $cnt]);
                }
                $db->table('certificate_recipients')->where('request_id', $requestId)->delete();
                $removed += $cnt;
            }
        }

        if ($purgeAttachments) {
            $cols = ['proposal_file_path', 'lpj_file_path', 'excel_file_path', 'excel_2_file_path', 'excel_3_file_path'];
            $clearUpdate = [];
            foreach ($cols as $col) {
                if (! empty($row[$col])) {
                    delete_uploaded_media((string) $row[$col]);
                    $clearUpdate[$col] = null;
                }
            }
            if (! empty($clearUpdate)) {
                $db->table('certificate_requests')->where('id', $requestId)->update($clearUpdate);
            }

            $revs = $db->table('certificate_revisions')
                ->select('id, attachment_path')
                ->where('request_id', $requestId)
                ->where('attachment_path IS NOT NULL', null, false)
                ->get()
                ->getResultArray();
            foreach ($revs as $rev) {
                if (! empty($rev['attachment_path'])) {
                    delete_uploaded_media((string) $rev['attachment_path']);
                }
            }
            if (! empty($revs)) {
                $db->table('certificate_revisions')
                    ->where('request_id', $requestId)
                    ->update(['attachment_path' => null]);
            }
        }

        return $removed;
    }
}
