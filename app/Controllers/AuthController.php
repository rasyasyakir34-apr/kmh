<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login()
    {
        // Jika sudah login, langsung ke admin
        if (session()->get('user')) {
            return redirect()->to('/admin');
        }

        return view('auth/login');
    }

    public function doLogin()
    {
        $email = trim((string) ($this->request->getPost('email') ?: $this->request->getPost('identity')));
        $pass  = (string) $this->request->getPost('password');

        // Validasi input dasar
        if (empty($email) || empty($pass)) {
            return redirect()->back()
                ->with('error', 'Email dan password wajib diisi.')
                ->withInput();
        }

        // 🔒 Throttle: batasi percobaan login gagal (anti brute-force) per IP+email.
        $cache    = cache();
        $ip       = $this->request->getIPAddress();
        $throttle = 'login_fail_' . sha1($ip . '|' . strtolower($email));
        $fails    = (int) ($cache->get($throttle) ?? 0);

        if ($fails >= 5) {
            return redirect()->back()
                ->with('error', 'Terlalu banyak percobaan login. Silakan coba lagi dalam 15 menit.')
                ->withInput();
        }

        $user = (new UserModel())->where('email', $email)->first();

        // ✅ Gunakan password_verify() — aman terhadap timing attack
        if (!$user || !password_verify($pass, $user['password'])) {
            // Catat kegagalan & beri delay untuk mencegah brute force timing
            $cache->save($throttle, $fails + 1, 900); // simpan 15 menit
            sleep(1);
            return redirect()->back()
                ->with('error', 'Email atau password salah.')
                ->withInput();
        }

        // Pastikan role valid
        $allowedRoles = ['admin', 'mahasiswa', 'wadir'];
        if (!in_array($user['role'] ?? '', $allowedRoles, true)) {
            return redirect()->back()
                ->with('error', 'Akun tidak memiliki akses yang valid.')
                ->withInput();
        }

        // Login sukses: reset penghitung kegagalan
        $cache->delete($throttle);

        $orgData = null;
        if (!empty($user['organization_id'])) {
            $orgData = (new \App\Models\OrganizationModel())->find($user['organization_id']);
        }

        // Set session user
        session()->set('user', [
            'id'              => $user['id'],
            'name'            => $user['name'],
            'email'           => $user['email'],
            'role'            => $user['role'],
            'organization_id' => !empty($user['organization_id']) ? (int) $user['organization_id'] : null,
            'org_name'        => $orgData['name'] ?? null,
            'org_slug'        => $orgData['slug'] ?? null,
            'org_type'        => $orgData['type'] ?? null,
            'org_logo'        => $orgData['logo'] ?? null,
        ]);

        // Regenerate session ID untuk keamanan
        session()->regenerate();

        return redirect()->to('/admin');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Anda telah logout.');
    }
}
