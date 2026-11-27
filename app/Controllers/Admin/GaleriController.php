<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\GalleryModel;

class GaleriController extends BaseController
{
    public function index()
    {
        $items = (new GalleryModel())->orderBy('id','DESC')->findAll(200);
        return view('admin/galeri/index', compact('items'));
    }

    public function create() { return view('admin/galeri/create'); }

    public function store()
    {
        $model = new GalleryModel();
        $title = trim($this->request->getPost('title') ?? '');
        if ($title === '') return redirect()->back()->with('error','Judul wajib diisi')->withInput();

        $slug  = $model->makeUniqueSlug($this->request->getPost('slug') ?: $title);
        $pub   = $this->request->getPost('is_published') ? 1 : 0;

        $file = $this->request->getFile('image');
        if (!$file || !$file->isValid()) return redirect()->back()->with('error','Gambar wajib diunggah')->withInput();

        $new = $file->getRandomName();
        $file->move(FCPATH.'uploads/galeri', $new);
        $path = 'uploads/galeri/'.$new;

        // resize lebar max 800px
        resize_uploaded_image(FCPATH . $path, 800, 800);

        $model->insert([
            'title'       => $title,
            'slug'        => $slug,
            'caption'     => $this->request->getPost('caption'),
            'image_path'  => $path,
            'is_published'=> $pub,
        ]);
        cache()->clean();
        return redirect()->to('/admin/galeri')->with('success','Gambar ditambahkan.');
    }

    public function edit($id)
    {
        $item = (new GalleryModel())->find($id);
        if (!$item) return redirect()->to('/admin/galeri')->with('error','Data tidak ditemukan');
        return view('admin/galeri/edit', compact('item'));
    }

    public function update($id)
    {
        $model = new GalleryModel();
        $item  = $model->find($id);
        if (!$item) return redirect()->to('/admin/galeri')->with('error','Data tidak ditemukan');

        $title = trim($this->request->getPost('title') ?? $item['title']);
        if ($title === '') return redirect()->back()->with('error','Judul wajib diisi')->withInput();

        $slug  = $model->makeUniqueSlug($this->request->getPost('slug') ?: $title, (int)$id);
        $pub   = $this->request->getPost('is_published') ? 1 : 0;

        $data = [
            'title'       => $title,
            'slug'        => $slug,
            'caption'     => $this->request->getPost('caption'),
            'is_published'=> $pub,
        ];

        $file = $this->request->getFile('image');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $new = $file->getRandomName();
            $file->move(FCPATH.'uploads/galeri', $new);
            $path = 'uploads/galeri/'.$new;
            resize_uploaded_image(FCPATH . $path, 800, 800);
            $data['image_path'] = $path;
        }

        $model->update($id, $data);
        cache()->clean();
        return redirect()->to('/admin/galeri')->with('success','Gambar diperbarui.');
    }

    public function delete($id)
    {
        $model = new GalleryModel();
        $item  = $model->find($id);
        if ($item) {
            $model->delete($id);
            // opsional hapus file fisik
            if (!empty($item['image_path']) && is_file(FCPATH.$item['image_path'])) @unlink(FCPATH.$item['image_path']);
        }
        cache()->clean();
        return redirect()->back()->with('success','Gambar dihapus.');
    }
}
