<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SettingModel;

class SettingsController extends BaseController
{
    protected SettingModel $settings;

    public function __construct()
    {
        $this->settings = new SettingModel();
    }

    public function index()
    {
        // Ambil semua settings dari DB
        $siteName    = $this->settings->getJson('site_name',    'POLSRI Blog');
        $siteTagline = $this->settings->getJson('site_tagline', 'Portal Informasi Mahasiswa Polsri');
        $contactEmail = $this->settings->getJson('contact_email', '');
        $socialMedia = $this->settings->getJson('social_media', [
            'instagram' => '',
            'youtube'   => '',
            'facebook'  => '',
        ]);
        $meta = $this->settings->getJson('meta', [
            'description' => '',
            'keywords'    => '',
        ]);
        $maintenance = $this->settings->getJson('maintenance_mode', 0);

        return view('admin/settings/index', [
            'title'        => 'Pengaturan Portal',
            'activeNav'    => 'settings',
            'siteName'     => $siteName,
            'siteTagline'  => $siteTagline,
            'contactEmail' => $contactEmail,
            'socialMedia'  => $socialMedia,
            'meta'         => $meta,
            'maintenance'  => $maintenance,
        ]);
    }

    public function update()
    {
        // ✅ Validasi
        $rules = [
            'site_name'          => 'required|max_length[120]',
            'site_tagline'       => 'permit_empty|max_length[200]',
            'contact_email'      => 'permit_empty|valid_email',
            'meta_description'   => 'permit_empty|max_length[300]',
            'meta_keywords'      => 'permit_empty|max_length[300]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        // Simpan ke DB via SettingModel
        $this->settings->setJson('site_name',    $this->request->getPost('site_name'));
        $this->settings->setJson('site_tagline', $this->request->getPost('site_tagline') ?? '');
        $this->settings->setJson('contact_email', $this->request->getPost('contact_email') ?? '');

        $this->settings->setJson('social_media', [
            'instagram' => $this->request->getPost('instagram') ?? '',
            'youtube'   => $this->request->getPost('youtube') ?? '',
            'facebook'  => $this->request->getPost('facebook') ?? '',
        ]);

        $this->settings->setJson('meta', [
            'description' => $this->request->getPost('meta_description') ?? '',
            'keywords'    => $this->request->getPost('meta_keywords') ?? '',
        ]);

        $this->settings->setJson('maintenance_mode', (int)($this->request->getPost('maintenance_mode') ?? 0));

        // Bersihkan cache agar perubahan langsung terlihat
        cache()->clean();

        return redirect()->to(base_url('admin/settings'))
            ->with('success', 'Pengaturan berhasil disimpan.');
    }
}
