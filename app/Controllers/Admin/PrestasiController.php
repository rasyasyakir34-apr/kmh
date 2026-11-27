<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PrestasiModel;

class PrestasiController extends BaseController
{
    protected PrestasiModel $m;

    public function __construct()
    {
        $this->m = new PrestasiModel();
        helper(['form','url','text']);
    }

    /**
     * Buat slug unik untuk prestasi, abaikan $ignoreId saat update.
     */
    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = url_title($title, '-', true) ?: 'prestasi';
        $slug = $base;
        $i    = 2;

        while (true) {
            $builder = $this->m->where('slug', $slug);
            if ($ignoreId) {
                $builder->where('id !=', $ignoreId);
            }
            if (!$builder->first()) break;
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }

    public function index()
    {
        $rows = $this->m->orderBy('event_date','DESC')->findAll();
        return view('admin/prestasi/index', [
            'title' => 'Kelola Prestasi',
            'rows'  => $rows,
            'activeNav' => 'prestasi'
        ]);
    }

    public function create()
    {
        return view('admin/prestasi/form', [
            'title' => 'Tambah Prestasi',
            'mode'  => 'create',
            'row'   => null
        ]);
    }

    public function store()
    {
        $rules = [
            'title' => 'required|max_length[180]',
            'category' => 'permit_empty|max_length[80]',
            'event_date' => 'permit_empty|valid_date[Y-m-d]',
            'excerpt' => 'permit_empty|max_length[500]',
            'content' => 'permit_empty',
            'cover_image' => 'permit_empty|is_image[cover_image]|max_size[cover_image,2048]'
        ];

        if(! $this->validate($rules)){
            return redirect()->back()->withInput()
                ->with('error', implode('<br>', $this->validator->getErrors()));
        }

        // ✅ slug unik saat create
        $title = (string)$this->request->getPost('title');
        $slug  = $this->uniqueSlug($title);

        // upload cover
        $imgPath = null;
        $file = $this->request->getFile('cover_image');
        if($file && $file->isValid() && !$file->hasMoved()){
            $newName = $file->getRandomName();
            $file->move(FCPATH.'uploads/prestasi', $newName);
            $imgPath = 'uploads/prestasi/'.$newName;
        }

        $this->m->insert([
            'title' => $title,
            'slug' => $slug,
            'category' => $this->request->getPost('category'),
            'event_date' => $this->request->getPost('event_date') ?: null,
            'excerpt' => $this->request->getPost('excerpt'),
            'content' => $this->request->getPost('content'),
            'cover_image' => $imgPath,
            'sort_order' => (int) ($this->request->getPost('sort_order') ?? 0),
            'is_published' => (int)($this->request->getPost('is_published') ?? 1),
        ]);

        return redirect()->to(base_url('admin/prestasi'))
            ->with('success', 'Prestasi berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $row = $this->m->find($id);
        if(!$row) return redirect()->to(base_url('admin/prestasi'))
            ->with('error','Data tidak ditemukan.');

        return view('admin/prestasi/form', [
            'title' => 'Edit Prestasi',
            'mode'  => 'edit',
            'row'   => $row
        ]);
    }

    public function update($id)
    {
        $row = $this->m->find($id);
        if(!$row) return redirect()->back()->with('error','Data tidak ditemukan.');

        $rules = [
            'title' => 'required|max_length[180]',
            'category' => 'permit_empty|max_length[80]',
            'event_date' => 'permit_empty|valid_date[Y-m-d]',
            'excerpt' => 'permit_empty|max_length[500]',
            'content' => 'permit_empty',
            'cover_image' => 'permit_empty|is_image[cover_image]|max_size[cover_image,2048]'
        ];

        if(! $this->validate($rules)){
            return redirect()->back()->withInput()
                ->with('error', implode('<br>', $this->validator->getErrors()));
        }

        // ✅ slug unik saat update — abaikan ID yang sedang diupdate
        $title = (string)$this->request->getPost('title');
        $slug  = $this->uniqueSlug($title, (int)$id);

        $data = [
            'title' => $title,
            'slug'  => $slug,
            'category' => $this->request->getPost('category'),
            'event_date' => $this->request->getPost('event_date') ?: null,
            'excerpt' => $this->request->getPost('excerpt'),
            'content' => $this->request->getPost('content'),
            'sort_order' => (int) ($this->request->getPost('sort_order') ?? 0),
            'is_published' => (int)($this->request->getPost('is_published') ?? 1),
        ];

        $file = $this->request->getFile('cover_image');
        if($file && $file->isValid() && !$file->hasMoved()){
            if(!empty($row['cover_image']) && is_file(FCPATH.$row['cover_image'])){
                @unlink(FCPATH.$row['cover_image']);
            }
            $newName = $file->getRandomName();
            $file->move(FCPATH.'uploads/prestasi', $newName);
            $data['cover_image'] = 'uploads/prestasi/'.$newName;
        }

        $this->m->update($id, $data);

        return redirect()->to(base_url('admin/prestasi'))
            ->with('success','Prestasi diperbarui.');
    }

    public function delete($id)
    {
        $row = $this->m->find($id);
        if($row){
            if(!empty($row['cover_image']) && is_file(FCPATH.$row['cover_image'])){
                @unlink(FCPATH.$row['cover_image']);
            }
            $this->m->delete($id);
        }
        return redirect()->back()->with('success','Prestasi dihapus.');
    }

    public function toggle($id)
    {
        $row = $this->m->find($id);
        if(!$row) return redirect()->back()->with('error','Data tidak ditemukan.');

        $this->m->update($id, ['is_published' => $row['is_published'] ? 0 : 1]);
        return redirect()->back()->with('success','Status diubah.');
    }
}
