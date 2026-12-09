<?php
namespace App\Controllers;

use CodeIgniter\Exceptions\PageNotFoundException;

class Assets extends BaseController
{
    // Generic (opsional): /uploads/{folder}/{nama-file} atau /media/{folder}/{nama-file}
    public function generic(string $folder, string $filename)
    {
        $folder   = basename($folder);
        $filename = basename($filename);

        $candidates = [
            rtrim(FCPATH, '/\\') . "/uploads/{$folder}/{$filename}",
            rtrim(WRITEPATH, '/\\') . "/uploads/{$folder}/{$filename}",
        ];

        foreach ($candidates as $file) {
            if (is_file($file)) {
                $mime = mime_content_type($file) ?: 'application/octet-stream';
                return $this->response
                    ->setHeader('Content-Type', $mime)
                    ->setHeader('Cache-Control', 'public, max-age=604800')
                    ->setBody(file_get_contents($file));
            }
        }

        try {
            $db  = \Config\Database::connect();
            $row = $db->query(
                'SELECT `mime`, `data` FROM `media_uploads` WHERE `path` IN (?, ?) LIMIT 1',
                ["media/{$folder}/{$filename}", "uploads/{$folder}/{$filename}"]
            )->getRowArray();

            if ($row && isset($row['data'])) {
                return $this->response
                    ->setHeader('Content-Type', $row['mime'] ?: 'application/octet-stream')
                    ->setHeader('Cache-Control', 'public, max-age=604800')
                    ->setBody($row['data']);
            }
        } catch (\Throwable $e) {
            // Abaikan jika tabel media_uploads belum ada
        }

        throw PageNotFoundException::forPageNotFound('File not found');
    }
}
