<?php

namespace App\Controllers;

use App\Libraries\NotificationService;
use App\Libraries\PrestasiExcelService;
use App\Models\PrestasiModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Prestasi extends BaseController
{
    protected function getSampleAchievements(): array
    {
        return [
            'runner-up-duta-pariwisata-indonesia' => [
                'id'           => 1,
                'title'        => 'Runner Up Duta Pariwisata Indonesia 2026: Mahasiswa Polsri Harumkan Nama Sumatera Selatan di Kancah Nasional',
                'slug'         => 'runner-up-duta-pariwisata-indonesia',
                'category'     => 'Nasional',
                'event_date'   => '2026-11-07',
                'excerpt'      => 'Prestasi membanggakan kembali diukir oleh mahasiswa Politeknik Negeri Sriwijaya (Polsri). Dalam ajang bergengsi Pemilihan Duta Pariwisata Indonesia 2026 tingkat Nasional, delegasi Polsri atas nama Muhammad Fariz Al Ghufroni sukses menyabet gelar bergengsi sebagai Runner Up Duta Pariwisata Indonesia 2026.',
                'content'      => '<p>Prestasi membanggakan kembali diukir oleh mahasiswa Politeknik Negeri Sriwijaya (Polsri). Dalam ajang bergengsi <strong>Pemilihan Duta Pariwisata Indonesia 2026</strong> tingkat Nasional yang mempertemukan putra-putri terbaik dari 34 provinsi se-Indonesia di Jakarta, delegasi Polsri atas nama <strong>Muhammad Fariz Al Ghufroni</strong> sukses menyabet gelar bergengsi sebagai <em>Runner Up Duta Pariwisata Indonesia 2026</em>.</p><p>Kompetisi yang diprakarsai oleh Yayasan Duta Pariwisata Indonesia berkolaborasi dengan Kementerian Pariwisata dan Ekonomi Kreatif (Kemenparekraf) ini menguji para peserta melalui serangkaian karantina ketat. Parameter penilaian mencakup wawasan diplomasi kebudayaan, penguasaan literasi digital promosi pariwisata daerah, kepemimpinan publik, serta advokasi keberlanjutan sektor ekonomi kreatif ramah lingkungan.</p><p>Sebelum melangkah ke tahap grand final di ibukota, Fariz terlebih dahulu melalui seleksi regional tingkat Sumatera Selatan pada pertengahan 2026. Di bawah bimbingan intensif dosen pembina kemahasiswaan Polsri, ia merancang program advokasi digital bertajuk <em>"Sriwijaya Heritage Trail & Green Tourism"</em>, yang memanfaatkan media interaktif dan teknologi sistem informasi untuk memetakan potensi cagar budaya maritim Palembang.</p>',
                'cover_image'  => '',
                'is_published' => 1,
            ],
            'juara-2-gi-bei-polsri-kompas-investasi' => [
                'id'           => 2,
                'title'        => 'Juara 2 GI BEI POLSRI Raih Tiga Penghargaan pada Kompas Investasi',
                'slug'         => 'juara-2-gi-bei-polsri-kompas-investasi',
                'category'     => 'Provinsi',
                'event_date'   => '2026-10-30',
                'excerpt'      => 'Galeri Investasi BEI Polsri sukses meraih Juara 2 Penambahan Jumlah Rekening Efek serta Juara 2 Aktivitas Edukasi dan Literasi Keuangan.',
                'content'      => '<p>Galeri Investasi BEI Polsri kembali mengukir prestasi gemilang dengan meraih tiga penghargaan bergengsi dalam ajang Kompas Investasi tingkat regional dan nasional.</p>',
                'cover_image'  => '',
                'is_published' => 1,
            ],
            'mahasiswa-polsri-raih-juara-2-podsi' => [
                'id'           => 3,
                'title'        => 'UKIR PRESTASI! MAHASISWA POLSRI RAIH JUARA 2 PODSI',
                'slug'         => 'mahasiswa-polsri-raih-juara-2-podsi',
                'category'     => 'Nasional',
                'event_date'   => '2026-09-26',
                'excerpt'      => 'Emil Adityan, mahasiswa Politeknik Negeri Sriwijaya berhasil meraih Juara 2 dalam kejuaraan olahraga tingkat Nasional mewakili kontingen kampus.',
                'content'      => '<p>Emil Adityan, mahasiswa Politeknik Negeri Sriwijaya berhasil meraih Juara 2 dalam kejuaraan olahraga tingkat Nasional mewakili kontingen kampus pada ajang PODSI 2026.</p>',
                'cover_image'  => '',
                'is_published' => 1,
            ],
            'juara-umum-ipec-3-english-championship' => [
                'id'           => 4,
                'title'        => 'Juara Umum IPEC 3 (Indonesia Polytechnic English Championship)',
                'slug'         => 'juara-umum-ipec-3-english-championship',
                'category'     => 'Nasional',
                'event_date'   => '2026-06-06',
                'excerpt'      => 'Tim Polsri kembali menorehkan prestasi gemilang dengan mempertahankan gelar Juara Umum pada ajang bergengsi English Championship antar-Politeknik se-Indonesia.',
                'content'      => '<p>Tim delegasi mahasiswa Politeknik Negeri Sriwijaya sukses mempertahankan piala bergilir dan dinobatkan sebagai Juara Umum dalam ajang Indonesia Polytechnic English Championship (IPEC 3).</p>',
                'cover_image'  => '',
                'is_published' => 1,
            ],
            'juara-2-wilayah-sumsel-lolos-nasional' => [
                'id'           => 5,
                'title'        => 'Juara 2 Wilayah Sumatera Selatan & Lolos ke Tingkat Nasional',
                'slug'         => 'juara-2-wilayah-sumsel-lolos-nasional',
                'category'     => 'Regional',
                'event_date'   => '2026-05-18',
                'excerpt'      => 'Inovasi karya mahasiswa Polsri berhasil mengamankan peringkat kedua pada seleksi wilayah dan siap melaju mewakili Sumsel ke babak final nasional.',
                'content'      => '<p>Inovasi terapan mahasiswa Polsri sukses meraih peringkat kedua dalam seleksi wilayah Sumatera Selatan dan berhak mewakili provinsi melaju ke tingkat nasional.</p>',
                'cover_image'  => '',
                'is_published' => 1,
            ],
            'tembus-top-16-finalis-puteri-indonesia-2026' => [
                'id'           => 6,
                'title'        => 'Tembus Top 16 Finalis Puteri Indonesia 2026',
                'slug'         => 'tembus-top-16-finalis-puteri-indonesia-2026',
                'category'     => 'Nasional',
                'event_date'   => '2026-05-18',
                'excerpt'      => 'Mahasiswi berprestasi Politeknik Negeri Sriwijaya sukses menembus babak 16 besar kontes bergengsi Puteri Indonesia mewakili Provinsi Sumatera Selatan.',
                'content'      => '<p>Mahasiswi berprestasi Politeknik Negeri Sriwijaya sukses menembus babak 16 besar kontes bergengsi Puteri Indonesia 2026 mewakili Provinsi Sumatera Selatan.</p>',
                'cover_image'  => '',
                'is_published' => 1,
            ],
            'foodtopia-competition-2026' => [
                'id'           => 7,
                'title'        => 'Foodtopia Competition 2026 - Bronze Medal D3 Teknologi Pangan',
                'slug'         => 'foodtopia-competition-2026',
                'category'     => 'Nasional',
                'event_date'   => '2026-11-09',
                'excerpt'      => 'Selamat dan apresiasi setinggi-tingginya atas pencapaian gemilang Bronze Medal oleh Delegasi Tim D3 Teknologi Pangan Politeknik Negeri Sriwijaya dalam Kompetisi Nasional Foodtopia Competition 2026 bidang Research Paper Competition (RPC).',
                'content'      => '<p>Delegasi mahasiswa D3 Teknologi Pangan Politeknik Negeri Sriwijaya sukses meraih predikat Bronze Medal dalam ajang Foodtopia Competition 2026 tingkat Nasional.</p>',
                'cover_image'  => '',
                'is_published' => 1,
            ],
        ];
    }

    public function index()
    {
        $rows = [];
        try {
            $m = new PrestasiModel();
            $rows = $m->publishedList(50);
        } catch (\Throwable $e) {
            $rows = [];
        }

        return view('public/prestasi/index', [
            'title'           => 'Direktori Prestasi Mahasiswa – Kemahasiswaan Polsri',
            'metaDescription' => 'Rekam jejak prestasi akademik, lomba tingkat regional, nasional, dan internasional mahasiswa Politeknik Negeri Sriwijaya.',
            'rows'            => $rows,
            'excelConfig'     => PrestasiExcelService::getConfig(),
            'activeNav'       => 'prestasi'
        ]);
    }

    public function templateExcel()
    {
        $bytes = PrestasiExcelService::buildTemplateXlsxBytes();
        return $this->response
            ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->setHeader('Content-Disposition', 'attachment; filename="template_input_prestasi_mahasiswa_polsri.xlsx"')
            ->setBody($bytes);
    }

    public function excelSheet()
    {
        $entries     = PrestasiExcelService::getEntries(300);
        $excelConfig = PrestasiExcelService::getConfig();

        return view('public/prestasi/excel', [
            'title'           => 'Spreadsheet Pendataan Prestasi Mahasiswa – Polsri',
            'metaDescription' => 'Input data prestasi mahasiswa Politeknik Negeri Sriwijaya dalam tampilan spreadsheet Excel.',
            'entries'         => $entries,
            'excelConfig'     => $excelConfig,
            'isAdmin'         => in_array((string) (session('user.role') ?? ''), ['admin', 'wadir'], true),
            'activeNav'       => 'prestasi',
        ]);
    }

    public function storeExcelRow()
    {
        $rules = [
            'student_name'      => 'required|min_length[2]|max_length[160]',
            'npm'               => 'required|min_length[4]|max_length[40]',
            'department'        => 'required|min_length[2]|max_length[140]',
            'achievement_title' => 'required|min_length[3]|max_length[220]',
            'level'             => 'required|max_length[60]',
            'rank_title'        => 'required|max_length[100]',
            'event_year'        => 'required|regex_match[/^\d{4}$/]',
            'organizer'         => 'permit_empty|max_length[160]',
            'evidence_url'      => 'permit_empty|valid_url_strict|max_length[500]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $data = [
            'student_name'      => $this->request->getPost('student_name'),
            'npm'               => $this->request->getPost('npm'),
            'department'        => $this->request->getPost('department'),
            'achievement_title' => $this->request->getPost('achievement_title'),
            'level'             => $this->request->getPost('level'),
            'rank_title'        => $this->request->getPost('rank_title'),
            'event_year'        => $this->request->getPost('event_year'),
            'organizer'         => $this->request->getPost('organizer'),
            'evidence_url'      => $this->request->getPost('evidence_url'),
        ];

        PrestasiExcelService::addEntry($data);

        try {
            NotificationService::notifyAdmins(
                'prestasi_excel_input',
                'Input Prestasi Mahasiswa Baru',
                trim((string) $data['student_name']) . ' (' . trim((string) $data['npm']) . ') menginput prestasi "' . trim((string) $data['achievement_title']) . '".',
                'prestasi/excel'
            );
        } catch (\Throwable $e) {
            // Abaikan error notifikasi agar input mahasiswa tetap berhasil
        }

        return redirect()->to(base_url('prestasi/excel#tabel-excel'))
            ->with('success', 'Data prestasi berhasil ditambahkan ke spreadsheet Excel.');
    }

    public function exportExcel()
    {
        $entries = PrestasiExcelService::getEntries(500);
        $bytes   = PrestasiExcelService::buildFilledXlsxBytes($entries);

        return $this->response
            ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->setHeader('Content-Disposition', 'attachment; filename="data_prestasi_mahasiswa_polsri.xlsx"')
            ->setBody($bytes);
    }

    public function deleteExcelRow(int $id)
    {
        $role = (string) (session('user.role') ?? '');
        if (! in_array($role, ['admin', 'wadir'], true)) {
            return redirect()->to(base_url('prestasi/excel'))->with('error', 'Hanya admin yang dapat menghapus baris data.');
        }

        PrestasiExcelService::deleteEntry($id);

        return redirect()->to(base_url('prestasi/excel#tabel-excel'))
            ->with('success', 'Baris data prestasi dihapus.');
    }

    public function show($slug)
    {
        $cleanSlug = trim(strtolower((string) $slug));
        $row = null;

        try {
            $m = new PrestasiModel();
            $row = $m->findBySlug($cleanSlug);
        } catch (\Throwable $e) {
            $row = null;
        }

        // Fallback jika database belum memiliki data slug ini
        if (!$row || empty($row['is_published'])) {
            $samples = $this->getSampleAchievements();
            if (isset($samples[$cleanSlug])) {
                $row = $samples[$cleanSlug];
            } else {
                throw PageNotFoundException::forPageNotFound();
            }
        }

        $related = [];
        try {
            if (isset($m)) {
                $related = $m->where('is_published', 1)
                             ->where('slug !=', $cleanSlug)
                             ->orderBy('event_date', 'DESC')
                             ->findAll(3);
            }
        } catch (\Throwable $e) {
            $related = [];
        }

        if (empty($related)) {
            $samples = $this->getSampleAchievements();
            unset($samples[$cleanSlug]);
            $related = array_values(array_slice($samples, 0, 3));
        }

        return view('public/prestasi/show', [
            'title'           => format_title_case($row['title']) . ' – Prestasi Polsri',
            'metaDescription' => safe_excerpt($row['excerpt'] ?? '', $row['content'] ?? '', 'Dokumentasi prestasi mahasiswa Politeknik Negeri Sriwijaya.'),
            'row'             => $row,
            'related'         => $related,
            'activeNav'       => 'prestasi'
        ]);
    }
}
