<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class AuthFilter implements FilterInterface
{
    /**
     * Roles yang diizinkan mengakses area admin.
     */
    private const ADMIN_ROLES = ['admin', 'wadir', 'mahasiswa'];

    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        $user    = $session->get('user');

        // 1. Belum login sama sekali
        if (!$user) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // 2. Login tapi role tidak diizinkan akses admin
        $role = $user['role'] ?? '';
        if (!in_array($role, self::ADMIN_ROLES, true)) {
            // Destroy session agar tidak bisa bypass
            $session->destroy();
            return redirect()->to('/login')->with('error', 'Akses ditolak. Anda tidak memiliki izin admin.');
        }

        // 3. Batasi akses untuk role 'mahasiswa' (Akun Ormawa)
        if ($role === 'mahasiswa') {
            $uri  = service('uri');
            $rawPath = trim($uri->getPath(), '/');

            // Normalisasi path agar selalu berawalan 'admin' tanpa embel-embel subdirektori atau index.php
            $path = preg_replace('#^.*?admin#', 'admin', $rawPath);

            $orgId = (int) ($user['organization_id'] ?? 0);

            // Modul yang boleh diakses akun Ormawa:
            // - Dashboard: 'admin'
            // - Posts / Artikel: 'admin/posts*'
            // - Profil Organisasi sendiri: 'admin/organisasi/{orgId}/edit', 'admin/organisasi/{orgId}/update'
            // - Section / Divisi Organisasi sendiri: 'admin/organisasi/{orgId}/sections*'
            // - Jika akses 'admin/organisasi' langsung diarahkan ke edit profil organisasi miliknya
            if ($path === 'admin/organisasi' && $orgId > 0) {
                return redirect()->to(base_url("admin/organisasi/{$orgId}/edit"));
            }

            $isAllowed = false;
            if ($path === 'admin' || $path === '') {
                $isAllowed = true;
            } elseif (str_starts_with($path, 'admin/posts')) {
                $isAllowed = true;
            } elseif (str_starts_with($path, 'admin/sertifikat')) {
                $blockedForOrmawa = (bool) preg_match('#^admin/sertifikat/(settings|\d+/(approve|revision|generate))(/|$)#', $path);
                $isAllowed = ! $blockedForOrmawa;
            } elseif ($orgId > 0 && preg_match('#^admin/organisasi/' . $orgId . '(/.*)?$#', $path)) {
                $isAllowed = true;
            }

            if (!$isAllowed) {
                return redirect()->to(base_url('admin'))
                    ->with('error', 'Akses ditolak. Akun Ormawa hanya diizinkan mengelola profil organisasi, struktur divisi, dan artikel kegiatan organisasi Anda.');
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Tambah security header tambahan untuk area admin
        $response->setHeader('X-Frame-Options', 'DENY');
        $response->setHeader('X-Content-Type-Options', 'nosniff');
    }
}
