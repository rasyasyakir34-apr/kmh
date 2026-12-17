<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\DownloadModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class DownloadsController extends BaseController
{
    protected DownloadModel $download;

    public function __construct()
    {
        $this->download = new DownloadModel();
        helper(['text']);
    }

    /**
     * Katalog standar dokumen & formulir resmi Kemahasiswaan Polsri
     * sebagai isi bawaan halaman arsip ketika database belum diisi.
     */
    private function standardCatalog(): array
    {
        return [
            [
                'slug'        => 'formulir-dispensasi-mahasiswa',
                'code'        => 'Form-KM-01',
                'category'    => 'administrasi',
                'cat_label'   => 'Administrasi & Surat',
                'title'       => 'Formulir Permohonan Dispensasi Kuliah / Kegiatan',
                'description' => 'Formulir pengajuan surat izin dispensasi perkuliahan bagi mahasiswa delegasi lomba, PKM, atau tugas resmi Ormawa Politeknik Negeri Sriwijaya.',
                'format'      => 'DOC',
                'size_label'  => 'Template Resmi',
                'requirements'=> [
                    'Surat tugas / undangan resmi penyelenggara kegiatan atau kompetisi.',
                    'Fotokopi KTM / Kartu Mahasiswa aktif yang masih berlaku.',
                    'Daftar nama mahasiswa dan jadwal perkuliahan yang ditinggalkan.',
                    'Diserahkan minimal H-3 sebelum kegiatan ke Loket Kemahasiswaan (Gedung KPA Lt. 2).',
                ],
                'sections'    => [
                    'Nama Lengkap & NIM',
                    'Jurusan / Program Studi / Kelas',
                    'Nama Kegiatan & Penyelenggara',
                    'Hari, Tanggal, dan Jam Dispensasi',
                    'Daftar Mata Kuliah & Dosen Pengampu Terkait',
                ],
            ],
            [
                'slug'        => 'format-lpj-ormawa',
                'code'        => 'LPJ-KM-08',
                'category'    => 'ormawa',
                'cat_label'   => 'Ormawa & LPJ',
                'title'       => 'Format Laporan Pertanggungjawaban (LPJ) Ormawa',
                'description' => 'Panduan sistematika dan format baku penyusunan LPJ kegiatan serta realisasi anggaran untuk BEM, DPM, MPM, HMJ, dan UKM Polsri.',
                'format'      => 'DOC',
                'size_label'  => 'Format Baku',
                'requirements'=> [
                    'Lembar pengesahan ditandatangani Ketua Pelaksana, Ketua Ormawa, Pembina, dan Wakil Direktur III.',
                    'Melampirkan rekapitulasi anggaran, kuitansi asli bermeterai (sesuai ketentuan), dan bukti transaksi.',
                    'Dokumentasi foto kegiatan beserta daftar hadir peserta dan panitia.',
                    'Diserahkan paling lambat 14 hari kerja setelah kegiatan selesai.',
                ],
                'sections'    => [
                    'BAB I: Pendahuluan, Latar Belakang, Tujuan, dan Sasaran Kegiatan',
                    'BAB II: Pelaksanaan Kegiatan, Susunan Panitia, dan Rundown Realisasi',
                    'BAB III: Evaluasi Kegiatan, Hambatan, dan Rekomendasi',
                    'BAB IV: Laporan Realisasi Penggunaan Anggaran & Rekap Bukti Pengeluaran',
                    'BAB V: Penutup & Lampiran (Daftar Hadir, Surat-Menyurat, Dokumentasi)',
                ],
            ],
            [
                'slug'        => 'formulir-izin-kegiatan-sarpras',
                'code'        => 'Izin-KG-02',
                'category'    => 'ormawa',
                'cat_label'   => 'Ormawa & LPJ',
                'title'       => 'Formulir Permohonan Izin Kegiatan & Peminjaman Sarpras',
                'description' => 'Formulir perizinan pelaksanaan kegiatan mahasiswa serta peminjaman fasilitas kampus (Graha Pendidikan, Aula KPA, Lapangan, dan Ruang Seminar).',
                'format'      => 'DOC',
                'size_label'  => 'Template Resmi',
                'requirements'=> [
                    'Proposal kegiatan yang telah disetujui pembina Ormawa / jurusan.',
                    'Surat permohonan peminjaman tempat ditujukan kepada Wakil Direktur II / III.',
                    'Penanggung jawab keamanan, kebersihan, dan ketertiban selama acara.',
                ],
                'sections'    => [
                    'Identitas Organisasi / Panitia Pelaksana',
                    'Nama, Tema, dan Estimasi Jumlah Peserta Kegiatan',
                    'Waktu Pemakaian & Fasilitas/Ruangan yang Diajukan',
                    'Daftar Perlengkapan Tambahan (Sound System, Kursi, Proyektor, dll.)',
                ],
            ],
            [
                'slug'        => 'formulir-rekomendasi-beasiswa',
                'code'        => 'Form-BS-01',
                'category'    => 'beasiswa',
                'cat_label'   => 'Beasiswa & PKM',
                'title'       => 'Formulir Pengajuan Surat Rekomendasi Beasiswa',
                'description' => 'Dokumen persyaratan untuk pengajuan surat rekomendasi beasiswa mitra eksternal, KIP Kuliah pengganti, dan rekomendasi Wakil Direktur Bidang Kemahasiswaan.',
                'format'      => 'DOC',
                'size_label'  => 'Template Resmi',
                'requirements'=> [
                    'Transkrip nilai / KHS semester terakhir (IPK sesuai syarat mitra beasiswa).',
                    'Surat keterangan aktif kuliah dan surat pernyataan tidak sedang menerima beasiswa lain.',
                    'Bukti keaktifan organisasi / sertifikat prestasi (jika dipersyaratkan).',
                ],
                'sections'    => [
                    'Data Pribadi Mahasiswa (Nama, NIM, Jurusan, Prodi, Semester, IPK)',
                    'Nama Program Beasiswa & Instansi Penyelenggara Tujuan',
                    'Pernyataan Tidak Sedang Menerima Beasiswa Lain',
                    'Lembar Verifikasi Jurusan & Subbag Kemahasiswaan',
                ],
            ],
            [
                'slug'        => 'template-proposal-pkm-2026',
                'code'        => 'Polsri-PKM-26',
                'category'    => 'beasiswa',
                'cat_label'   => 'Beasiswa & PKM',
                'title'       => 'Kerangka Penulisan Proposal PKM 2026',
                'description' => 'Acuan sistematika penulisan proposal Program Kreativitas Mahasiswa (PKM 8 Bidang & PKM AI/GT) sesuai pedoman Belmawa Kemendiktisaintek.',
                'format'      => 'DOC',
                'size_label'  => 'Kerangka Baku',
                'requirements'=> [
                    'Tim terdiri dari 3–5 mahasiswa aktif lintas/satu program studi dengan 1 dosen pendamping.',
                    'Mengikuti format huruf Times New Roman 12 pt, spasi 1,15, margin 4-3-3-3 cm.',
                    'Halaman pengesahan dan biodata tim lengkap bertanda tangan.',
                ],
                'sections'    => [
                    'Daftar Isi & Ringkasan Eksekutif (Maks. 1 Halaman)',
                    'BAB 1: Pendahuluan (Latar Belakang, Rumusan Masalah, Tujuan, Luaran)',
                    'BAB 2: Tinjauan Pustaka / Gambaran Umum Rencana Usaha / Kondisi Mitra',
                    'BAB 3: Metode Pelaksanaan / Tahap Penelitian',
                    'BAB 4: Biaya dan Jadwal Kegiatan (Rekap RAB & Bar Chart)',
                    'Lampiran: Biodata Ketua, Anggota, Dosen Pendamping, & Justifikasi Anggaran',
                ],
            ],
            [
                'slug'        => 'blanko-pemeriksaan-poliklinik',
                'code'        => 'Med-PK-04',
                'category'    => 'administrasi',
                'cat_label'   => 'Administrasi & Surat',
                'title'       => 'Blanko Permohonan Pemeriksaan Kesehatan Poliklinik',
                'description' => 'Lembar isian identitas dan permohonan penerbitan surat keterangan sehat di Poliklinik Polsri untuk keperluan magang, KKN, beasiswa, atau lomba.',
                'format'      => 'DOC',
                'size_label'  => 'Template Resmi',
                'requirements'=> [
                    'Membawa KTM / Kartu Tanda Mahasiswa Polsri yang masih aktif.',
                    'Datang ke Gedung Poliklinik Polsri pada jam pelayanan kerja (Senin–Jumat).',
                    'Menyebutkan tujuan penggunaan surat keterangan sehat.',
                ],
                'sections'    => [
                    'Identitas Mahasiswa (Nama, NIM, Jurusan, Tanggal Lahir, Golongan Darah)',
                    'Keperluan Penerbitan Surat Keterangan Sehat',
                    'Kolom Hasil Pemeriksaan Tekanan Darah, Tinggi/Berat Badan, & Catatan Dokter',
                ],
            ],
            [
                'slug'        => 'panduan-legalisir-skkm-mahasiswa',
                'code'        => 'LGL-KM-03',
                'category'    => 'pedoman',
                'cat_label'   => 'Pedoman & Legalitas',
                'title'       => 'Panduan Pengajuan Legalisir, SKKM & Surat Aktif Organisasi',
                'description' => 'Alur standar pengajuan legalisir piagam prestasi, rekognisi Satuan Kredit Kegiatan Mahasiswa (SKKM), dan surat keterangan aktif berorganisasi.',
                'format'      => 'DOC',
                'size_label'  => 'Panduan Layanan',
                'requirements'=> [
                    'Membawa dokumen asli dan salinan/fotokopi berkas yang akan dilegalisir.',
                    'Untuk sertifikat digital Ormawa Polsri, verifikasi keaslian dapat dilakukan langsung melalui menu Cek Sertifikat.',
                    'Estimasi penyelesaian berkas 1–2 hari kerja di Loket Kemahasiswaan Gedung KPA Lt. 2.',
                ],
                'sections'    => [
                    'Ketentuan Umum Legalisir Dokumen Kemahasiswaan',
                    'Alur Verifikasi & Penilaian Poin SKKM Mahasiswa',
                    'Persyaratan Penerbitan Surat Keterangan Aktif Berorganisasi / Prestasi',
                    'Jam Layanan Loket & Kontak Resmi Kemahasiswaan Polsri',
                ],
            ],
            [
                'slug'        => 'pedoman-tata-tertib-kemahasiswaan',
                'code'        => 'SK-KM-01',
                'category'    => 'pedoman',
                'cat_label'   => 'Pedoman & Legalitas',
                'title'       => 'Ringkasan Pedoman Tata Tertib & Etika Mahasiswa Polsri',
                'description' => 'Ringkasan hak, kewajiban, etika akademik, serta aturan tata tertib kegiatan kemahasiswaan di lingkungan Politeknik Negeri Sriwijaya.',
                'format'      => 'DOC',
                'size_label'  => 'Pedoman Resmi',
                'requirements'=> [
                    'Berlaku bagi seluruh mahasiswa aktif D3, D4/Sarjana Terapan, dan Pascasarjana Polsri.',
                    'Wajib dipahami oleh pengurus Ormawa dan panitia kegiatan kemahasiswaan.',
                ],
                'sections'    => [
                    'Hak dan Kewajiban Mahasiswa Polsri',
                    'Etika Berbusana, Berkomunikasi, dan Penggunaan Fasilitas Kampus',
                    'Ketentuan Pelaksanaan Kegiatan Organisasi Mahasiswa (Ormawa)',
                    'Mekanisme Pembinaan, Pelaporan, dan Sanksi Pelanggaran Tata Tertib',
                ],
            ],
        ];
    }

    // GET /download
    public function index()
    {
        $rows = [];
        try {
            $rows = $this->download
                ->where('is_published', 1)
                ->orderBy('id', 'DESC')
                ->findAll();
        } catch (\Throwable $e) {
            $rows = [];
        }

        $catalog = $this->standardCatalog();

        return view('download/index', [
            'title'           => 'Arsip & Unduhan Dokumen Resmi – Kemahasiswaan Polsri',
            'metaDescription' => 'Pusat unduhan formulir, format LPJ Ormawa, pedoman kemahasiswaan, dan arsip dokumen resmi Politeknik Negeri Sriwijaya.',
            'pageTitle'       => 'Arsip & Unduhan',
            'activeNav'       => 'download',
            'rows'            => $rows,
            'catalog'         => $catalog,
        ]);
    }

    // GET /download/template/{slug} (download template DOC yang dapat dibuka langsung di Word/LibreOffice)
    public function template(string $slug)
    {
        $item = null;
        foreach ($this->standardCatalog() as $entry) {
            if ($entry['slug'] === $slug) {
                $item = $entry;
                break;
            }
        }

        if (! $item) {
            throw PageNotFoundException::forPageNotFound('Template dokumen tidak ditemukan.');
        }

        $title = $item['title'];
        $code  = $item['code'];
        $desc  = $item['description'];

        $reqHtml = '';
        foreach ($item['requirements'] as $req) {
            $reqHtml .= '<li>' . htmlspecialchars($req, ENT_QUOTES, 'UTF-8') . '</li>';
        }

        $secHtml = '';
        foreach ($item['sections'] as $idx => $sec) {
            $secHtml .= '<tr><td style="width:32px;font-weight:bold;">' . ($idx + 1) . '.</td><td>' . htmlspecialchars($sec, ENT_QUOTES, 'UTF-8') . '</td><td style="width:45%;">: ....................................................</td></tr>';
        }

        $html = <<<HTML
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>{$title}</title>
<style>
  body { font-family: "Times New Roman", serif; font-size: 12pt; line-height: 1.5; color: #111; margin: 2cm; }
  .kop { text-align: center; border-bottom: 3px double #000; padding-bottom: 8px; margin-bottom: 18px; }
  .kop h1 { font-size: 13pt; margin: 0; text-transform: uppercase; }
  .kop h2 { font-size: 14pt; margin: 2px 0; text-transform: uppercase; }
  .kop p { font-size: 10pt; margin: 0; }
  .meta { font-size: 10pt; color: #333; margin-bottom: 14px; }
  h3 { font-size: 12pt; text-align: center; text-decoration: underline; text-transform: uppercase; margin: 14px 0 4px; }
  .code { text-align: center; font-size: 10pt; margin-bottom: 16px; }
  table { width: 100%; border-collapse: collapse; margin: 12px 0 18px; }
  td { padding: 6px 4px; vertical-align: top; }
  .box { border: 1px solid #444; padding: 10px 14px; background: #fafafa; margin-top: 12px; }
  .ttd { width: 100%; margin-top: 32px; }
  .ttd td { width: 50%; text-align: center; }
</style>
</head>
<body>
  <div class="kop">
    <h1>Kementerian Pendidikan Tinggi, Sains, dan Teknologi</h1>
    <h2>Politeknik Negeri Sriwijaya</h2>
    <p>Bagian Kemahasiswaan &amp; Alumni · Jl. Srijaya Negara, Bukit Besar, Palembang 30139</p>
  </div>

  <h3>{$title}</h3>
  <div class="code">Kode Dokumen: {$code}</div>
  <p class="meta">{$desc}</p>

  <table>
    {$secHtml}
  </table>

  <div class="box">
    <strong>Kelengkapan &amp; Catatan Pengajuan:</strong>
    <ol style="margin:6px 0 0 18px;padding:0;">
      {$reqHtml}
    </ol>
  </div>

  <table class="ttd">
    <tr>
      <td>Mengetahui,<br>Pembina / Ketua Ormawa / Jurusan<br><br><br><br>(........................................)<br>NIP/NIM.</td>
      <td>Palembang, .... ...................... 20....<br>Pemohon,<br><br><br><br>(........................................)<br>NIM.</td>
    </tr>
  </table>
</body>
</html>
HTML;

        return $this->response
            ->setHeader('Content-Type', 'application/msword; charset=utf-8')
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $slug . '.doc"')
            ->setBody($html);
    }

    // GET /download/{slug}
    public function show(string $slug)
    {
        $row = null;
        try {
            $row = $this->download
                ->where('is_published', 1)
                ->groupStart()
                    ->where('slug', $slug)
                    ->orWhere('id', (int)$slug)
                ->groupEnd()
                ->first();
        } catch (\Throwable $e) {
            $row = null;
        }

        if (! $row) {
            throw PageNotFoundException::forPageNotFound('Dokumen tidak ditemukan.');
        }

        return view('download/show', [
            'title'           => ($row['title'] ?? 'Dokumen') . ' – Arsip Kemahasiswaan Polsri',
            'metaDescription' => safe_excerpt($row['description'] ?? '', null, 'Detail dan unduhan berkas resmi Kemahasiswaan Politeknik Negeri Sriwijaya.'),
            'pageTitle'       => 'Detail Dokumen',
            'activeNav'       => 'download',
            'row'             => $row,
        ]);
    }

    // GET /download/file/{slug}  (stream dari WRITEPATH)
    public function file(string $slug)
    {
        $row = null;
        try {
            $row = $this->download
                ->where('is_published', 1)
                ->groupStart()
                    ->where('slug', $slug)
                    ->orWhere('id', (int)$slug)
                ->groupEnd()
                ->first();
        } catch (\Throwable $e) {
            $row = null;
        }

        if (! $row) {
            throw PageNotFoundException::forPageNotFound('File tidak ditemukan.');
        }

        $path = WRITEPATH . ($row['file_path'] ?? '');
        if (! is_file($path)) {
            throw PageNotFoundException::forPageNotFound('File fisik tidak ada.');
        }

        $mime = $row['mime'] ?? '';
        if ($mime === '' || $mime === 'application/octet-stream') {
            $mime = mime_content_type($path) ?: 'application/octet-stream';
        }

        // Gunakan ekstensi asli berkas untuk nama unduhan.
        $ext  = strtolower(pathinfo((string) ($row['file_path'] ?? ''), PATHINFO_EXTENSION)) ?: 'bin';
        $name = ($row['title'] ?? 'dokumen') . '.' . $ext;

        return $this->response
            ->setHeader('Content-Type', $mime)
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setHeader('Content-Disposition', 'inline; filename="' . $name . '"')
            ->setBody(file_get_contents($path));
    }
}
