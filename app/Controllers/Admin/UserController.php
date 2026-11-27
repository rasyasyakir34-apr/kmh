<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class UserController extends BaseController
{
    protected UserModel $user;

    private const ROLES = ['admin', 'wadir', 'mahasiswa'];

    public function __construct()
    {
        $this->user = new UserModel();
        helper(['form', 'url']);
    }

    public function index()
    {
        $rows = $this->user->select('users.*, organizations.name AS organization_name, organizations.type AS organization_type')
            ->join('organizations', 'organizations.id = users.organization_id', 'left')
            ->orderBy('users.id', 'ASC')
            ->findAll();

        return view('admin/users/index', [
            'title'     => 'Manajemen User',
            'pageTitle' => 'Manajemen User',
            'activeNav' => 'users',
            'rows'      => $rows,
        ]);
    }

    public function create()
    {
        $orgModel = new \App\Models\OrganizationModel();
        return view('admin/users/create', [
            'title'         => 'Tambah User',
            'activeNav'     => 'users',
            'roles'         => self::ROLES,
            'organizations' => $orgModel->orderBy('type', 'ASC')->orderBy('name', 'ASC')->findAll(),
        ]);
    }

    public function store()
    {
        $rules = [
            'name'     => 'required|min_length[3]|max_length[120]',
            'email'    => 'required|valid_email|max_length[190]|is_unique[users.email]',
            'password' => 'required|min_length[6]',
            'role'     => 'required|in_list[admin,wadir,mahasiswa]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $role  = (string) $this->request->getPost('role');
        $orgId = $this->request->getPost('organization_id');

        $this->user->insert([
            'name'            => $this->request->getPost('name'),
            'email'           => strtolower(trim((string) $this->request->getPost('email'))),
            'password'        => $this->request->getPost('password'),
            'role'            => $role,
            'organization_id' => ($role === 'mahasiswa' && !empty($orgId)) ? (int) $orgId : null,
        ]);

        return redirect()->to('/admin/users')->with('success', 'User berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $row = $this->user->find($id);
        if (! $row) {
            return redirect()->to('/admin/users')->with('error', 'User tidak ditemukan.');
        }

        $orgModel = new \App\Models\OrganizationModel();
        return view('admin/users/edit', [
            'title'         => 'Edit User',
            'activeNav'     => 'users',
            'roles'         => self::ROLES,
            'row'           => $row,
            'organizations' => $orgModel->orderBy('type', 'ASC')->orderBy('name', 'ASC')->findAll(),
        ]);
    }

    public function update($id)
    {
        $row = $this->user->find($id);
        if (! $row) {
            return redirect()->to('/admin/users')->with('error', 'User tidak ditemukan.');
        }

        $rules = [
            'name'     => 'required|min_length[3]|max_length[120]',
            'email'    => 'required|valid_email|max_length[190]|is_unique[users.email,id,' . (int) $id . ']',
            'password' => 'permit_empty|min_length[6]',
            'role'     => 'required|in_list[admin,wadir,mahasiswa]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $role = (string) $this->request->getPost('role');

        // Jangan paksa ganti role akun sendiri (mencegah terkunci / naik privilese tak sengaja).
        $me = session()->get('user');
        if ($me && (int) ($me['id'] ?? 0) === (int) $id) {
            $role = $row['role'];
        }

        $orgId = $this->request->getPost('organization_id');

        $data = [
            'name'            => $this->request->getPost('name'),
            'email'           => strtolower(trim((string) $this->request->getPost('email'))),
            'role'            => $role,
            'organization_id' => ($role === 'mahasiswa' && !empty($orgId)) ? (int) $orgId : null,
        ];

        $pass = (string) $this->request->getPost('password');
        if ($pass !== '') {
            $data['password'] = $pass;
        }

        $this->user->update($id, $data);

        return redirect()->to('/admin/users')->with('success', 'User berhasil diperbarui.');
    }

    public function delete($id)
    {
        $me = session()->get('user');
        if ($me && (int) ($me['id'] ?? 0) === (int) $id) {
            return redirect()->to('/admin/users')->with('error', 'Anda tidak dapat menghapus akun yang sedang login.');
        }

        $row = $this->user->find($id);
        if (! $row) {
            return redirect()->to('/admin/users')->with('error', 'User tidak ditemukan.');
        }

        // Cegah menghapus admin terakhir.
        if (($row['role'] ?? '') === 'admin' && $this->user->where('role', 'admin')->countAllResults() <= 1) {
            return redirect()->to('/admin/users')->with('error', 'Minimal harus tersisa satu akun admin.');
        }

        $this->user->delete($id);

        return redirect()->to('/admin/users')->with('success', 'User berhasil dihapus.');
    }
}
