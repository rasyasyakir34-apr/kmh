<?php

namespace App\Libraries;

use App\Models\SettingModel;
use Config\Database;
use RuntimeException;
use ZipArchive;

class PrestasiExcelService
{
    public const SETTING_KEY = 'prestasi_excel_config';
    private static bool $schemaReady = false;

    public static function ensureSchema(): void
    {
        if (self::$schemaReady) {
            return;
        }

        $db = Database::connect();
        $db->query(
            'CREATE TABLE IF NOT EXISTS `prestasi_excel_entries` ('
            . '`id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,'
            . '`student_name` VARCHAR(160) NOT NULL,'
            . '`npm` VARCHAR(40) NOT NULL,'
            . '`department` VARCHAR(140) NOT NULL,'
            . '`achievement_title` VARCHAR(220) NOT NULL,'
            . '`level` VARCHAR(60) NOT NULL DEFAULT \'Nasional\','
            . '`rank_title` VARCHAR(100) NOT NULL,'
            . '`event_year` VARCHAR(10) NOT NULL,'
            . '`organizer` VARCHAR(160) NULL,'
            . '`evidence_url` VARCHAR(500) NULL,'
            . '`created_at` DATETIME NULL,'
            . 'PRIMARY KEY (`id`),'
            . 'KEY `idx_prestasi_excel_year` (`event_year`)'
            . ') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci'
        );

        // Seed 2 contoh data dummy awal jika tabel masih kosong dan belum pernah di-seed
        try {
            $seeded = $db->table('settings')->where('key', 'prestasi_excel_seeded')->get()->getRowArray();
            if (! $seeded) {
                $cnt = (int) $db->table('prestasi_excel_entries')->countAllResults();
                $now = date('Y-m-d H:i:s');
                if ($cnt === 0) {
                    $db->table('prestasi_excel_entries')->insertBatch([
                        [
                            'student_name'      => 'Ahmad Fauzi',
                            'npm'               => '062330901001',
                            'department'        => 'Manajemen Informatika',
                            'achievement_title' => 'Lomba Desain UI/UX Nasional',
                            'level'             => 'Nasional',
                            'rank_title'        => 'Juara 1',
                            'event_year'        => date('Y'),
                            'organizer'         => 'Kemendiktisaintek',
                            'evidence_url'      => 'https://drive.google.com/',
                            'created_at'        => $now,
                        ],
                        [
                            'student_name'      => 'Siti Nurhaliza',
                            'npm'               => '062330901002',
                            'department'        => 'Teknik Elektro',
                            'achievement_title' => 'Kontes Robot Indonesia',
                            'level'             => 'Internasional',
                            'rank_title'        => 'Medali Perak',
                            'event_year'        => date('Y'),
                            'organizer'         => 'Puspresnas',
                            'evidence_url'      => 'https://drive.google.com/',
                            'created_at'        => $now,
                        ],
                    ]);
                }
                $db->table('settings')->insert([
                    'key'        => 'prestasi_excel_seeded',
                    'value'      => '1',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        } catch (\Throwable $e) {
            // Abaikan bila seeding sudah berjalan paralel
        }

        self::$schemaReady = true;
    }

    public static function getEntries(int $limit = 300): array
    {
        try {
            self::ensureSchema();
            return Database::connect()
                ->table('prestasi_excel_entries')
                ->orderBy('id', 'DESC')
                ->limit($limit)
                ->get()
                ->getResultArray();
        } catch (\Throwable $e) {
            return [];
        }
    }

    public static function addEntry(array $data): int
    {
        self::ensureSchema();
        $db = Database::connect();
        $db->table('prestasi_excel_entries')->insert([
            'student_name'      => mb_substr(trim((string) ($data['student_name'] ?? '')), 0, 160),
            'npm'               => mb_substr(trim((string) ($data['npm'] ?? '')), 0, 40),
            'department'        => mb_substr(trim((string) ($data['department'] ?? '')), 0, 140),
            'achievement_title' => mb_substr(trim((string) ($data['achievement_title'] ?? '')), 0, 220),
            'level'             => mb_substr(trim((string) ($data['level'] ?? 'Nasional')), 0, 60),
            'rank_title'        => mb_substr(trim((string) ($data['rank_title'] ?? '')), 0, 100),
            'event_year'        => mb_substr(trim((string) ($data['event_year'] ?? date('Y'))), 0, 10),
            'organizer'         => mb_substr(trim((string) ($data['organizer'] ?? '')), 0, 160),
            'evidence_url'      => mb_substr(trim((string) ($data['evidence_url'] ?? '')), 0, 500),
            'created_at'        => date('Y-m-d H:i:s'),
        ]);

        return (int) $db->insertID();
    }

    public static function deleteEntry(int $id): bool
    {
        if ($id <= 0) {
            return false;
        }
        self::ensureSchema();
        return (bool) Database::connect()
            ->table('prestasi_excel_entries')
            ->where('id', $id)
            ->delete();
    }

    public static function defaultConfig(): array
    {
        return [
            'sheet_url'   => '',
            'sheet_title' => 'Input Data Prestasi Mahasiswa (Excel / Spreadsheet)',
            'sheet_note'  => 'Mahasiswa Politeknik Negeri Sriwijaya dapat langsung menginputkan data prestasi akademik maupun non-akademik melalui tautan Excel di bawah ini (Nama, NPM, Jurusan/Prodi, Nama Lomba/Prestasi, Tingkat, Peringkat, Tahun, Penyelenggara, dan Link Bukti).',
            'is_active'   => 1,
        ];
    }

    public static function getConfig(): array
    {
        $defaults = self::defaultConfig();
        try {
            $saved = (new SettingModel())->getJson(self::SETTING_KEY, []);
            if (! is_array($saved)) {
                $saved = [];
            }
        } catch (\Throwable $e) {
            $saved = [];
        }

        $cfg        = array_merge($defaults, $saved);
        $customUrl  = trim((string) ($cfg['sheet_url'] ?? ''));
        $dummyUrl   = base_url('prestasi/excel');
        $isDummy    = ($customUrl === '');

        $cfg['custom_sheet_url'] = $customUrl;
        $cfg['sheet_url']        = $isDummy ? $dummyUrl : $customUrl;
        $cfg['is_dummy']         = $isDummy;
        $cfg['sheet_title']      = trim((string) ($cfg['sheet_title'] ?? '')) ?: $defaults['sheet_title'];
        $cfg['sheet_note']       = trim((string) ($cfg['sheet_note'] ?? '')) ?: $defaults['sheet_note'];
        $cfg['is_active']        = (int) ($cfg['is_active'] ?? 1) === 1 ? 1 : 0;
        $cfg['export_url']       = $isDummy ? base_url('prestasi/excel/export') : self::deriveExportUrl($customUrl);

        return $cfg;
    }

    public static function saveConfig(array $input): bool
    {
        $defaults = self::defaultConfig();
        $payload  = [
            'sheet_url'   => trim((string) ($input['sheet_url'] ?? '')),
            'sheet_title' => trim((string) ($input['sheet_title'] ?? '')) ?: $defaults['sheet_title'],
            'sheet_note'  => trim((string) ($input['sheet_note'] ?? '')) ?: $defaults['sheet_note'],
            'is_active'   => ! empty($input['is_active']) ? 1 : 0,
        ];

        return (new SettingModel())->setJson(self::SETTING_KEY, $payload);
    }

    /**
     * Jika URL berasal dari Google Sheets, turunkan link ekspor .xlsx langsung.
     */
    public static function deriveExportUrl(string $url): string
    {
        $url = trim($url);
        if ($url === '') {
            return '';
        }

        if (preg_match('#https?://docs\.google\.com/spreadsheets/d/([a-zA-Z0-9_-]+)#', $url, $m)) {
            $id  = $m[1];
            $gid = '';
            if (preg_match('~[?&#]gid=(\d+)~', $url, $g)) {
                $gid = '&gid=' . $g[1];
            }
            return 'https://docs.google.com/spreadsheets/d/' . $id . '/export?format=xlsx' . $gid;
        }

        return '';
    }

    /**
     * Template .xlsx kosong dengan contoh baris.
     */
    public static function buildTemplateXlsxBytes(): string
    {
        $samples = [
            ['1.', 'Ahmad Fauzi', '062330901001', 'Manajemen Informatika', 'Lomba Desain UI/UX Nasional', 'Nasional', 'Juara 1', date('Y'), 'Kemendiktisaintek', 'https://drive.google.com/...'],
            ['2.', 'Siti Nurhaliza', '062330901002', 'Teknik Elektro', 'Kontes Robot Indonesia', 'Internasional', 'Medali Perak', date('Y'), 'Puspresnas', 'https://drive.google.com/...'],
        ];

        return self::buildWorkbookXlsx($samples);
    }

    /**
     * Ekspor seluruh data prestasi yang diinput mahasiswa ke format .xlsx.
     */
    public static function buildFilledXlsxBytes(array $entries): string
    {
        $dataRows = [];
        foreach (array_values($entries) as $idx => $e) {
            $dataRows[] = [
                ($idx + 1) . '.',
                (string) ($e['student_name'] ?? ''),
                (string) ($e['npm'] ?? ''),
                (string) ($e['department'] ?? ''),
                (string) ($e['achievement_title'] ?? ''),
                (string) ($e['level'] ?? ''),
                (string) ($e['rank_title'] ?? ''),
                (string) ($e['event_year'] ?? ''),
                (string) ($e['organizer'] ?? ''),
                (string) ($e['evidence_url'] ?? ''),
            ];
        }

        if (empty($dataRows)) {
            return self::buildTemplateXlsxBytes();
        }

        return self::buildWorkbookXlsx($dataRows);
    }

    private static function buildWorkbookXlsx(array $dataRows): string
    {
        $cellXml = static function (string $ref, string $val, int $styleIdx): string {
            $escaped = htmlspecialchars($val, ENT_XML1 | ENT_QUOTES, 'UTF-8');
            return '<c r="' . $ref . '" s="' . $styleIdx . '" t="inlineStr"><is><t>' . $escaped . '</t></is></c>';
        };

        $rowsXml = '';
        $rowsXml .= '<row r="2" ht="22" customHeight="1">'
            . $cellXml('A2', 'DAFTAR PENDATAAN PRESTASI MAHASISWA POLITEKNIK NEGERI SRIWIJAYA', 1)
            . '<c r="B2" s="1"/><c r="C2" s="1"/><c r="D2" s="1"/><c r="E2" s="1"/>'
            . '<c r="F2" s="1"/><c r="G2" s="1"/><c r="H2" s="1"/><c r="I2" s="1"/><c r="J2" s="1"/>'
            . '</row>';

        $headers = [
            'A9' => 'No.',
            'B9' => 'Nama Mahasiswa',
            'C9' => 'NPM',
            'D9' => 'Jurusan / Prodi',
            'E9' => 'Nama Lomba / Prestasi',
            'F9' => 'Tingkat',
            'G9' => 'Peringkat / Juara',
            'H9' => 'Tahun',
            'I9' => 'Penyelenggara',
            'J9' => 'Link Bukti Sertifikat',
        ];
        $rowsXml .= '<row r="9" ht="20" customHeight="1">';
        foreach ($headers as $ref => $label) {
            $rowsXml .= $cellXml($ref, $label, 3);
        }
        $rowsXml .= '</row>';

        $cols = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J'];
        foreach (array_values($dataRows) as $idx => $vals) {
            $rNum     = 10 + $idx;
            $rowsXml .= '<row r="' . $rNum . '">';
            foreach ($cols as $cIdx => $colLetter) {
                $val   = (string) ($vals[$cIdx] ?? '');
                $style = in_array($cIdx, [0, 2, 5, 7], true) ? 4 : 5;
                $rowsXml .= $cellXml($colLetter . $rNum, $val, $style);
            }
            $rowsXml .= '</row>';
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
            . '<sheets><sheet name="Data Prestasi" sheetId="1" r:id="rId1"/></sheets>'
            . '</workbook>';

        $sheet = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<cols>'
            . '<col min="1" max="1" width="6" customWidth="1"/>'
            . '<col min="2" max="2" width="26" customWidth="1"/>'
            . '<col min="3" max="3" width="16" customWidth="1"/>'
            . '<col min="4" max="4" width="24" customWidth="1"/>'
            . '<col min="5" max="5" width="32" customWidth="1"/>'
            . '<col min="6" max="6" width="15" customWidth="1"/>'
            . '<col min="7" max="7" width="18" customWidth="1"/>'
            . '<col min="8" max="8" width="10" customWidth="1"/>'
            . '<col min="9" max="9" width="24" customWidth="1"/>'
            . '<col min="10" max="10" width="30" customWidth="1"/>'
            . '</cols>'
            . '<sheetData>' . $rowsXml . '</sheetData>'
            . '<mergeCells count="1"><mergeCell ref="A2:J2"/></mergeCells>'
            . '</worksheet>';

        $tmp = tempnam(sys_get_temp_dir(), 'tpl_prestasi_');
        $zip = new ZipArchive();
        if ($zip->open($tmp, ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('Gagal membuat file Excel prestasi.');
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
}
