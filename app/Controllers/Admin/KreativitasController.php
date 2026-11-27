<?php
// app/Controllers/Admin/KreativitasController.php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PostModel;
use App\Models\CategoryModel;
use CodeIgniter\I18n\Time;

class KreativitasController extends BaseController
{
    protected $post;
    protected $categoryId;

    public function __construct()
    {
        $this->post = new PostModel();
        // cari id kategori 'kreativitas'
        $cat = (new CategoryModel())->where('slug', 'kreativitas')->first();
        $this->categoryId = $cat['id'] ?? null;
    }

    private function ensureCategory()
    {
        if (!$this->categoryId) {
            return redirect()->to('/admin')->with('error','Kategori "kreativitas" belum dibuat.');
        }
    }

    /** Bersihkan cache hero carousel & home agar perubahan langsung terlihat */
    private function flushCaches(): void
    {
        $cache = cache();
        if (method_exists($cache, 'deleteMatching')) {
            $cache->deleteMatching('homepolsri_shell_v2*');
            $cache->deleteMatching('home_hero_slides_v2*');
            $cache->deleteMatching('home_featured_v2*');
            $cache->deleteMatching('sidebar_uploads_v2*');
            $cache->deleteMatching('sidebar_categories_v2*');
            $cache->deleteMatching('sidebar_archives_v2*');
            $cache->deleteMatching('header_stats_v2*');
        } else {
            $cache->clean();
        }
    }

    public function index()
    {
        if ($r = $this->ensureCategory()) return $r;

        $items = $this->post->select('posts.*, categories.name as category_name')
            ->join('categories','categories.id=posts.category_id','left')
            ->where('category_id', $this->categoryId)
            ->orderBy('published_at','DESC')->findAll(30);

        return view('admin/kreativitas/index', ['items'=>$items]);
    }

    public function create()
    {
        if ($r = $this->ensureCategory()) return $r;
        return view('admin/kreativitas/create');
    }

    public function store()
    {
        if ($r = $this->ensureCategory()) return $r;

        // ✅ Validasi input
        $rules = [
            'title'        => 'required|max_length[200]',
            'slug'         => 'permit_empty|max_length[220]',
            'excerpt'      => 'permit_empty|max_length[300]',
            'content'      => 'required',
            'cover_image'  => 'permit_empty|is_image[cover_image]|max_size[cover_image,4096]|mime_in[cover_image,image/jpeg,image/png,image/webp]',
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $data = $this->request->getPost([
            'title','slug','excerpt','content','is_published','is_featured','headline_order','published_at'
        ]);

        if (empty($data['slug'])) {
            $data['slug'] = strtolower(preg_replace('/[^a-z0-9]+/i','-', trim($data['title'])));
        }
        $data['slug'] = $this->post->uniqueSlug($data['slug']);

        $data['user_id']     = session('user')['id'] ?? null;
        $data['category_id'] = $this->categoryId;

        // publish / schedule
        $data['is_published'] = !empty($data['is_published']) ? 1 : 0;
        if ($data['is_published'] && empty($data['published_at'])) {
            $data['published_at'] = Time::now()->toDateTimeString();
        }

        // ✅ Upload ke subfolder /uploads/kreativitas/ (bukan root /uploads/)
        $file = $this->request->getFile('cover_image');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $uploadDir = FCPATH . 'uploads/kreativitas';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }
            $newName = $file->getRandomName();
            $file->move($uploadDir, $newName);
            $src = $uploadDir . '/' . $newName;
            resize_uploaded_image($src, 800, 800);
            $data['cover_image'] = 'uploads/kreativitas/' . $newName;
        }

        $this->post->insert($data);
        $this->flushCaches();
        return redirect()->to('/admin/kreativitas')->with('success','Kreativitas ditambahkan.');
    }

    public function edit($id)
    {
        if ($r = $this->ensureCategory()) return $r;
        $item = $this->post->where('id',$id)->where('category_id',$this->categoryId)->first();
        if (!$item) return redirect()->to('/admin/kreativitas')->with('error','Data tidak ditemukan.');
        return view('admin/kreativitas/edit', ['item'=>$item]);
    }

    public function update($id)
    {
        if ($r = $this->ensureCategory()) return $r;

        // ✅ Validasi input
        $rules = [
            'title'        => 'required|max_length[200]',
            'slug'         => 'permit_empty|max_length[220]',
            'excerpt'      => 'permit_empty|max_length[300]',
            'content'      => 'required',
            'cover_image'  => 'permit_empty|is_image[cover_image]|max_size[cover_image,4096]|mime_in[cover_image,image/jpeg,image/png,image/webp]',
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $data = $this->request->getPost([
            'title','slug','excerpt','content','is_published','is_featured','headline_order','published_at'
        ]);
        if (empty($data['slug'])) {
            $data['slug'] = strtolower(preg_replace('/[^a-z0-9]+/i','-', trim($data['title'])));
        }
        $data['slug'] = $this->post->uniqueSlug($data['slug'], $id);
        $data['is_published'] = !empty($data['is_published']) ? 1 : 0;

        // ✅ Upload ke subfolder /uploads/kreativitas/
        $file = $this->request->getFile('cover_image');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $uploadDir = FCPATH . 'uploads/kreativitas';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }
            $newName = $file->getRandomName();
            $file->move($uploadDir, $newName);
            $src = $uploadDir . '/' . $newName;
            resize_uploaded_image($src, 800, 800);
            $data['cover_image'] = 'uploads/kreativitas/' . $newName;
        }

        $this->post->where('id',$id)->where('category_id',$this->categoryId)->set($data)->update();
        $this->flushCaches();
        return redirect()->to('/admin/kreativitas')->with('success','Kreativitas diperbarui.');
    }

    public function delete($id)
    {
        if ($r = $this->ensureCategory()) return $r;
        $this->post->where('id',$id)->where('category_id',$this->categoryId)->delete();
        $this->flushCaches();
        return redirect()->to('/admin/kreativitas')->with('success','Kreativitas dihapus.');
    }
}
