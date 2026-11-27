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
