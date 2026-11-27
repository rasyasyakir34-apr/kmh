<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use CodeIgniter\Database\Exceptions\DatabaseException;

class CategoryAdmin extends BaseController
{
    public function index()
    {
        $items = (new CategoryModel())
            ->select('categories.*, COUNT(posts.id) AS total_posts')
            ->join('posts', 'posts.category_id = categories.id', 'left')
            ->groupBy('categories.id')
            ->orderBy('categories.name', 'ASC')
            ->findAll();

        return view('admin/categories/index', compact('items'));
    }

    public function create()
    {
        return view('admin/categories/create');
    }

    public function store()
    {
        $model = new CategoryModel();

        $name  = trim($this->request->getPost('name') ?? '');
        $slugI = trim($this->request->getPost('slug') ?? '');

        if ($name === '') {
            return redirect()->back()->with('error', 'Nama kategori wajib diisi.')->withInput();
        }

        // auto-slug + pastikan unik
        $slugBase = $slugI !== '' ? $slugI : $name;
        $slug     = method_exists($model, 'makeUniqueSlug')
            ? $model->makeUniqueSlug($slugBase)
            : $this->fallbackSlug($model, $slugBase);

        try {
            $model->insert(['name' => $name, 'slug' => $slug]);
        } catch (DatabaseException $e) {
            return redirect()->back()->with('error', 'Slug kategori sudah digunakan.')->withInput();
        }

        return redirect()->to('/admin/categories')->with('success', 'Kategori ditambahkan');
    }

    public function edit($id)
    {
        $model = new CategoryModel();
        $cat   = $model->find($id);
        if (!$cat) {
            return redirect()->to('/admin/categories')->with('error', 'Kategori tidak ditemukan');
        }
        return view('admin/categories/edit', compact('cat'));
    }

    public function update($id)
    {
        $model = new CategoryModel();
        $cat   = $model->find($id);
        if (!$cat) {
            return redirect()->to('/admin/categories')->with('error', 'Kategori tidak ditemukan');
        }

        $name  = trim($this->request->getPost('name') ?? $cat['name']);
        $slugI = trim($this->request->getPost('slug') ?? $cat['slug']);

        if ($name === '') {
            return redirect()->back()->with('error', 'Nama kategori wajib diisi.')->withInput();
        }

        // pastikan slug unik, mengabaikan ID ini
        $slugBase = $slugI !== '' ? $slugI : $name;
        $slug     = method_exists($model, 'makeUniqueSlug')
            ? $model->makeUniqueSlug($slugBase, (int) $id)
            : $this->fallbackSlug($model, $slugBase, (int) $id);

        try {
            $model->update($id, ['name' => $name, 'slug' => $slug]);
        } catch (DatabaseException $e) {
            return redirect()->back()->with('error', 'Slug kategori sudah digunakan.')->withInput();
        }

        return redirect()->to('/admin/categories')->with('success', 'Kategori diperbarui');
    }

    public function delete($id)
    {
        (new CategoryModel())->delete($id);
        return redirect()->back()->with('success', 'Kategori dihapus');
    }

    /**
     * Fallback kecil kalau makeUniqueSlug() belum ada di model.
     */
    private function fallbackSlug(CategoryModel $model, string $baseSlug, ?int $ignoreId = null): string
    {
        $slug = $this->slugify($baseSlug);
        $try  = $slug;
        $i    = 2;

        while ($this->slugExists($model, $try, $ignoreId)) {
            $try = $slug . '-' . $i;
            $i++;
        }
        return $try;
    }

    private function slugExists(CategoryModel $model, string $slug, ?int $ignoreId = null): bool
    {
        $builder = $model->where('slug', $slug);
        if ($ignoreId) {
            $builder->where('id !=', $ignoreId);
        }
        return (bool) $builder->first();
    }

    private function slugify(string $text): string
    {
        $text = trim($text);
        $text = preg_replace('/[^a-z0-9]+/i', '-', $text);
        $text = trim($text, '-');
        return strtolower($text ?: 'kategori');
    }
}
