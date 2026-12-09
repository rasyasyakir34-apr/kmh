<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\DownloadModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class DownloadsController extends BaseController
{
    protected DownloadModel $download;

    public function __construct()
    {
        $this->download = new DownloadModel();
        helper(['text']);
    }

    // GET /download
    public function index()
    {
        $rows = $this->download
            ->where('is_published', 1)
            ->orderBy('id', 'DESC')
            ->findAll();

        return view('download/index', [
            'title'           => 'Dokumen & Unduhan Resmi – Kemahasiswaan Polsri',
            'metaDescription' => 'Unduh formulir, pedoman, dan arsip dokumen resmi Layanan Kemahasiswaan Politeknik Negeri Sriwijaya.',
            'pageTitle'       => 'Dokumen & Unduhan',
            'activeNav'       => 'download',
            'rows'            => $rows,
        ]);
    }

    // GET /download/{slug}
    public function show(string $slug)
    {
        $row = $this->download
            ->where('is_published', 1)
            ->groupStart()
                ->where('slug', $slug)
                ->orWhere('id', (int)$slug)
            ->groupEnd()
            ->first();

        if (! $row) {
            throw PageNotFoundException::forPageNotFound('Dokumen tidak ditemukan.');
        }

        return view('download/show', [
            'title'           => ($row['title'] ?? 'Dokumen') . ' – Arsip Kemahasiswaan Polsri',
            'metaDescription' => safe_excerpt($row['description'] ?? '', null, 'Detail dan unduhan berkas resmi Kemahasiswaan Politeknik Negeri Sriwijaya.'),
            'pageTitle'       => 'Detail Dokumen',
            'activeNav'       => 'download',
            'row'             => $row,
        ]);
    }

    // GET /download/file/{slug}  (stream dari WRITEPATH)
    public function file(string $slug)
    {
        $row = $this->download
            ->where('is_published', 1)
            ->groupStart()
                ->where('slug', $slug)
                ->orWhere('id', (int)$slug)
            ->groupEnd()
            ->first();

        if (! $row) {
            throw PageNotFoundException::forPageNotFound('File tidak ditemukan.');
        }

        $path = WRITEPATH . ($row['file_path'] ?? '');
        if (! is_file($path)) {
            throw PageNotFoundException::forPageNotFound('File fisik tidak ada.');
        }

        $mime = $row['mime'] ?? '';
        if ($mime === '' || $mime === 'application/octet-stream') {
            $mime = mime_content_type($path) ?: 'application/octet-stream';
        }

        // Gunakan ekstensi asli berkas untuk nama unduhan.
        $ext  = strtolower(pathinfo((string) ($row['file_path'] ?? ''), PATHINFO_EXTENSION)) ?: 'bin';
        $name = ($row['title'] ?? 'dokumen') . '.' . $ext;

        return $this->response
            ->setHeader('Content-Type', $mime)
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setHeader('Content-Disposition', 'inline; filename="' . $name . '"')
            ->setBody(file_get_contents($path));
    }
}
