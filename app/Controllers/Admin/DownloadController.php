<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\DownloadModel;

class DownloadController extends BaseController
{
    protected DownloadModel $download;

    /**
     * Ekstensi dokumen yang diizinkan untuk diunggah.
     *
     * Catatan: rule bawaan `ext_in` TIDAK dipakai karena ia menebak ekstensi
     * dari MIME hasil deteksi konten (finfo), bukan dari nama berkas. Untuk
     * dokumen Office hasil deteksinya tidak dapat diandalkan (mis. .xls lama
     * terdeteksi `csv`, atau berkas gagal dideteksi menjadi `bin`). Kita
     * memvalidasi ekstensi dari nama berkas yang diunggah secara eksplisit.
     */
    private const ALLOWED_EXT = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'zip'];

    /** Batas ukuran berkas (KB). */
    private const MAX_SIZE_KB = 10240; // 10 MB

    public function __construct()
    {
        $this->download = new DownloadModel();
        helper(['text','filesystem']);
    }

    /** Ekstensi (lowercase) dari nama berkas yang diunggah klien. */
    private function clientExt($file): string
    {
        return strtolower($file->getClientExtension());
    }

    /** Apakah ekstensi berkas termasuk yang diizinkan? */
    private function extAllowed(string $ext): bool
    {
        return in_array($ext, self::ALLOWED_EXT, true);
    }

    /** Pesan error untuk ekstensi yang tidak diizinkan. */
    private function extError(): array
    {
        return ['file' => 'Format berkas tidak diizinkan. Gunakan: '
            . strtoupper(implode(', ', self::ALLOWED_EXT)) . '.'];
    }

    /** Nama berkas baru dengan ekstensi yang sudah tervalidasi. */
    private function newDocName(string $ext): string
    {
        return time() . '_' . bin2hex(random_bytes(10)) . '.' . $ext;
    }

    public function index()
    {
        return view('admin/downloads/index', [
            'title'     => 'Kelola Download',
            'pageTitle' => 'Download / Dokumen',
            'activeNav' => 'downloads',
            'rows'      => $this->download->orderBy('id','DESC')->findAll(),
        ]);
    }

    public function create()
    {
        return view('admin/downloads/create', [
            'title'     => 'Upload Dokumen',
            'pageTitle' => 'Upload Dokumen',
            'activeNav' => 'downloads',
        ]);
    }

    public function store()
    {
        $rules = [
            'title' => 'required|min_length[3]',
            'file'  => 'uploaded[file]|max_size[file,' . self::MAX_SIZE_KB . ']',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('file');
        $ext  = $this->clientExt($file);
        if (! $this->extAllowed($ext)) {
            return redirect()->back()->withInput()->with('errors', $this->extError());
        }

        // folder aman di writable
        $dir = WRITEPATH . 'uploads/downloads/';
        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $newName = $this->newDocName($ext);
        $mime    = $file->getMimeType() ?: 'application/octet-stream';
        $size    = $file->getSize();
        $file->move($dir, $newName);

        $title = $this->request->getPost('title');
        $slug  = url_title($title, '-', true);

        // jaga slug unik
        $base = $slug; $i=2;
        while ($this->download->where('slug',$slug)->first()) {
            $slug = $base.'-'.$i++;
        }

        $this->download->insert([
            'title'        => $title,
            'slug'         => $slug,
            'description'  => $this->request->getPost('description'),
            'category'     => $this->request->getPost('category') ?? 'Dokumen',
            'file_name'    => $newName,
            'file_path'    => 'uploads/downloads/'.$newName,
            'mime'         => $mime,
            'size'         => $size,
            'is_published' => (int)($this->request->getPost('is_published') ?? 1),
        ]);

        cache()->clean();
        return redirect()->to('/admin/downloads')->with('success','Dokumen berhasil diupload.');
    }

    public function edit($id)
    {
        $row = $this->download->find($id);
        if (! $row) return redirect()->to('/admin/downloads');

        return view('admin/downloads/edit', [
            'title'     => 'Edit Dokumen',
            'pageTitle' => 'Edit Dokumen',
            'activeNav' => 'downloads',
            'item'      => $row,
        ]);
    }

    public function update($id)
    {
        $row = $this->download->find($id);
        if (! $row) return redirect()->to('/admin/downloads');

        $rules = [
            'title' => 'required|min_length[3]',
            'file'  => 'if_exist|max_size[file,' . self::MAX_SIZE_KB . ']',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $data = [
            'title'        => $this->request->getPost('title'),
            'description'  => $this->request->getPost('description'),
            'category'     => $this->request->getPost('category') ?? 'Dokumen',
            'is_published' => (int)($this->request->getPost('is_published') ?? 1),
        ];

        // update slug jika title berubah
        if ($data['title'] !== $row['title']) {
            $slug = url_title($data['title'], '-', true);
            $base = $slug; $i=2;
            while ($this->download->where('slug',$slug)->where('id !=',$id)->first()) {
                $slug = $base.'-'.$i++;
            }
            $data['slug'] = $slug;
        }

        $file = $this->request->getFile('file');
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $ext = $this->clientExt($file);
            if (! $this->extAllowed($ext)) {
                return redirect()->back()->withInput()->with('errors', $this->extError());
            }

            $dir = WRITEPATH . 'uploads/downloads/';
            if (! is_dir($dir)) mkdir($dir, 0775, true);

            $newName = $this->newDocName($ext);
            $mime    = $file->getMimeType() ?: 'application/octet-stream';
            $size    = $file->getSize();
            $file->move($dir, $newName);

            // hapus file lama
            $oldPath = WRITEPATH . $row['file_path'];
            if (is_file($oldPath)) @unlink($oldPath);

            $data['file_name'] = $newName;
            $data['file_path'] = 'uploads/downloads/'.$newName;
            $data['mime']      = $mime;
            $data['size']      = $size;
        }

        $this->download->update($id, $data);
        cache()->clean();
        return redirect()->to('/admin/downloads')->with('success','Dokumen diperbarui.');
    }

    public function delete($id)
    {
        $row = $this->download->find($id);
        if ($row) {
            $path = WRITEPATH . $row['file_path'];
            if (is_file($path)) @unlink($path);
            $this->download->delete($id);
            cache()->clean();
        }
        return redirect()->to('/admin/downloads')->with('success','Dokumen dihapus.');
    }

    public function toggle($id)
    {
        $row = $this->download->find($id);
        if ($row) {
            $this->download->update($id, [
                'is_published' => $row['is_published'] ? 0 : 1
            ]);
            cache()->clean();
        }
        return redirect()->to('/admin/downloads');
    }
}
