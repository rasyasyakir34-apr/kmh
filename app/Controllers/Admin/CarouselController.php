<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CarouselImageModel;

class CarouselController extends BaseController
{
    protected CarouselImageModel $m;

    public function __construct()
    {
        $this->m = new CarouselImageModel();
        helper(['form','url']);
    }

    public function index()
    {
        $rows = $this->m->orderBy('sort_order','ASC')->findAll();
        return view('admin/carousel/index', [
            'title' => 'Kelola Carousel',
            'rows'  => $rows,
'activeNav' => 'carousel'
        ]);
    }

    public function create()
    {
        return view('admin/carousel/form', [
            'title' => 'Tambah Carousel',
            'mode'  => 'create',
            'row'   => null,
        ]);
    }

    public function store()
    {
        $file = $this->request->getFile('image');

        $rules = [
            'title' => 'permit_empty|max_length[150]',
            'link'  => 'permit_empty|max_length[255]',
            'sort_order' => 'permit_empty|is_natural',
            'image' => 'uploaded[image]|is_image[image]|max_size[image,2048]'
        ];

        if(! $this->validate($rules)){
            return redirect()->back()->withInput()->with('error', implode('<br>', $this->validator->getErrors()));
        }

        helper('asset');
        $savedPath = save_uploaded_media($file, 'carousel');

        $this->m->insert([
            'title'      => $this->request->getPost('title'),
            'link'       => $this->request->getPost('link'),
            'sort_order' => (int)($this->request->getPost('sort_order') ?? 0),
            'is_active'  => (int)($this->request->getPost('is_active') ?? 1),
            'image'      => $savedPath ?? '',
        ]);

        return redirect()->to(base_url('admin/carousel'))->with('success','Carousel ditambahkan.');
    }

    public function edit($id)
    {
        $row = $this->m->find($id);
        if(!$row) return redirect()->to(base_url('admin/carousel'))->with('error','Data tidak ditemukan.');

        return view('admin/carousel/form', [
            'title' => 'Edit Carousel',
            'mode'  => 'edit',
            'row'   => $row,
        ]);
    }

    public function update($id)
    {
        $row = $this->m->find($id);
        if(!$row) return redirect()->to(base_url('admin/carousel'))->with('error','Data tidak ditemukan.');

        $rules = [
            'title' => 'permit_empty|max_length[150]',
            'link'  => 'permit_empty|max_length[255]',
            'sort_order' => 'permit_empty|is_natural',
            'image' => 'permit_empty|is_image[image]|max_size[image,2048]'
        ];

        if(! $this->validate($rules)){
            return redirect()->back()->withInput()->with('error', implode('<br>', $this->validator->getErrors()));
        }

        $data = [
            'title'      => $this->request->getPost('title'),
            'link'       => $this->request->getPost('link'),
            'sort_order' => (int)($this->request->getPost('sort_order') ?? 0),
            'is_active'  => (int)($this->request->getPost('is_active') ?? 1),
        ];

        $file = $this->request->getFile('image');
        if($file && $file->isValid() && !$file->hasMoved()){
            helper('asset');
            $savedPath = save_uploaded_media($file, 'carousel', $row['image'] ?? null);
            if ($savedPath) {
                $data['image'] = $savedPath;
            }
        }

        $this->m->update($id, $data);

        return redirect()->to(base_url('admin/carousel'))->with('success','Carousel diperbarui.');
    }

    public function toggle($id)
    {
        $row = $this->m->find($id);
        if(!$row) return redirect()->back()->with('error','Data tidak ditemukan.');

        $this->m->update($id, ['is_active' => $row['is_active'] ? 0 : 1]);
        return redirect()->back()->with('success','Status diubah.');
    }

    public function delete($id)
    {
        $row = $this->m->find($id);
        if($row){
            if(!empty($row['image'])) {
                helper('asset');
                delete_uploaded_media($row['image']);
            }
            $this->m->delete($id);
        }
        return redirect()->back()->with('success','Carousel dihapus.');
    }
}
