<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrganizationModel;
use App\Models\OrganizationSectionModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/**
 * OrganisasiSectionController
 * Kelola section (sub-konten) dari setiap organisasi.
 *
 * URL Pattern:
 *   GET  /admin/organisasi/{orgId}/sections
 *   GET  /admin/organisasi/{orgId}/sections/create
 *   POST /admin/organisasi/{orgId}/sections/store
 *   GET  /admin/organisasi/{orgId}/sections/{id}/edit
 *   POST /admin/organisasi/{orgId}/sections/{id}/update
 *   POST /admin/organisasi/{orgId}/sections/{id}/delete
 *   POST /admin/organisasi/{orgId}/sections/{id}/toggle
 */
class OrganisasiSectionController extends BaseController
{
    protected OrganizationSectionModel $sm;
    protected OrganizationModel $om;

    public function __construct()
    {
        $this->sm = new OrganizationSectionModel();
        $this->om = new OrganizationModel();
        helper(['form', 'url', 'text']);
    }

    /** Pastikan organisasi induk ada */
    private function findOrg(int $orgId): array
    {
        $user = session('user');
        if (($user['role'] ?? '') === 'mahasiswa') {
            $myOrgId = (int) ($user['organization_id'] ?? 0);
            if ($orgId !== $myOrgId) {
                throw new \CodeIgniter\Exceptions\SecurityException('Akses ditolak. Anda hanya diizinkan mengelola divisi organisasi Anda sendiri.');
            }
        }

        $org = $this->om->find($orgId);
        if (!$org) {
            throw PageNotFoundException::forPageNotFound('Organisasi tidak ditemukan.');
        }
        return $org;
    }

    /** Buat slug unik untuk section */
    private function makeSlug(string $base, ?int $ignoreId = null): string
    {
        $slug = url_title($base, '-', true) ?: 'section';
        $try  = $slug;
        $i    = 2;
        while ($this->sm->where('slug', $try)->where('id !=', $ignoreId ?? 0)->first()) {
            $try = $slug . '-' . $i++;
        }
        return $try;
    }

    // ─────────────────────────────────────────────
    // INDEX — GET /admin/organisasi/{orgId}/sections
    // ─────────────────────────────────────────────
    public function index(int $orgId)
    {
        $org  = $this->findOrg($orgId);
        $rows = $this->sm
            ->where('organization_id', $orgId)
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();

        return view('admin/organisasi_section/index', [
            'title'     => 'Section: ' . esc($org['name']),
            'org'       => $org,
            'rows'      => $rows,
            'activeNav' => 'organisasi',
        ]);
    }

    // ─────────────────────────────────────────────────
    // CREATE — GET /admin/organisasi/{orgId}/sections/create
    // ─────────────────────────────────────────────────
    public function create(int $orgId)
    {
        $org = $this->findOrg($orgId);

        return view('admin/organisasi_section/form', [
            'title'  => 'Tambah Section — ' . esc($org['name']),
            'org'    => $org,
            'row'    => null,
            'mode'   => 'create',
        ]);
    }

    // ─────────────────────────────────────────────────────
    // STORE — POST /admin/organisasi/{orgId}/sections/store
    // ─────────────────────────────────────────────────────
    public function store(int $orgId)
    {
        $org = $this->findOrg($orgId);

        $rules = [
            'title'      => 'required|max_length[160]',
            'content'    => 'permit_empty',
            'sort_order' => 'permit_empty|integer',
            'is_active'  => 'permit_empty|in_list[0,1]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $title = trim((string) $this->request->getPost('title'));
        $slug  = $this->makeSlug($title);

        $this->sm->insert([
            'organization_id' => $orgId,
            'title'           => $title,
            'slug'            => $slug,
            'content'         => $this->request->getPost('content') ?? '',
            'sort_order'      => (int) ($this->request->getPost('sort_order') ?? 0),
            'is_active'       => (int) ($this->request->getPost('is_active') ?? 1),
        ]);

        return redirect()->to("/admin/organisasi/{$orgId}/sections")
            ->with('success', 'Section berhasil ditambahkan.');
    }

    // ─────────────────────────────────────────────────────────────
    // EDIT — GET /admin/organisasi/{orgId}/sections/{id}/edit
    // ─────────────────────────────────────────────────────────────
    public function edit(int $orgId, int $id)
    {
        $org = $this->findOrg($orgId);
        $row = $this->sm->where('id', $id)->where('organization_id', $orgId)->first();

        if (!$row) {
            return redirect()->to("/admin/organisasi/{$orgId}/sections")
                ->with('error', 'Section tidak ditemukan.');
        }

        return view('admin/organisasi_section/form', [
            'title'  => 'Edit Section — ' . esc($org['name']),
            'org'    => $org,
            'row'    => $row,
            'mode'   => 'edit',
        ]);
    }

    // ──────────────────────────────────────────────────────────────────
    // UPDATE — POST /admin/organisasi/{orgId}/sections/{id}/update
    // ──────────────────────────────────────────────────────────────────
    public function update(int $orgId, int $id)
    {
        $org = $this->findOrg($orgId);
        $row = $this->sm->where('id', $id)->where('organization_id', $orgId)->first();

        if (!$row) {
            return redirect()->to("/admin/organisasi/{$orgId}/sections")
                ->with('error', 'Section tidak ditemukan.');
        }

        $rules = [
            'title'      => 'required|max_length[160]',
            'content'    => 'permit_empty',
            'sort_order' => 'permit_empty|integer',
            'is_active'  => 'permit_empty|in_list[0,1]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $title = trim((string) $this->request->getPost('title'));
        $slug  = $this->makeSlug($title, $id);

        $this->sm->update($id, [
            'title'      => $title,
            'slug'       => $slug,
            'content'    => $this->request->getPost('content') ?? '',
            'sort_order' => (int) ($this->request->getPost('sort_order') ?? 0),
            'is_active'  => (int) ($this->request->getPost('is_active') ?? 1),
        ]);

        return redirect()->to("/admin/organisasi/{$orgId}/sections")
            ->with('success', 'Section berhasil diperbarui.');
    }

    // ──────────────────────────────────────────────────────────────────
    // DELETE — POST /admin/organisasi/{orgId}/sections/{id}/delete
    // ──────────────────────────────────────────────────────────────────
    public function delete(int $orgId, int $id)
    {
        $this->findOrg($orgId);
        $row = $this->sm->where('id', $id)->where('organization_id', $orgId)->first();

        if ($row) {
            $this->sm->delete($id);
        }

        return redirect()->to("/admin/organisasi/{$orgId}/sections")
            ->with('success', 'Section berhasil dihapus.');
    }

    // ──────────────────────────────────────────────────────────────────
    // TOGGLE — POST /admin/organisasi/{orgId}/sections/{id}/toggle
    // ──────────────────────────────────────────────────────────────────
    public function toggle(int $orgId, int $id)
    {
        $this->findOrg($orgId);
        $row = $this->sm->where('id', $id)->where('organization_id', $orgId)->first();

        if ($row) {
            $this->sm->update($id, ['is_active' => $row['is_active'] ? 0 : 1]);
        }

        return redirect()->to("/admin/organisasi/{$orgId}/sections")
            ->with('success', 'Status section diubah.');
    }
}
