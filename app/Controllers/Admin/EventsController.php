<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\EventModel;

class EventsController extends BaseController
{
    /** Bersihkan cache hero carousel & home */
    private function flushCaches(): void
    {
        $cache = cache();
        if (method_exists($cache, 'deleteMatching')) {
            $cache->deleteMatching('homepolsri_shell_v2*');
            $cache->deleteMatching('home_hero_slides_v2*');
            $cache->deleteMatching('home_events_v2*');
            $cache->deleteMatching('home_featured_v2*');
        } else {
            $cache->clean();
        }
    }
    public function index()
    {
        $items = (new EventModel())
            ->orderBy('starts_at', 'ASC')
            ->findAll(100);
        return view('admin/events/index', compact('items'));
    }

    public function create()
    {
        return view('admin/events/create');
    }

    public function store()
    {
        // ✅ Validasi wajib sebelum simpan
        $rules = [
            'title'      => 'required|max_length[200]',
            'slug'       => 'permit_empty|max_length[220]',
            'location'   => 'permit_empty|max_length[200]',
            'starts_at'  => 'required',
            'ends_at'    => 'permit_empty',
            'summary'    => 'permit_empty|max_length[500]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $data = $this->request->getPost(['title', 'slug', 'location', 'starts_at', 'ends_at', 'summary']);

        if (empty($data['slug'])) {
            $data['slug'] = strtolower(preg_replace('/[^a-z0-9]+/i', '-', trim($data['title'])));
        }

        try {
            (new EventModel())->insert($data);
        } catch (\CodeIgniter\Database\Exceptions\DatabaseException $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan. Kemungkinan slug atau judul sudah digunakan.');
        }

        $this->flushCaches();
        return redirect()->to('/admin/events')->with('success', 'Event ditambahkan.');
    }

    public function edit($id)
    {
        $item = (new EventModel())->find($id);
        if (!$item) {
            return redirect()->to('/admin/events')->with('error', 'Event tidak ditemukan.');
        }
        return view('admin/events/edit', compact('item'));
    }

    public function update($id)
    {
        // ✅ Validasi wajib sebelum update
        $rules = [
            'title'      => 'required|max_length[200]',
            'slug'       => 'permit_empty|max_length[220]',
            'location'   => 'permit_empty|max_length[200]',
            'starts_at'  => 'required',
            'ends_at'    => 'permit_empty',
            'summary'    => 'permit_empty|max_length[500]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $data = $this->request->getPost(['title', 'slug', 'location', 'starts_at', 'ends_at', 'summary']);

        if (empty($data['slug']) && !empty($data['title'])) {
            $data['slug'] = strtolower(preg_replace('/[^a-z0-9]+/i', '-', trim($data['title'])));
        }

        try {
            (new EventModel())->update($id, $data);
        } catch (\CodeIgniter\Database\Exceptions\DatabaseException $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui. Kemungkinan slug sudah digunakan.');
        }

        $this->flushCaches();
        return redirect()->to('/admin/events')->with('success', 'Event diperbarui.');
    }

    public function delete($id)
    {
        (new EventModel())->delete($id);
        $this->flushCaches();
        return redirect()->back()->with('success', 'Event dihapus.');
    }
}
