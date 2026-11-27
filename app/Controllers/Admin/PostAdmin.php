<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PostModel;
use App\Models\CategoryModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\I18n\Time;

class PostAdmin extends BaseController
{
    private const TZ = 'Asia/Jakarta';

    private function now(): string
    {
        return Time::now(self::TZ)->toDateTimeString();
    }

    /** Ambil user id dari session (sesuaikan dengan struktur session kamu) */
    private function currentUserId(): ?int
    {
        $u = session('user');
        if (is_array($u) && isset($u['id'])) return (int) $u['id'];
        if (session()->has('user_id')) return (int) session('user_id');
        return null;
    }

    /** Simpan cover image ke public/uploads/posts */
    private function handleCoverUpload(?string $oldPath = null): ?string
    {
        $file = $this->request->getFile('cover_image');
        if (!$file || !$file->isValid() || $file->hasMoved()) {
            return $oldPath; // tidak upload baru
        }

        $dir = rtrim(FCPATH, "/\\") . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'posts';
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }

        $newName = $file->getRandomName();
        $file->move($dir, $newName);

        // hapus file lama kalau ada & memang di folder uploads
        if ($oldPath) {
            $oldPath = ltrim($oldPath, '/');
            $absOld  = rtrim(FCPATH, "/\\") . DIRECTORY_SEPARATOR . $oldPath;
            if (is_file($absOld) && str_starts_with($oldPath, 'uploads/')) {
                @unlink($absOld);
            }
        }

