<?php

if (! function_exists('asset_url')) {
    /**
     * Build URL aset relatif yg aman utk dua skenario:
     * - Webroot = /public
     * - Webroot = root project (file sebenernya di /public/...)
     *
     * Simpan path relatif di DB tanpa "public/" dan tanpa "/" depan,
     * contoh: uploads/carousel/xxx.jpg
     */
    function asset_url(?string $path): string
    {
        $p = ltrim((string) $path, '/');
        if ($p === '') return base_url(); // fallback

        $root = rtrim(FCPATH, '/\\') . DIRECTORY_SEPARATOR;
        $abs1 = $root . $p;                                   // .../uploads/...
        $abs2 = $root . 'public' . DIRECTORY_SEPARATOR . $p;  // .../public/uploads/...

        // kalau file tidak ada di abs1 tapi ada di abs2, prefix-i "public/"
        if (!is_file($abs1) && is_file($abs2)) {
            return base_url('public/' . $p);
        }
        return base_url($p);
    }
}

if (! function_exists('resolve_media_url')) {
    /**
     * Kembalikan URL gambar valid (URL eksternal atau file lokal yang benar-benar ada),
     * atau string kosong jika file tidak ditemukan.
     */
    function resolve_media_url(?string $path): string
    {
        $p = trim((string) $path);
        if ($p === '') {
            return '';
        }
        if (str_starts_with($p, 'http://') || str_starts_with($p, 'https://')) {
            return $p;
        }

        $p = ltrim($p, '/');
        if (str_starts_with($p, 'media/')) {
            return base_url($p);
        }

        $root = rtrim(FCPATH, '/\\') . DIRECTORY_SEPARATOR;
        if (is_file($root . $p)) {
            return base_url($p);
        }
        if (is_file($root . 'public' . DIRECTORY_SEPARATOR . $p)) {
            return base_url('public/' . $p);
        }
        return '';
    }
}

if (! function_exists('delete_uploaded_media')) {
    /**
     * Hapus file media dari disk (FCPATH / WRITEPATH) maupun tabel media_uploads jika ada.
     */
    function delete_uploaded_media(?string $relPath): void
    {
        $rel = ltrim(trim((string) $relPath), '/');
        if ($rel === '') {
            return;
        }

        if (str_starts_with($rel, 'uploads/')) {
            $absPublic = rtrim(FCPATH, '/\\') . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $rel);
            if (is_file($absPublic) && is_writable($absPublic)) {
                @unlink($absPublic);
            }
            $absWrite = rtrim(WRITEPATH, '/\\') . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $rel);
            if (is_file($absWrite)) {
                @unlink($absWrite);
            }
        } elseif (str_starts_with($rel, 'media/')) {
            $sub = substr($rel, strlen('media/'));
            $absWrite = rtrim(WRITEPATH, '/\\') . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $sub);
            if (is_file($absWrite)) {
                @unlink($absWrite);
            }
        }

        if (str_starts_with($rel, 'media/') || str_starts_with($rel, 'uploads/')) {
            try {
                $db = \Config\Database::connect();
                $db->query('DELETE FROM `media_uploads` WHERE `path` = ?', [$rel]);
            } catch (\Throwable $e) {
                // Tabel media_uploads mungkin belum dibuat di lingkungan lokal
            }
        }
    }
}

if (! function_exists('save_uploaded_media')) {
    /**
     * Simpan file upload ke public/uploads/{folder} (jika writable) atau ke
     * WRITEPATH/uploads/{folder} + database media_uploads (untuk Vercel serverless).
     *
     * @param mixed       $file
     * @param string      $folder
     * @param string|null $oldPath
     * @param bool        $resize
     * @param int         $maxW
     * @param int         $maxH
     * @return string|null Path relatif baru ('uploads/...' atau 'media/...') atau null jika tidak ada file valid.
     */
    function save_uploaded_media($file, string $folder, ?string $oldPath = null, bool $resize = false, int $maxW = 800, int $maxH = 800): ?string
    {
        if (! $file || ! is_object($file) || ! $file->isValid() || $file->hasMoved()) {
            return null;
        }

        $folder  = trim(basename($folder), '/\\');
        $newName = $file->getRandomName();
        $isVercel = (bool) (getenv('VERCEL') || getenv('VERCEL_ENV'));

        $publicDir = rtrim(FCPATH, '/\\') . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . $folder;
        $usePublic = ! $isVercel;
        if ($usePublic) {
            if (! is_dir($publicDir)) {
                @mkdir($publicDir, 0775, true);
            }
            $usePublic = is_dir($publicDir) && is_writable($publicDir);
        }

        if ($usePublic) {
            $file->move($publicDir, $newName);
            $destPath = $publicDir . DIRECTORY_SEPARATOR . $newName;
            if ($resize && function_exists('resize_uploaded_image')) {
                resize_uploaded_image($destPath, $maxW, $maxH);
            }
            delete_uploaded_media($oldPath);
            return 'uploads/' . $folder . '/' . $newName;
        }

        $writeDir = rtrim(WRITEPATH, '/\\') . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . $folder;
        if (! is_dir($writeDir)) {
            @mkdir($writeDir, 0775, true);
        }
        $file->move($writeDir, $newName);
        $destPath = $writeDir . DIRECTORY_SEPARATOR . $newName;

        if ($resize && function_exists('resize_uploaded_image')) {
            resize_uploaded_image($destPath, $maxW, $maxH);
        }

        $mime = @mime_content_type($destPath);
        if (! $mime && method_exists($file, 'getClientMimeType')) {
            $mime = $file->getClientMimeType();
        }
        $mime = $mime ?: 'application/octet-stream';

        $relPath = 'media/' . $folder . '/' . $newName;
        $bytes   = @file_get_contents($destPath);
        if ($bytes !== false) {
            try {
                $db = \Config\Database::connect();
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
                    [$relPath, $mime, $bytes, date('Y-m-d H:i:s')]
                );
            } catch (\Throwable $e) {
                log_message('error', 'save_uploaded_media DB store failed: ' . $e->getMessage());
            }
        }

        delete_uploaded_media($oldPath);
        return $relPath;
    }
}

