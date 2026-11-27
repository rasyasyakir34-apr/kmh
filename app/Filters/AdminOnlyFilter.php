<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Membatasi akses hanya untuk role 'admin'.
 *
 * Dipakai mis. pada Manajemen User — role 'wadir' tidak boleh mengaksesnya.
 * Filter 'auth' harus dijalankan lebih dulu (menjamin user sudah login dan
 * role-nya admin/wadir) sebelum filter ini.
 */
class AdminOnlyFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $user = session()->get('user');
        $role = $user['role'] ?? '';

        if ($role !== 'admin') {
            return redirect()->to('/admin')
                ->with('error', 'Akses ditolak. Halaman ini hanya untuk admin.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // tidak diperlukan
    }
}
