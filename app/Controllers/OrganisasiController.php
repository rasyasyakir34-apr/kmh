<?php

namespace App\Controllers;

use App\Models\OrganizationModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use App\Models\OrganizationSectionModel;

class OrganisasiController extends BaseController
{
    public function index()
    {
        $m = new OrganizationModel();

        $items = $m->where('is_active', 1)
            ->orderBy('type', 'ASC')
            ->orderBy('sort_order', 'ASC')
            ->orderBy('name', 'ASC')
            ->findAll();

        return view('organisasi/index', [
            'title'     => 'Organisasi Mahasiswa (Ormawa)',
            'activeNav' => 'organisasi',
            'items'     => $items,
        ]);
    }

    public function show(string $slug)
    {
        $m   = new OrganizationModel();
        $org = $m->where('slug', $slug)->where('is_active', 1)->first();

        if (!$org) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Organisasi '{$slug}' tidak ditemukan.");
        }

        $sm       = new OrganizationSectionModel();
        $sections = $sm->where('organization_id', (int)$org['id'])
            ->where('is_active', 1)
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();

        // Cari user yang terafiliasi dengan organisasi ini
        $userModel = new \App\Models\UserModel();
        $userIds   = $userModel->where('organization_id', (int)$org['id'])->findColumn('id') ?: [];

        // Ambil artikel/kegiatan yang diupload oleh organisasi ini
        $postModel = new \App\Models\PostModel();
        $builder   = $postModel->select('posts.*, categories.name AS category_name, users.name AS author_name')
            ->join('categories', 'categories.id = posts.category_id', 'left')
            ->join('users', 'users.id = posts.user_id', 'left')
            ->where('posts.is_published', 1)
            ->where('posts.deleted_at IS NULL')
            ->orderBy('posts.published_at', 'DESC');

        if (!empty($userIds)) {
            $builder->whereIn('posts.user_id', $userIds);
            $posts = $builder->findAll(12);
        } else {
            // Fallback: cari artikel di kategori organisasi & kegiatan jika belum ada akun spesifik
            $posts = $builder->where('posts.category_id', 6)->findAll(6);
        }

        return view('organisasi/show', [
            'title'    => $org['name'],
            'org'      => $org,
            'sections' => $sections,
            'posts'    => $posts,
        ]);
    }

    // HMJ (sesuai route kamu yang sudah ada)
    public function hmjIndex()
    {
        $m = new OrganizationModel();
        $items = $m->where('is_active', 1)->where('type', 'HMJ')
            ->orderBy('sort_order', 'ASC')
            ->orderBy('name', 'ASC')
            ->findAll();

        return view('organisasi/index', [
            'title' => 'HMJ',
            'items' => $items,
        ]);
    }

    public function hmj(string $slug)
    {
        return $this->show($slug);
    }
}
