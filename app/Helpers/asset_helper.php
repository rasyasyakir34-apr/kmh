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

        $p    = ltrim($p, '/');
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
