<?php
namespace App\Controllers;

use CodeIgniter\Exceptions\PageNotFoundException;

class Assets extends BaseController
{
    // Generic (opsional): /uploads/{folder}/{nama-file}
    public function generic(string $folder, string $filename)
    {
        $folder   = basename($folder);
        $filename = basename($filename);

        $file = rtrim(FCPATH, '/\\') . "/uploads/{$folder}/{$filename}";
        if (! is_file($file)) {
            throw PageNotFoundException::forPageNotFound('File not found');
        }

        $mime = mime_content_type($file) ?: 'application/octet-stream';
        return $this->response
            ->setHeader('Content-Type', $mime)
            ->setHeader('Cache-Control', 'public, max-age=604800')
            ->setBody(file_get_contents($file));
    }
}
