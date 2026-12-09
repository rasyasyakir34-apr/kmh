<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class ProgramController extends BaseController
{
    /**
     * Halaman index Program Kemahasiswaan
     * URL: /program
     */
    public function index()
    {
        // nanti kalau sudah ada model, tinggal inject data di sini
        $programs = [
            [
                'slug' => 'program-kemahasiswaan',
                'title' => 'Program Kemahasiswaan',
                'excerpt' => 'Informasi program pembinaan, pelatihan, dan pengembangan mahasiswa.',
            ],
            [
                'slug' => 'beasiswa',
                'title' => 'Beasiswa',
                'excerpt' => 'Daftar beasiswa internal & eksternal beserta syarat dan jadwal.',
            ],
            [
                'slug' => 'kreativitas',
                'title' => 'Kreativitas Mahasiswa',
                'excerpt' => 'Program PKM, lomba, inkubasi, dan fasilitasi karya inovatif.',
            ],
            [
                'slug' => 'pengabdian',
                'title' => 'Pengabdian',
                'excerpt' => 'Kegiatan sosial, volunteer, dan kontribusi mahasiswa untuk masyarakat.',
            ],
        ];

        return view('program/index', [
            'title'           => 'Pusat Layanan Mahasiswa Terpadu – Kemahasiswaan Polsri',
            'metaDescription' => 'Pusat layanan terpadu kemahasiswaan Politeknik Negeri Sriwijaya: beasiswa, Program Kreativitas Mahasiswa (PKM), poliklinik, dan arsip formulir.',
            'activeNav'       => 'layanan',
            'programs'        => $programs,
        ]);
    }

    /**
     * Detail program
     * URL: /program/{slug}
     *
     * Prioritas view:
     * 1) app/Views/program/{slug}.php
     * 2) app/Views/program/show.php
     */
    public function show(string $slug)
    {
        $slug = trim($slug);

        $specificView = 'program/' . $slug;
        if ($this->viewExists($specificView)) {
            return view($specificView, [
                'title'           => $this->prettyTitle($slug) . ' – Layanan Kemahasiswaan Polsri',
                'metaDescription' => 'Informasi layanan kemahasiswaan ' . $this->prettyTitle($slug) . ' Politeknik Negeri Sriwijaya.',
                'activeNav'       => 'program',
                'slug'            => $slug,
            ]);
        }

        return view('program/show', [
            'title'           => $this->prettyTitle($slug) . ' – Layanan Kemahasiswaan Polsri',
            'metaDescription' => 'Detail informasi layanan kemahasiswaan ' . $this->prettyTitle($slug) . ' Politeknik Negeri Sriwijaya.',
            'activeNav'       => 'program',
            'slug'            => $slug,
        ]);
    }

    // =========================
    // Helpers
    // =========================
    private function viewExists(string $view): bool
    {
        $path = APPPATH . 'Views/' . str_replace('\\', '/', $view) . '.php';
        return is_file($path);
    }

    private function prettyTitle(string $slug): string
    {
        return ucwords(str_replace('-', ' ', $slug));
    }
}
