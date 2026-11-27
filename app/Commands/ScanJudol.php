<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

/**
 * Perintah pemindai konten judi online ("judol") di database.
 *
 *   php spark scan:judol          -> hanya melaporkan temuan
 *   php spark scan:judol --fix    -> sekaligus sanitasi kolom HTML (hapus
 *                                    <script>/<iframe>/link judol) lalu simpan.
 *
 * Aman dijalankan dari CLI (tidak bisa diakses lewat web).
 */
class ScanJudol extends BaseCommand
{
    protected $group       = 'Security';
    protected $name        = 'scan:judol';
    protected $description = 'Pindai konten judi online (judol) di seluruh tabel database.';
    protected $usage       = 'scan:judol [--fix]';
    protected $options     = [
        '--fix' => 'Sanitasi otomatis kolom HTML (hapus script & link judol) lalu simpan.',
    ];

    /**
     * Tabel => daftar kolom yang diperiksa.
     * Format: 'tabel' => ['kolom_teks', 'kolom_html', ...]
     * Kolom yang berakhiran penanda HTML akan disanitasi saat --fix.
     */
    protected array $targets = [
        'posts'                 => ['title', 'slug', 'excerpt', 'content'],
        'prestasi'              => ['title', 'slug', 'excerpt', 'content'],
        'organizations'         => ['name', 'slug', 'description', 'vision', 'mission', 'website', 'instagram'],
        'organization_sections' => ['title', 'slug', 'content'],
        'banners'               => ['title', 'caption', 'url'],
        'carousel_images'       => ['title', 'link'],
        'galleries'             => ['title', 'slug', 'caption'],
        'events'                => ['title', 'slug', 'summary'],
        'settings'              => ['key', 'value'],
        'menus'                 => ['title', 'url', 'slug'],
    ];

    /** Kolom yang berisi HTML dan aman disanitasi otomatis. */
    protected array $htmlColumns = ['content', 'excerpt', 'description', 'vision', 'mission', 'summary', 'caption', 'value'];

    public function run(array $params)
    {
        helper(['safety', 'url']);

        $fix = (bool) CLI::getOption('fix') || in_array('--fix', $params, true) || array_key_exists('fix', $params);

        $db      = db_connect();
        $found   = 0;
        $fixed   = 0;
        $checked = 0;

        CLI::write('Memindai konten judi online...', 'white');

        foreach ($this->targets as $table => $columns) {
            if (! $db->tableExists($table)) {
                continue;
            }

            // Hanya periksa kolom yang benar-benar ada di tabel.
            $cols = array_values(array_filter($columns, static fn ($c) => $db->fieldExists($c, $table)));
            if ($cols === []) {
                continue;
            }

            $select = 'id,' . implode(',', $cols);
            $rows   = $db->table($table)->select($select)->get()->getResultArray();
            $checked += count($rows);

            foreach ($rows as $row) {
                foreach ($cols as $col) {
                    $value = (string) ($row[$col] ?? '');
                    if ($value === '') {
                        continue;
                    }

                    $matches = gambling_matches($value);
                    if ($matches === []) {
                        continue;
                    }

                    // Khusus HTML: semakin berbahaya jika ada <script>/<iframe>/<a> keluar.
                    $found++;
                    $snippet = mb_substr((string) preg_replace('/\s+/u', ' ', strip_tags($value)), 0, 120);
                    CLI::write(sprintf(
                        '  [%s#%s] kolom "%s" -> %s',
                        $table,
                        $row['id'] ?? '?',
                        $col,
                        implode(', ', $matches)
                    ), 'yellow');
                    CLI::write('      ' . $snippet, 'light_gray');

                    if ($fix && in_array($col, $this->htmlColumns, true)) {
                        $clean = sanitize_html($value);
                        if ($clean !== $value) {
                            $db->table($table)->where('id', $row['id'])->update([$col => $clean]);
                            $fixed++;
                            CLI::write('      -> disanitasi ✔', 'green');
                        }
                    }
                }
            }
        }

        CLI::newLine();
        CLI::write(sprintf('Selesai. %d baris dipindai, %d temuan.', $checked, $found), $found > 0 ? 'yellow' : 'green');
        if ($fix) {
            CLI::write(sprintf('%d kolom disanitasi.', $fixed), 'green');
        } elseif ($found > 0) {
            CLI::write('Jalankan ulang dengan --fix untuk membersihkan kolom HTML.', 'white');
        }
    }
}
