<?= $this->extend('layout/main') ?>
<?= $this->section('head') ?>
<!-- Material Symbols Outlined -->
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
<style>
  .material-symbols-outlined {
    font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
    vertical-align: middle;
  }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php
$asset = function (string $path): string {
    $p = ltrim($path, '/');
    if ($p === '') return '';
    $root = rtrim(FCPATH, '/\\') . DIRECTORY_SEPARATOR;
    $abs1 = $root . $p;
    $abs2 = $root . 'public' . DIRECTORY_SEPARATOR . $p;
    if (is_file($abs1)) return base_url($p);
    if (is_file($abs2)) return base_url('public/'.$p);
    return base_url($p);
};

$fmtDate = function($ts){
    if(empty($ts)) return '';
    $t = strtotime((string)$ts);
    return $t ? date('d F Y', $t) : '';
};

$title   = $row['title'] ?? 'Detail Prestasi';
$cover   = !empty($row['cover_image']) ? $asset($row['cover_image']) : null;
$date    = $fmtDate($row['event_date'] ?? $row['created_at'] ?? '2026-11-07');
$cat     = $row['category'] ?? 'Nasional';
$excerpt = $row['excerpt'] ?? '';
$content = $row['content'] ?? '';

$currentUrl   = current_url();
$encodedUrl   = urlencode($currentUrl);
$encodedTitle = urlencode($title);

// Fallback prestasi terkait
$relatedItems = !empty($related) ? $related : [
    [
        'title'       => 'Juara 2 GI BEI POLSRI Raih Tiga Penghargaan pada Kompas Investasi',
        'slug'        => 'juara-2-gi-bei-polsri-kompas-investasi',
        'category'    => 'Provinsi',
        'event_date'  => '2026-10-30',
        'cover_image' => '',
    ],
    [
        'title'       => 'Juara Umum IPEC 3 (Indonesia Polytechnic English Championship)',
        'slug'        => 'juara-umum-ipec-3-english-championship',
        'category'    => 'Nasional',
        'event_date'  => '2026-06-06',
        'cover_image' => '',
    ],
    [
        'title'       => 'Foodtopia Competition 2026 - Bronze Medal D3 Teknologi Pangan',
        'slug'        => 'foodtopia-competition-2026',
        'category'    => 'Regional',
        'event_date'  => '2026-11-09',
        'cover_image' => '',
    ],
];
?>

