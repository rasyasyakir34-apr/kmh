<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrganizationModel;

class OrganisasiController extends BaseController
{
    public function index()
    {
        $user = session('user');
        if (($user['role'] ?? '') === 'mahasiswa') {
            $orgId = (int) ($user['organization_id'] ?? 0);
            if ($orgId > 0) {
                return redirect()->to(base_url("admin/organisasi/{$orgId}/edit"));
            }
            return redirect()->to(base_url('admin'))->with('error', 'Akun Anda belum ditautkan ke organisasi manapun.');
        }

        $m = new OrganizationModel();
        $q = trim((string) $this->request->getGet('q'));

        $rows = $m->when($q !== '', function ($qq) use ($q) {
                $qq->groupStart()
                   ->like('name', $q)
                   ->orLike('type', $q)
                   ->orLike('slug', $q)
                   ->groupEnd();
            })
            ->orderBy('type', 'ASC')
            ->orderBy('sort_order', 'ASC')
            ->orderBy('name', 'ASC')
            ->findAll();

        return view('admin/organisasi/index', [
            'title' => 'Organisasi (Admin)',
            'q'     => $q,
            'rows'  => $rows,
        ]);
    }

    public function create()
    {
        $user = session('user');
        if (($user['role'] ?? '') === 'mahasiswa') {
            return redirect()->to(base_url('admin'))->with('error', 'Akses ditolak. Pembuatan organisasi hanya dapat dilakukan oleh Administrator.');
        }

        return view('admin/organisasi/form', [
            'title' => 'Tambah Organisasi',
            'row'   => null,
        ]);
    }

    /**
     * Simpan file logo yang diunggah.
     *
     * @return string|false  Path relatif ('uploads/...') bila ada file baru,
     *                       string kosong bila tidak ada file, false bila validasi gagal.
     */
    private function saveLogo(?string $oldPath = null)
    {
        $file = $this->request->getFile('logo');

        if (! $file || $file->getError() === UPLOAD_ERR_NO_FILE || ! $file->isValid()) {
            return '';
        }

        $rules = [
            'logo' => 'is_image[logo]|max_size[logo,2048]|mime_in[logo,image/jpeg,image/png,image/webp]',
        ];
        if (! $this->validate($rules)) {
            return false;
        }

        $dir = rtrim(FCPATH, '/\\') . '/uploads/organisasi';
        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $newName = $file->getRandomName();
        $file->move($dir, $newName);

        // Hapus logo lama jika berada di folder uploads.
        if ($oldPath) {
            $rel = ltrim($oldPath, '/');
            if (str_starts_with($rel, 'uploads/')) {
                $abs = rtrim(FCPATH, '/\\') . '/' . $rel;
                if (is_file($abs)) @unlink($abs);
            }
        }

        return 'uploads/organisasi/' . $newName;
    }

    public function store()
    {
        $user = session('user');
        if (($user['role'] ?? '') === 'mahasiswa') {
            return redirect()->to(base_url('admin'))->with('error', 'Akses ditolak.');
        }

        helper(['text']);

        $m = new OrganizationModel();

        $data = $this->request->getPost([
            'type','name','slug','description','vision','mission',
            'instagram','website','sort_order','is_active'
        ]);

        $data['slug'] = trim((string)($data['slug'] ?? ''));
        if ($data['slug'] === '') {
            $data['slug'] = url_title((string)$data['name'], '-', true);
        }

        $rules = [
            'type' => 'required|max_length[30]',
            'name' => 'required|max_length[120]',
            'slug' => 'required|max_length[140]|is_unique[organizations.slug]',
        ];

        if (!$this->validateData($data, $rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data['sort_order'] = (int)($data['sort_order'] ?? 0);
        $data['is_active']  = (int)($data['is_active'] ?? 1);

        $logo = $this->saveLogo();
        if ($logo === false) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        if ($logo !== '') {
            $data['logo'] = $logo;
        }

        $m->insert($data);

        return redirect()->to('/admin/organisasi')->with('success', 'Organisasi berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $user = session('user');
        if (($user['role'] ?? '') === 'mahasiswa') {
            $myOrgId = (int) ($user['organization_id'] ?? 0);
            if ($id !== $myOrgId) {
                return redirect()->to(base_url('admin'))->with('error', 'Akses ditolak. Anda hanya dapat mengelola profil organisasi Anda sendiri.');
            }
        }

        $m = new OrganizationModel();
        $row = $m->find($id);

        if (!$row) return redirect()->to('/admin/organisasi');

        return view('admin/organisasi/form', [
            'title' => 'Edit Organisasi',
            'row'   => $row,
        ]);
    }

    public function update(int $id)
    {
        $user = session('user');
        if (($user['role'] ?? '') === 'mahasiswa') {
            $myOrgId = (int) ($user['organization_id'] ?? 0);
            if ($id !== $myOrgId) {
                return redirect()->to(base_url('admin'))->with('error', 'Akses ditolak. Anda hanya dapat mengupdate organisasi Anda sendiri.');
            }
        }

        helper(['text']);

        $m = new OrganizationModel();
        $old = $m->find($id);
        if (!$old) return redirect()->to('/admin/organisasi');

        $data = $this->request->getPost([
            'type','name','slug','description','vision','mission',
            'instagram','website','sort_order','is_active'
        ]);

        $data['slug'] = trim((string)($data['slug'] ?? ''));
        if ($data['slug'] === '') {
            $data['slug'] = url_title((string)$data['name'], '-', true);
        }

        $rules = [
            'type' => 'required|max_length[30]',
            'name' => 'required|max_length[120]',
            'slug' => 'required|max_length[140]|is_unique[organizations.slug,id,' . $id . ']',
        ];

        if (!$this->validateData($data, $rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data['sort_order'] = (int)($data['sort_order'] ?? 0);
        $data['is_active']  = (int)($data['is_active'] ?? 1);

        $logo = $this->saveLogo($old['logo'] ?? null);
        if ($logo === false) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        if ($logo !== '') {
            $data['logo'] = $logo;
        }

        $m->update($id, $data);

        $redir = ($user['role'] ?? '') === 'mahasiswa' ? base_url("admin/organisasi/{$id}/edit") : base_url('admin/organisasi');
        return redirect()->to($redir)->with('success', 'Profil organisasi berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $user = session('user');
        if (($user['role'] ?? '') === 'mahasiswa') {
            return redirect()->to(base_url('admin'))->with('error', 'Akses ditolak.');
        }

        $m = new OrganizationModel();
        $m->delete($id);
        return redirect()->to('/admin/organisasi')->with('success', 'Organisasi berhasil dihapus.');
    }

    public function toggle(int $id)
    {
        $user = session('user');
        if (($user['role'] ?? '') === 'mahasiswa') {
            return redirect()->to(base_url('admin'))->with('error', 'Akses ditolak.');
        }

        $m = new OrganizationModel();
        $row = $m->find($id);
        if ($row) {
            $m->update($id, ['is_active' => (int)!((int)$row['is_active'])]);
        }
        return redirect()->to('/admin/organisasi');
    }
}