        return 'uploads/posts/' . $newName; // relatif ke FCPATH(public)
    }

    /** Bersihkan hanya cache yang berhubungan dengan posts & home shell */
    private function flushCaches(): void
    {
        $cache = cache();

        // Hapus cache home shell (artikel list, featured, sidebar)
        // CI4 FileHandler: deleteMatching() mencari file dengan prefix
        // Fallback: hapus semua jika driver tidak support prefix delete
        if (method_exists($cache, 'deleteMatching')) {
            $cache->deleteMatching('homepolsri_shell_v2*');
            $cache->deleteMatching('home_featured_v2*');
            $cache->deleteMatching('home_hero_slides_v2*');
            $cache->deleteMatching('sidebar_uploads_v2*');
            $cache->deleteMatching('sidebar_categories_v2*');
            $cache->deleteMatching('sidebar_archives_v2*');
            $cache->deleteMatching('header_stats_v2*');
            $cache->deleteMatching('cat_index_v2*');
        } else {
            // Fallback aman: clean semua (tidak ada cara lain untuk file driver)
            $cache->clean();
        }
    }

    public function index()
    {
        $postModel = new PostModel();
        $catModel  = new CategoryModel();

        $q        = trim((string) ($this->request->getGet('q') ?? ''));
        $status   = trim((string) ($this->request->getGet('status') ?? '')); // all|published|draft
        $catId    = (int) ($this->request->getGet('category_id') ?? 0);

        $user        = session('user');
        $isMahasiswa = ($user['role'] ?? '') === 'mahasiswa';
        $myUserId    = $this->currentUserId();

        $builder = $postModel->select('posts.*, categories.name AS category_name, users.name AS author_name')
            ->join('categories', 'categories.id = posts.category_id', 'left')
            ->join('users', 'users.id = posts.user_id', 'left')
            ->orderBy('posts.id', 'DESC');

        // Jika akun Ormawa, batasi hanya melihat postingan milik sendiri
        if ($isMahasiswa && $myUserId) {
            $builder->where('posts.user_id', $myUserId);
        }

        if ($q !== '') {
            $builder->groupStart()
                ->like('posts.title', $q)
                ->orLike('posts.slug', $q)
                ->orLike('posts.excerpt', $q)
            ->groupEnd();
        }

        if ($catId > 0) {
            $builder->where('posts.category_id', $catId);
        }

        if ($status === 'published') {
            $builder->where('posts.is_published', 1);
        } elseif ($status === 'draft') {
            $builder->where('posts.is_published', 0);
        }

        $posts = $builder->paginate(15, 'admin_posts');

        return view('admin/posts/index', [
            'title'       => $isMahasiswa ? 'Kelola Artikel & Kegiatan Ormawa' : 'Kelola Artikel',
            'posts'       => $posts,
            'pager'       => $postModel->pager,
            'q'           => $q,
            'status'      => $status,
            'categoryId'  => $catId,
            'categories'  => $catModel->select('id,name')->orderBy('name','ASC')->findAll(),
            'isMahasiswa' => $isMahasiswa,
        ]);
    }

    public function create()
    {
        $catModel = new CategoryModel();

        return view('admin/posts/create', [
            'title'      => 'Buat Artikel',
            'categories' => $catModel->select('id,name')->orderBy('name','ASC')->findAll(),
            'errors'     => session('errors') ?? [],
            'old'        => session('_ci_old_input') ?? [],
        ]);
    }

    public function store()
    {
        helper(['text', 'form']);

        $rules = [
            'title'       => 'required|min_length[3]|max_length[200]',
            'slug'        => 'permit_empty|max_length[220]',
            'category_id' => 'required|is_not_unique[categories.id]',
            'excerpt'     => 'permit_empty|max_length[300]',
            'content'     => 'required',
            'cover_image' => 'permit_empty|max_size[cover_image,4096]|is_image[cover_image]|mime_in[cover_image,image/jpg,image/jpeg,image/png,image/webp]',
            'published_at'=> 'permit_empty|valid_date[Y-m-d H:i:s]',
            'is_featured' => 'permit_empty|in_list[0,1]',
            'headline_order' => 'permit_empty|integer',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $postModel = new PostModel();

        $title = trim((string) $this->request->getPost('title'));
        $slugIn = trim((string) $this->request->getPost('slug'));

        $baseSlug = $slugIn !== '' ? url_title($slugIn, '-', true) : url_title($title, '-', true);
        $slug     = $postModel->uniqueSlug($baseSlug);

        $isPublished = $this->request->getPost('is_published') ? 1 : 0;
        $publishedAt = trim((string) $this->request->getPost('published_at'));

        // kalau publish tapi published_at kosong -> sekarang
        if ($isPublished && $publishedAt === '') {
            $publishedAt = $this->now();
        }

        $coverPath = $this->handleCoverUpload(null);

        $data = [
            'title'         => $title,
            'slug'          => $slug,
            'excerpt'       => (string) ($this->request->getPost('excerpt') ?? ''),
            'content'       => (string) ($this->request->getPost('content') ?? ''),
            'cover_image'   => $coverPath,
            'category_id'   => (int) $this->request->getPost('category_id'),
            'user_id'       => $this->currentUserId(),
            'is_published'  => $isPublished,
            'published_at'  => $publishedAt ?: null,
            'is_featured'   => (int) ($this->request->getPost('is_featured') ?? 0),
            'headline_order'=> (int) ($this->request->getPost('headline_order') ?? 0),
        ];

        $postModel->insert($data);

        $this->flushCaches();
        return redirect()->to(route_to('admin.posts.index'))->with('success', 'Artikel berhasil dibuat.');
    }

    public function edit(int $id)
    {
        $postModel = new PostModel();
        $catModel  = new CategoryModel();

        $post = $postModel->find($id);
        if (!$post) throw PageNotFoundException::forPageNotFound('Artikel tidak ditemukan');

        // Proteksi otorisasi Ormawa
        if (session('user.role') === 'mahasiswa' && (int)($post['user_id'] ?? 0) !== $this->currentUserId()) {
            return redirect()->to(route_to('admin.posts.index'))->with('error', 'Akses ditolak. Anda hanya dapat mengedit artikel organisasi Anda sendiri.');
        }

        return view('admin/posts/edit', [
            'title'      => 'Edit Artikel',
            'post'       => $post,
            'categories' => $catModel->select('id,name')->orderBy('name','ASC')->findAll(),
            'errors'     => session('errors') ?? [],
        ]);
    }

    public function update(int $id)
    {
        helper(['text', 'form']);

        $postModel = new PostModel();
        $post      = $postModel->find($id);
        if (!$post) throw PageNotFoundException::forPageNotFound('Artikel tidak ditemukan');

        // Proteksi otorisasi Ormawa
        if (session('user.role') === 'mahasiswa' && (int)($post['user_id'] ?? 0) !== $this->currentUserId()) {
            return redirect()->to(route_to('admin.posts.index'))->with('error', 'Akses ditolak. Anda hanya dapat memperbarui artikel organisasi Anda sendiri.');
        }

        $rules = [
            'title'       => 'required|min_length[3]|max_length[200]',
            'slug'        => 'permit_empty|max_length[220]',
            'category_id' => 'required|is_not_unique[categories.id]',
            'excerpt'     => 'permit_empty|max_length[300]',
            'content'     => 'required',
            'cover_image' => 'permit_empty|max_size[cover_image,4096]|is_image[cover_image]|mime_in[cover_image,image/jpg,image/jpeg,image/png,image/webp]',
            'published_at'=> 'permit_empty|valid_date[Y-m-d H:i:s]',
            'is_featured' => 'permit_empty|in_list[0,1]',
            'headline_order' => 'permit_empty|integer',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $title  = trim((string) $this->request->getPost('title'));
        $slugIn = trim((string) $this->request->getPost('slug'));

        $baseSlug = $slugIn !== '' ? url_title($slugIn, '-', true) : url_title($title, '-', true);
        $slug     = $postModel->uniqueSlug($baseSlug, $id);

        $isPublished = $this->request->getPost('is_published') ? 1 : 0;
        $publishedAt = trim((string) $this->request->getPost('published_at'));

        if ($isPublished && $publishedAt === '') {
            // kalau publish & belum ada published_at, isi sekarang
            $publishedAt = $post['published_at'] ?: $this->now();
        }

        $coverPath = $this->handleCoverUpload($post['cover_image'] ?? null);

        $data = [
            'title'         => $title,
            'slug'          => $slug,
            'excerpt'       => (string) ($this->request->getPost('excerpt') ?? ''),
            'content'       => (string) ($this->request->getPost('content') ?? ''),
            'cover_image'   => $coverPath,
            'category_id'   => (int) $this->request->getPost('category_id'),
            'is_published'  => $isPublished,
            'published_at'  => $publishedAt ?: null,
            'is_featured'   => (int) ($this->request->getPost('is_featured') ?? 0),
            'headline_order'=> (int) ($this->request->getPost('headline_order') ?? 0),
        ];

        $postModel->update($id, $data);

        $this->flushCaches();
        return redirect()->to(route_to('admin.posts.edit', $id))->with('success', 'Artikel berhasil diupdate.');
    }

    public function delete(int $id)
    {
        $postModel = new PostModel();
        $post      = $postModel->find($id);
        if (!$post) throw PageNotFoundException::forPageNotFound('Artikel tidak ditemukan');

        // Proteksi otorisasi Ormawa
        if (session('user.role') === 'mahasiswa' && (int)($post['user_id'] ?? 0) !== $this->currentUserId()) {
            return redirect()->to(route_to('admin.posts.index'))->with('error', 'Akses ditolak. Anda hanya dapat menghapus artikel organisasi Anda sendiri.');
        }

        // Soft delete: cover TIDAK dihapus dari disk agar artikel masih bisa
        // dipulihkan (restore) tanpa kehilangan gambar.
        // (File orphan akan dibersihkan oleh tugas maintenance terpisah.)
        $postModel->delete($id);

        $this->flushCaches();
        return redirect()->to(route_to('admin.posts.index'))->with('success', 'Artikel berhasil dihapus (dapat dipulihkan).');
    }

    /** Opsional: toggle publish cepat */
    public function togglePublish(int $id)
    {
        $postModel = new PostModel();
        $post      = $postModel->find($id);
        if (!$post) throw PageNotFoundException::forPageNotFound();

        if (session('user.role') === 'mahasiswa' && (int)($post['user_id'] ?? 0) !== $this->currentUserId()) {
            return redirect()->to(route_to('admin.posts.index'))->with('error', 'Akses ditolak.');
        }

        $new = ((int)($post['is_published'] ?? 0) === 1) ? 0 : 1;

        $data = ['is_published' => $new];
        if ($new === 1 && empty($post['published_at'])) {
            $data['published_at'] = $this->now();
        }

        $postModel->update($id, $data);
        $this->flushCaches();

        return redirect()->back()->with('success', 'Status publish diperbarui.');
    }

    /** Opsional: toggle featured cepat */
    public function toggleFeatured(int $id)
    {
        $postModel = new PostModel();
        $post      = $postModel->find($id);
        if (!$post) throw PageNotFoundException::forPageNotFound();

        if (session('user.role') === 'mahasiswa' && (int)($post['user_id'] ?? 0) !== $this->currentUserId()) {
            return redirect()->to(route_to('admin.posts.index'))->with('error', 'Akses ditolak.');
        }

        $new = ((int)($post['is_featured'] ?? 0) === 1) ? 0 : 1;

        $postModel->update($id, ['is_featured' => $new]);
        $this->flushCaches();

        return redirect()->back()->with('success', 'Status featured diperbarui.');
    }
}