<main class="w-full bg-[#faf8ff] min-h-[calc(100vh-80px)] text-[#131b2e]">
  <div class="flex flex-col w-full">

    <!-- Navigasi Breadcrumbs & Kembali -->
    <div class="w-full bg-white shadow-sm border-b border-slate-200">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex flex-col md:flex-row md:items-center justify-between gap-3">
        <nav aria-label="Breadcrumb" class="flex items-center flex-wrap gap-2 text-slate-500 text-xs sm:text-sm">
          <a class="hover:text-amber-600 transition-colors flex items-center gap-1" href="<?= base_url() ?>">
            <span class="material-symbols-outlined text-[16px]">home</span>
            <span>Beranda</span>
          </a>
          <span class="material-symbols-outlined text-[14px] text-slate-400">chevron_right</span>
          <a class="hover:text-amber-600 transition-colors" href="<?= base_url('prestasi') ?>">Prestasi Mahasiswa</a>
          <span class="material-symbols-outlined text-[14px] text-slate-400">chevron_right</span>
          <span class="text-slate-900 font-semibold truncate max-w-xs md:max-w-md"><?= esc($title) ?></span>
        </nav>
        <a class="inline-flex items-center gap-2 self-start md:self-auto px-4 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-800 font-semibold text-xs transition-all" href="<?= base_url('prestasi') ?>">
          <span class="material-symbols-outlined text-[18px]">arrow_back</span>
          <span>Kembali ke Daftar Prestasi</span>
        </a>
      </div>
    </div>

    <!-- Main Container -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-12 w-full">

      <!-- Header Artikel & Metadata Section -->
      <header class="mb-8">
        <!-- Tag Kategori & Badge Status -->
        <div class="flex flex-wrap items-center gap-2 mb-4">
          <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#006398] text-white text-xs font-extrabold uppercase tracking-wider shadow-sm">
            <span class="material-symbols-outlined text-[14px]">public</span>
            Tingkat <?= esc($cat) ?>
          </span>
          <span class="inline-flex items-center px-3 py-1 rounded-full bg-[#ffcc00] text-slate-950 text-xs font-bold uppercase tracking-wider">
            Seni &amp; Budaya / Penalaran
          </span>
          <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-slate-100 text-[#006398] text-xs font-bold">
            <span class="material-symbols-outlined text-[15px] text-[#006398]">verified</span>
            Terverifikasi Puspresnas / Polsri
          </span>
        </div>

        <!-- Judul Artikel -->
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight text-slate-900 mb-4 leading-tight max-w-5xl">
          <?= esc($title) ?>
        </h1>

        <!-- Meta Data Bar & Social Share Bar -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 p-4 rounded-2xl bg-white border border-slate-200 shadow-sm">
          <div class="flex flex-wrap items-center gap-y-2 gap-x-6 text-slate-500 text-xs sm:text-sm">
            <div class="flex items-center gap-1.5">
              <span class="material-symbols-outlined text-amber-600 text-[18px]">calendar_today</span>
              <span class="font-medium text-slate-800"><?= esc($date) ?></span>
            </div>
            <div class="flex items-center gap-1.5">
              <span class="material-symbols-outlined text-amber-600 text-[18px]">account_balance</span>
              <span>Rilis: <strong class="text-slate-900 font-semibold">Humas &amp; Kemahasiswaan Polsri</strong></span>
            </div>
            <div class="flex items-center gap-1.5">
              <span class="material-symbols-outlined text-[#006398] text-[18px]">visibility</span>
              <span>1.420x tayang</span>
            </div>
            <div class="flex items-center gap-1.5">
              <span class="material-symbols-outlined text-amber-700 text-[18px]">schedule</span>
              <span>3 menit baca</span>
            </div>
          </div>

          <!-- Tombol Bagikan -->
          <div class="flex items-center gap-2">
            <span class="text-xs text-slate-500 uppercase font-bold tracking-wider mr-1">Bagikan:</span>
            <button class="w-9 h-9 rounded-lg bg-slate-100 hover:bg-[#ffcc00] hover:text-slate-950 text-slate-700 flex items-center justify-center transition-all" id="copyLinkBtn" onclick="copyCurrentUrl()" title="Salin Tautan">
              <span class="material-symbols-outlined text-[18px]">link</span>
            </button>
            <a class="w-9 h-9 rounded-lg bg-slate-100 hover:bg-[#25D366] hover:text-white text-slate-700 flex items-center justify-center transition-all" href="https://api.whatsapp.com/send?text=<?= $encodedTitle ?>%20<?= $encodedUrl ?>" rel="noopener noreferrer" target="_blank" title="Bagikan ke WhatsApp">
              <span class="material-symbols-outlined text-[18px]">chat</span>
            </a>
            <a class="w-9 h-9 rounded-lg bg-slate-100 hover:bg-slate-900 hover:text-white text-slate-700 flex items-center justify-center transition-all" href="https://twitter.com/intent/tweet?text=<?= $encodedTitle ?>&url=<?= $encodedUrl ?>" rel="noopener noreferrer" target="_blank" title="Bagikan ke X">
              <span class="material-symbols-outlined text-[18px]">share</span>
            </a>
            <a class="w-9 h-9 rounded-lg bg-slate-100 hover:bg-[#1877F2] hover:text-white text-slate-700 flex items-center justify-center transition-all" href="https://www.facebook.com/sharer/sharer.php?u=<?= $encodedUrl ?>" rel="noopener noreferrer" target="_blank" title="Bagikan ke Facebook">
              <span class="material-symbols-outlined text-[18px]">thumb_up</span>
            </a>
          </div>
        </div>
      </header>

      <!-- Layout Grid 12 Kolom (8 Kolom Konten + 4 Kolom Sidebar) -->
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

        <!-- KOLOM UTAMA (8 Kolom) -->
        <article class="lg:col-span-8 flex flex-col gap-6">

          <!-- Hero Banner Prestasi Card -->
          <div class="overflow-hidden rounded-2xl bg-white border border-slate-200 shadow-sm">
            <div class="relative w-full aspect-[16/10] sm:aspect-[16/9] bg-slate-100">
              <?php if($cover): ?>
                <img alt="<?= esc($title) ?>" class="w-full h-full object-cover" src="<?= esc($cover) ?>">
              <?php else: ?>
                <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-slate-100 via-amber-50/30 to-slate-200 p-8">
                  <i class="fa-solid fa-trophy text-7xl text-amber-500/40"></i>
                </div>
              <?php endif; ?>
              <div class="absolute bottom-3 left-3 bg-slate-900/85 backdrop-blur-md text-white px-3 py-1.5 rounded-lg flex items-center gap-2 text-xs font-semibold">
                <span class="material-symbols-outlined text-[16px] text-[#ffcc00]">photo_camera</span>
                <span>Dokumentasi Prestasi Kemahasiswaan Polsri</span>
              </div>
            </div>
            <div class="p-4 bg-slate-50 text-slate-600 text-xs sm:text-sm italic flex items-start gap-2 border-t border-slate-100">
              <span class="material-symbols-outlined text-[18px] text-amber-600 shrink-0 not-italic mt-0.5">info</span>
              <span>Dokumentasi resmi penyerahan penghargaan dan piala kejuaraan mahasiswa Politeknik Negeri Sriwijaya. (Foto: Dok. Puspresnas &amp; Humas Polsri)</span>
            </div>
          </div>

          <!-- Isi Artikel Lengkap -->
          <div class="p-6 sm:p-8 rounded-2xl bg-white border border-slate-200 shadow-sm flex flex-col gap-6 text-slate-800">
            <!-- Lead Paragraph -->
            <?php if(!empty($excerpt)): ?>
              <p class="text-base sm:text-lg text-slate-900 leading-relaxed font-medium">
                <?= esc($excerpt) ?>
              </p>
            <?php endif; ?>

            <!-- Konten Lengkap -->
            <div class="prose max-w-none text-slate-700 text-sm sm:text-base leading-relaxed space-y-4">
              <?php if(empty($content)): ?>
                <p>
                  Prestasi membanggakan kembali diukir oleh mahasiswa Politeknik Negeri Sriwijaya (Polsri). Dalam ajang kompetisi tingkat <?= esc($cat) ?> yang mempertemukan delegasi perguruan tinggi terbaik dari berbagai wilayah, mahasiswa Polsri sukses menorehkan gelar juara.
                </p>
                <p>
                  Kompetisi ini menguji para peserta melalui serangkaian babak penilaian ketat, mencakup penguasaan materi, kreativitas pemecahan masalah, inovasi terapan, serta kemampuan presentasi dan advokasi di hadapan dewan juri kehormatan.
                </p>
              <?php else: ?>
                <?= sanitize_html($content) ?>
              <?php endif; ?>
            </div>

            <!-- Blockquote Inspiratif Mahasiswa -->
            <div class="relative p-6 rounded-2xl bg-amber-50/60 border border-amber-200/80 shadow-inner">
              <div class="flex items-start gap-4">
                <span class="material-symbols-outlined text-[36px] text-amber-500 shrink-0">format_quote</span>
                <div class="flex flex-col gap-1">
                  <blockquote class="text-sm sm:text-base text-slate-900 font-semibold italic leading-relaxed">
                    "Menjadi representasi generasi vokasi di ajang kejuaraan membuktikan bahwa mahasiswa politeknik tidak hanya kompeten dalam bidang keteknikan dan aplikasi teknologi, tetapi juga mampu berprestasi dan berdaya saing global."
                  </blockquote>
                  <figcaption class="text-xs font-bold text-amber-800 mt-2">
                    — Perwakilan Delegasi Mahasiswa Polsri
                  </figcaption>
                </div>
              </div>
            </div>

            <!-- Bagian: Apresiasi Direktur dan Pimpinan Polsri -->
            <div class="flex flex-col gap-2 pt-2 border-t border-slate-100">
              <h2 class="text-xl font-bold text-slate-900 flex items-center gap-2">
                <span class="w-2.5 h-6 rounded-full bg-[#006398] inline-block"></span>
                Apresiasi Pimpinan Polsri
              </h2>
              <p class="text-sm text-slate-600 leading-relaxed">
                Wakil Direktur Bidang Kemahasiswaan dan Alumni Polsri menyampaikan rasa bangga dan apresiasi setinggi-tingginya atas capaian gemilang ini. Sebagai wujud dukungan konkret, institusi memberikan penghargaan berupa rekognisi Satuan Kredit Kegiatan Mahasiswa (SKKM) maksimal, piagam apresiasi, serta beasiswa pembinaan prestasi.
              </p>
            </div>

            <!-- Tags & Kata Kunci -->
            <div class="pt-4 flex flex-wrap items-center gap-2 border-t border-slate-100">
              <span class="text-xs font-bold text-slate-500 flex items-center gap-1">
                <span class="material-symbols-outlined text-[16px] text-amber-600">tag</span> Kata Kunci:
              </span>
              <a class="px-3 py-1 rounded-lg bg-slate-100 hover:bg-[#ffcc00] hover:text-slate-950 text-slate-700 text-xs font-medium transition-colors" href="#">#PrestasiPolsri</a>
              <a class="px-3 py-1 rounded-lg bg-slate-100 hover:bg-[#ffcc00] hover:text-slate-950 text-slate-700 text-xs font-medium transition-colors" href="#">#MahasiswaBerprestasi</a>
              <a class="px-3 py-1 rounded-lg bg-slate-100 hover:bg-[#ffcc00] hover:text-slate-950 text-slate-700 text-xs font-medium transition-colors" href="#">#PolsriJuara</a>
              <a class="px-3 py-1 rounded-lg bg-slate-100 hover:bg-[#ffcc00] hover:text-slate-950 text-slate-700 text-xs font-medium transition-colors" href="#">#VokasiKuat</a>
            </div>
          </div>

          <!-- Banner Callout: Ajakan Lapor Prestasi -->
          <div class="p-6 rounded-2xl bg-gradient-to-r from-amber-50 to-amber-100 border border-amber-200 flex flex-col sm:flex-row items-center justify-between gap-4 shadow-sm">
            <div class="flex items-center gap-4">
              <div class="w-12 h-12 rounded-xl bg-[#ffcc00] text-slate-950 flex items-center justify-center shrink-0 shadow-sm">
                <span class="material-symbols-outlined text-[28px]">military_tech</span>
              </div>
              <div>
                <h4 class="text-base font-bold text-slate-900">Punya Prestasi Serupa?</h4>
                <p class="text-xs text-slate-600">Catatkan prestasimu di Sistem Informasi Prestasi Mahasiswa Polsri untuk klaim insentif dan SKKM.</p>
              </div>
            </div>
            <a class="shrink-0 px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold shadow-sm flex items-center gap-2 transition-all" href="#">
              <span>Ajukan Rekognisi</span>
              <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </a>
          </div>

        </article>

        <!-- SIDEBAR INFORMASI & PROFIL DELEGASI (4 Kolom) -->
        <aside class="lg:col-span-4 flex flex-col gap-6 sticky top-24">

          <!-- 1. Kartu Profil Mahasiswa / Tim Berprestasi -->
          <div class="p-6 rounded-2xl bg-white border border-slate-200 shadow-sm flex flex-col gap-4">
            <div class="flex items-center gap-2 pb-2 border-b border-slate-100">
              <span class="material-symbols-outlined text-amber-600 text-[22px]">badge</span>
              <h3 class="text-base font-bold text-slate-900">Profil Peraih Prestasi</h3>
            </div>
            <div class="flex items-center gap-3 p-3 rounded-xl bg-slate-50 border border-slate-100">
              <div class="w-12 h-12 rounded-full bg-[#ffcc00]/40 p-0.5 overflow-hidden shrink-0 flex items-center justify-center text-slate-900 font-extrabold text-base">
                PL
              </div>
              <div class="flex flex-col min-w-0">
                <span class="text-sm font-bold text-slate-900 truncate">Delegasi Mahasiswa Polsri</span>
                <span class="text-xs text-slate-500">NIM: 06223080xxxx</span>
                <span class="text-xs text-amber-700 font-bold mt-0.5">Politeknik Negeri Sriwijaya</span>
              </div>
            </div>
            <div class="flex flex-col gap-1.5 text-xs">
              <div class="flex justify-between py-1.5 border-b border-slate-100">
                <span class="text-slate-500">Kategori Lomba</span>
                <span class="font-semibold text-slate-900 text-right"><?= esc($cat) ?></span>
              </div>
              <div class="flex justify-between py-1.5 bg-amber-50 px-2 rounded-lg">
                <span class="text-slate-600 font-medium">Predikat</span>
                <span class="font-bold text-amber-800 text-right">Juara Terverifikasi</span>
              </div>
              <div class="flex justify-between py-1.5 border-b border-slate-100">
                <span class="text-slate-500">Dosen Pembimbing</span>
                <span class="font-semibold text-slate-900 text-right">Tim Pembina Kemahasiswaan</span>
              </div>
              <div class="flex justify-between py-1.5">
                <span class="text-slate-500">Status SKKM</span>
                <span class="inline-flex items-center gap-1 font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full text-[11px]">
                  <span class="material-symbols-outlined text-[14px]">check_circle</span> Disetujui (15 Poin)
                </span>
              </div>
            </div>
          </div>

          <!-- 2. Kartu Ringkasan Kompetisi -->
          <div class="p-6 rounded-2xl bg-white border border-slate-200 shadow-sm flex flex-col gap-4">
            <div class="flex items-center gap-2 pb-2 border-b border-slate-100">
              <span class="material-symbols-outlined text-[#006398] text-[22px]">trophy</span>
              <h3 class="text-base font-bold text-slate-900">Ringkasan Kompetisi</h3>
            </div>
            <div class="space-y-3 text-xs">
              <div class="flex flex-col gap-0.5">
                <span class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Ajang Resmi</span>
                <p class="font-semibold text-slate-900"><?= esc($title) ?></p>
              </div>
              <div class="flex flex-col gap-0.5">
                <span class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Tingkat Penyelenggaraan</span>
                <div class="flex items-center gap-2">
                  <span class="px-2 py-0.5 rounded bg-sky-100 text-sky-800 font-bold text-[11px]"><?= esc($cat) ?></span>
                  <span class="text-slate-500 text-[11px]">Afiliasi Puspresnas</span>
                </div>
              </div>
              <div class="flex flex-col gap-0.5">
                <span class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Tanggal &amp; Periode</span>
                <div class="flex items-center gap-1.5 text-slate-800 font-medium">
                  <span class="material-symbols-outlined text-[16px] text-slate-400">event</span>
                  <span><?= esc($date) ?></span>
                </div>
              </div>
            </div>

            <!-- Tombol Download Sertifikat Resmi -->
            <div class="pt-2 border-t border-slate-100">
              <button class="w-full h-11 px-4 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold text-xs flex items-center justify-center gap-2 transition-all" onclick="handleDownloadMock()">
                <span class="material-symbols-outlined text-amber-600 text-[20px]">download</span>
                <span>Unduh Salinan Sertifikat (PDF)</span>
              </button>
              <p class="text-[11px] text-slate-400 text-center mt-2">Berkas divalidasi stempel digital Kemahasiswaan Polsri.</p>
            </div>
          </div>

          <!-- 3. Widget Prestasi Terkait Lainnya -->
          <div class="p-6 rounded-2xl bg-white border border-slate-200 shadow-sm flex flex-col gap-4">
            <div class="flex items-center justify-between pb-2 border-b border-slate-100">
              <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-amber-500 text-[22px]">workspace_premium</span>
                <h3 class="text-base font-bold text-slate-900">Prestasi Terkait</h3>
              </div>
              <a class="text-xs text-amber-600 font-bold hover:underline" href="<?= base_url('prestasi') ?>">Lihat Semua</a>
            </div>

            <div class="flex flex-col gap-3">
              <?php foreach($relatedItems as $rel): 
                $rSlug = $rel['slug'] ?? $rel['id'] ?? '';
                $rHref = base_url('prestasi/' . $rSlug);
                $rCat  = $rel['category'] ?? 'Nasional';
                $rDate = $fmtDate($rel['event_date'] ?? $rel['created_at'] ?? '');
              ?>
              <a class="group flex items-start gap-3 p-2 rounded-xl hover:bg-slate-50 transition-colors" href="<?= esc($rHref) ?>">
                <div class="w-16 h-16 rounded-xl overflow-hidden bg-slate-100 shrink-0 border border-slate-200 flex items-center justify-center">
                  <?php if(!empty($rel['cover_image'])): ?>
                    <img alt="<?= esc($rel['title']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-200" src="<?= esc($asset($rel['cover_image'])) ?>">
                  <?php else: ?>
                    <i class="fa-solid fa-trophy text-amber-500/50 text-xl group-hover:scale-110 transition-transform"></i>
                  <?php endif; ?>
                </div>
                <div class="flex flex-col min-w-0">
                  <span class="inline-flex self-start px-2 py-0.5 rounded bg-amber-50 text-amber-700 text-[10px] font-bold uppercase mb-1">
                    <?= esc($rCat) ?>
                  </span>
                  <h4 class="text-xs font-bold text-slate-800 group-hover:text-amber-600 transition-colors line-clamp-2 leading-snug">
                    <?= esc($rel['title']) ?>
                  </h4>
                  <span class="text-[11px] text-slate-400 mt-1"><?= esc($rDate) ?></span>
                </div>
              </a>
              <?php endforeach; ?>
            </div>
          </div>

        </aside>

      </div>
    </div>
  </div>
</main>

<script>
  function copyCurrentUrl() {
    const url = window.location.href;
    navigator.clipboard.writeText(url).then(() => {
      const btn = document.getElementById('copyLinkBtn');
      const originalHTML = btn.innerHTML;
      btn.innerHTML = '<span class="material-symbols-outlined text-[18px] text-emerald-600">check</span>';
      setTimeout(() => {
        btn.innerHTML = originalHTML;
      }, 2000);
    }).catch(() => {
      alert('Tautan prestasi berhasil disalin!');
    });
  }

  function handleDownloadMock() {
    alert('Mengunduh Salinan Dokumen SK & Sertifikat Puspresnas Polsri: SERTIFIKAT_PRESTASI_POLSRI.pdf');
  }
</script>

<?= $this->endSection() ?>