if (! function_exists('format_title_case')) {
    /**
     * Format judul yang seluruhnya huruf kapital menjadi Title Case agar lebih nyaman dibaca,
     * tanpa mengubah data asli di database dan tetap mempertahankan akronim umum kampus.
     */
    function format_title_case(?string $title): string
    {
        $t = trim((string) $title);
        if ($t === '') {
            return '';
        }

        $hasLetters = (bool) preg_match('/\p{L}/u', $t);
        if (! $hasLetters || mb_strtoupper($t, 'UTF-8') !== $t) {
            return $t;
        }

        $formatted = mb_convert_case($t, MB_CASE_TITLE, 'UTF-8');
        $acronyms  = [
            'Polsri', 'Bem', 'Mpm', 'Dpm', 'Hmj', 'Ukm', 'Pkm', 'Pimnas', 'Kip',
            'Ika', 'Skkm', 'Sk', 'Lpj', 'It', 'Tik', 'Mi', 'Kri', 'Ipec', 'Gi',
            'Bei', 'Baznas', 'Kmi', 'Gemastik', 'Podsi', 'Ai', 'Gt', 'Rpc',
            'Bidiksiba', 'Ormawa', 'Sumsel',
        ];
        foreach ($acronyms as $word) {
            $formatted = preg_replace('/\b' . preg_quote($word, '/') . '\b/u', mb_strtoupper($word, 'UTF-8'), $formatted);
        }

        return $formatted;
    }
}

if (! function_exists('safe_excerpt')) {
    /**
     * Pastikan deskripsi kartu/artikel tetap rapi bila excerpt kosong atau terlalu pendek.
     */
    function safe_excerpt(?string $excerpt, ?string $content = null, string $fallback = 'Informasi resmi dari Layanan Kemahasiswaan Politeknik Negeri Sriwijaya.', int $maxLen = 160): string
    {
        $clean = trim(preg_replace('/\s+/u', ' ', strip_tags((string) $excerpt)));
        if (mb_strlen($clean, 'UTF-8') < 15 && ! empty($content)) {
            $fromContent = trim(preg_replace('/\s+/u', ' ', strip_tags((string) $content)));
            if (mb_strlen($fromContent, 'UTF-8') >= 15) {
                $clean = $fromContent;
            }
        }

        if (mb_strlen($clean, 'UTF-8') < 15) {
            return $fallback;
        }

        if (mb_strlen($clean, 'UTF-8') > $maxLen) {
            return rtrim(mb_substr($clean, 0, $maxLen - 1, 'UTF-8')) . '…';
        }

        return $clean;
    }
}

if (! function_exists('resize_uploaded_image')) {
    /**
     * Resize gambar secara aman tanpa crash bila ekstensi GD/Imagick belum aktif di PHP.
     */
    function resize_uploaded_image(string $filePath, int $maxWidth = 800, int $maxHeight = 800): bool
    {
        if (! is_file($filePath)) {
            return false;
        }

        if (! extension_loaded('gd') && ! extension_loaded('imagick')) {
            return false;
        }

        try {
            \Config\Services::image()
                ->withFile($filePath)
                ->resize($maxWidth, $maxHeight, true, 'width')
                ->save($filePath);
            return true;
        } catch (\Throwable $e) {
            log_message('warning', 'Image resize skipped: ' . $e->getMessage());
            return false;
        }
    }
}
