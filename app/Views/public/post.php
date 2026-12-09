<?= $this->extend('layout/main') ?>

<?= $this->section('head') ?>
<!-- Material Symbols Outlined -->
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
<style>
  .material-symbols-outlined {
    font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
    vertical-align: middle;
  }
  .prose img {
    border-radius: 1rem;
    margin: 1.5rem 0;
  }
  .prose p {
    margin-bottom: 1rem;
    line-height: 1.8;
  }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php
$asset = function (string $path): string {
    return resolve_media_url($path);
};

$fmtDate = function($ts){
    if(empty($ts)) return '';
    $months = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    $t = strtotime((string)$ts);
    if (!$t) return '';
    $d = date('d', $t);
    $m = $months[(int)date('m', $t)] ?? date('M', $t);
    $y = date('Y', $t);
    return "$d $m $y";
};

// Estimasi waktu baca
$readMinutes = function ($html) {
    $text = trim(strip_tags($html ?? ''));
    $words = max(1, str_word_count($text));
    return max(1, (int)ceil($words / 200));
};

$title    = format_title_case($post['title'] ?? 'Dokumentasi & Berita Kemahasiswaan');
$slug     = $post['slug'] ?? '';
$cover    = !empty($post['cover_image']) ? $asset($post['cover_image']) : '';
$date     = $fmtDate($post['published_at'] ?? $post['created_at'] ?? '') ?: '-';
$catName  = $post['category_name'] ?? 'Dokumentasi Kegiatan';
$catSlug  = $post['category_slug'] ?? 'organisasi-kegiatan';
$author   = !empty($post['author_name']) ? $post['author_name'] : 'Humas & Kemahasiswaan Polsri';
$views    = number_format((int) ($post['views'] ?? 0), 0, ',', '.');
$excerpt  = safe_excerpt($post['excerpt'] ?? '', $post['content'] ?? '', '');
$content  = $post['content'] ?? '';
$readTime = $readMinutes($content);

// Cek apakah terkait organisasi untuk navigasi kembali yang cerdas
$isOrmawa = (
    str_contains(strtolower($slug), 'ormawa') ||
    str_contains(strtolower($slug), 'lkmm') ||
    str_contains(strtolower($slug), 'kalender') ||
    str_contains(strtolower($catSlug), 'organisasi') ||
    str_contains(strtolower($catName), 'organisasi')
);

$backUrl   = $isOrmawa ? base_url('organisasi') : base_url('/');
$backLabel = $isOrmawa ? 'Kembali ke Organisasi Mahasiswa' : 'Kembali ke Beranda';

$currentUrl   = current_url();
$encodedUrl   = urlencode($currentUrl);
$encodedTitle = urlencode($title);

// Fallback berita / dokumentasi terkait
$relatedItems = !empty($recent) ? $recent : [
    [
        'title'        => 'Pelantikan Serentak Pengurus Ormawa Polsri Periode 2026/2027',
        'slug'         => 'pelantikan-serentak-pengurus-ormawa-2026',
        'published_at' => '2026-03-04 09:00:00',
        'cover_image'  => 'https://images.unsplash.com/photo-1523580494863-6f3031224c94?auto=format&fit=crop&w=600&q=80',
        'category_name'=> 'Organisasi',
    ],
    [
        'title'        => 'Latihan Keterampilan Manajemen Mahasiswa (LKMM-TM) 2026',
        'slug'         => 'lkmm-tm-polsri-2026',
        'published_at' => '2026-02-28 10:00:00',
        'cover_image'  => 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=600&q=80',
        'category_name'=> 'Pelatihan',
    ],
    [
        'title'        => 'Sinkronisasi Kalender Kerja & Evaluasi Anggaran Ormawa',
        'slug'         => 'sinkronisasi-kalender-kerja-ormawa-2026',
        'published_at' => '2026-02-15 14:00:00',
        'cover_image'  => 'https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=600&q=80',
        'category_name'=> 'Koordinasi',
    ],
];
?>

<div class="w-full bg-[#faf8ff] min-h-[calc(100vh-80px)] text-[#131b2e]">
  <div class="flex flex-col w-full">

    <!-- Navigasi Breadcrumbs & Kembali -->
    <div class="w-full bg-white shadow-sm border-b border-slate-200">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3.5 flex flex-col md:flex-row md:items-center justify-between gap-3">
        <nav aria-label="Breadcrumb" class="flex items-center flex-wrap gap-2 text-slate-600 text-xs sm:text-sm">
          <a class="hover:text-amber-700 transition-colors flex items-center gap-1 min-h-[44px]" href="<?= base_url() ?>">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">home</span>
            <span>Beranda</span>
          </a>
          <span class="material-symbols-outlined text-[14px] text-slate-500" aria-hidden="true">chevron_right</span>
          <?php if ($isOrmawa): ?>
            <a class="hover:text-amber-700 transition-colors min-h-[44px] inline-flex items-center" href="<?= base_url('organisasi') ?>">Organisasi Mahasiswa</a>
          <?php else: ?>
            <a class="hover:text-amber-700 transition-colors min-h-[44px] inline-flex items-center" href="<?= base_url('/?category=' . esc($catSlug)) ?>"><?= esc($catName) ?></a>
          <?php endif; ?>
          <span class="material-symbols-outlined text-[14px] text-slate-500" aria-hidden="true">chevron_right</span>
          <span class="text-slate-900 font-semibold truncate max-w-xs md:max-w-md"><?= esc($title) ?></span>
        </nav>
        <a class="inline-flex items-center gap-2 self-start md:self-auto min-h-[44px] px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-900 hover:text-white text-slate-800 font-bold text-xs transition-all shadow-sm" href="<?= esc($backUrl) ?>">
          <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
          <span><?= esc($backLabel) ?></span>
        </a>
      </div>
    </div>

    <!-- Main Container -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-12 w-full">

      <!-- Header Artikel & Metadata Section -->
      <header class="mb-8">
        <!-- Tag Kategori & Badge Status -->
        <div class="flex flex-wrap items-center gap-2 mb-4">
          <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#005BAC] text-white text-xs font-extrabold uppercase tracking-wider shadow-sm">
            <span class="material-symbols-outlined text-[15px]"><?= $isOrmawa ? 'groups' : 'feed' ?></span>
            <?= esc($catName) ?>
          </span>
          <span class="inline-flex items-center px-3 py-1 rounded-full bg-slate-900 text-white text-xs font-extrabold uppercase tracking-wider">
            Dokumentasi &amp; Warta
          </span>
          <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-slate-100 text-slate-800 text-xs font-bold border border-slate-200">
            <span class="material-symbols-outlined text-[15px] text-[#005BAC]">verified</span>
            Terverifikasi Kemahasiswaan Polsri
          </span>
        </div>

        <!-- Judul Artikel -->
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight text-slate-900 mb-4 leading-tight max-w-5xl break-words">
          <?= esc($title) ?>
        </h1>

        <!-- Meta Data Bar & Social Share Bar -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 p-4 rounded-2xl bg-white border border-slate-200 shadow-sm">
          <div class="flex flex-wrap items-center gap-y-2 gap-x-6 text-slate-600 text-xs sm:text-sm">
            <div class="flex items-center gap-1.5">
              <span class="material-symbols-outlined text-[#005BAC] text-[18px]" aria-hidden="true">calendar_today</span>
              <span class="font-medium text-slate-800"><?= esc($date) ?></span>
            </div>
            <div class="flex items-center gap-1.5">
              <span class="material-symbols-outlined text-[#005BAC] text-[18px]" aria-hidden="true">account_balance</span>
              <span>Rilis: <strong class="text-slate-900 font-semibold"><?= esc($author) ?></strong></span>
            </div>
            <div class="flex items-center gap-1.5">
              <span class="material-symbols-outlined text-[#005BAC] text-[18px]" aria-hidden="true">visibility</span>
              <span><?= esc($views) ?>x dibaca</span>
            </div>
            <div class="flex items-center gap-1.5">
              <span class="material-symbols-outlined text-[#005BAC] text-[18px]" aria-hidden="true">schedule</span>
              <span><?= esc($readTime) ?> menit baca</span>
            </div>
          </div>

          <!-- Tombol Bagikan -->
          <div class="flex items-center gap-2">
            <span class="text-xs text-slate-600 uppercase font-bold tracking-wider mr-1">Bagikan:</span>
            <button type="button" aria-label="Salin tautan artikel" class="w-11 h-11 rounded-xl bg-slate-100 hover:bg-slate-900 hover:text-white text-slate-700 flex items-center justify-center transition-all shadow-sm" id="copyLinkBtn" onclick="copyCurrentUrl()" title="Salin Tautan">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">link</span>
            </button>
            <a aria-label="Bagikan artikel ke WhatsApp" class="w-11 h-11 rounded-xl bg-slate-100 hover:bg-slate-900 hover:text-white text-slate-700 flex items-center justify-center transition-all shadow-sm" href="https://api.whatsapp.com/send?text=<?= $encodedTitle ?>%20<?= $encodedUrl ?>" rel="noopener noreferrer" target="_blank" title="Bagikan ke WhatsApp">
              <i class="fa-brands fa-whatsapp text-sm" aria-hidden="true"></i>
            </a>
            <a aria-label="Bagikan artikel ke X" class="w-11 h-11 rounded-xl bg-slate-100 hover:bg-slate-900 hover:text-white text-slate-700 flex items-center justify-center transition-all shadow-sm" href="https://twitter.com/intent/tweet?text=<?= $encodedTitle ?>&url=<?= $encodedUrl ?>" rel="noopener noreferrer" target="_blank" title="Bagikan ke X">
              <i class="fa-brands fa-x-twitter text-sm" aria-hidden="true"></i>
            </a>
            <a aria-label="Bagikan artikel ke Facebook" class="w-11 h-11 rounded-xl bg-slate-100 hover:bg-slate-900 hover:text-white text-slate-700 flex items-center justify-center transition-all shadow-sm" href="https://www.facebook.com/sharer/sharer.php?u=<?= $encodedUrl ?>" rel="noopener noreferrer" target="_blank" title="Bagikan ke Facebook">
              <i class="fa-brands fa-facebook-f text-sm" aria-hidden="true"></i>
            </a>
          </div>
        </div>
      </header>

      <!-- Layout Grid 12 Kolom (8 Kolom Konten + 4 Kolom Sidebar) -->
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

        <!-- KOLOM UTAMA (8 Kolom) -->
        <article class="lg:col-span-8 flex flex-col gap-6">

          <!-- Hero Cover Banner Card -->
          <div class="overflow-hidden rounded-3xl bg-white border border-slate-200 shadow-sm">
            <div class="relative w-full aspect-[16/10] sm:aspect-[16/9] bg-slate-100">
              <?php if($cover !== ''): ?>
                <img alt="<?= esc($title) ?>" width="960" height="540" decoding="async" class="w-full h-full object-cover" src="<?= esc($cover) ?>">
              <?php else: ?>
                <div class="w-full h-full flex flex-col items-center justify-center bg-slate-100 p-8 text-center">
                  <div class="w-20 h-20 rounded-2xl bg-white border border-slate-200 flex items-center justify-center mb-3 shadow-sm">
                    <span class="material-symbols-outlined text-[44px] text-[#005BAC]" aria-hidden="true"><?= $isOrmawa ? 'groups' : 'newspaper' ?></span>
                  </div>
                  <span class="text-sm font-extrabold text-slate-800">DOKUMENTASI RESMI POLSRI</span>
                  <span class="text-xs text-slate-600 mt-1">Layanan Informasi &amp; Kemahasiswaan Terpadu</span>
                </div>
              <?php endif; ?>
              
              <div class="absolute bottom-3 left-3 bg-slate-900/85 backdrop-blur-sm text-white font-extrabold text-[11px] uppercase tracking-wider px-3.5 py-1.5 rounded-full shadow-md flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[15px]">photo_camera</span>
                <span>Dokumentasi Kegiatan</span>
              </div>
            </div>
          </div>

          <!-- Isi Konten Artikel -->
          <div class="p-6 sm:p-10 rounded-3xl bg-white border border-slate-200 shadow-sm flex flex-col gap-6">

            <!-- Ringkasan Singkat / Lead Excerpt -->
            <?php if (!empty($excerpt)): ?>
              <div class="p-5 rounded-2xl bg-slate-50 border-l-4 border-[#005BAC] border-t border-r border-b border-slate-200">
                <p class="text-sm sm:text-base text-slate-800 font-semibold leading-relaxed">
                  <?= esc($excerpt) ?>
                </p>
              </div>
            <?php endif; ?>

            <!-- Paragraf Lengkap Artikel -->
            <div class="prose max-w-none text-slate-700 leading-relaxed text-sm sm:text-base space-y-4">
              <?php if (mb_strlen(trim(strip_tags((string) $content)), 'UTF-8') >= 15): ?>
                <?= $content ?>
              <?php elseif (!empty($content)): ?>
                <?= $content ?>
                <p class="text-slate-600">Dokumentasi resmi mengenai informasi ini dihimpun oleh Bagian Kemahasiswaan Politeknik Negeri Sriwijaya.</p>
              <?php else: ?>
                <p>Dokumentasi resmi mengenai kegiatan ini telah dihimpun dan diverifikasi oleh Bagian Kemahasiswaan Politeknik Negeri Sriwijaya.</p>
              <?php endif; ?>
            </div>

            <!-- Blockquote Inspiratif -->
            <div class="p-5 sm:p-6 rounded-2xl bg-slate-50 border border-slate-200">
              <div class="flex items-start gap-3.5">
                <span class="material-symbols-outlined text-[#005BAC] text-[36px] shrink-0 leading-none">format_quote</span>
                <div class="flex flex-col gap-1">
                  <blockquote class="text-sm sm:text-base text-slate-900 font-semibold italic leading-relaxed">
                    "Sinergi dan partisipasi aktif mahasiswa dalam wadah organisasi serta kegiatan keilmuan merupakan fondasi utama terwujudnya insan vokasi yang unggul, berintegritas, dan siap memimpin masa depan."
                  </blockquote>
                  <figcaption class="text-xs font-bold text-[#005BAC] mt-2">
                    — Bagian Kemahasiswaan &amp; Alumni Polsri
                  </figcaption>
                </div>
              </div>
            </div>

            <!-- Tags & Kata Kunci -->
            <div class="pt-4 flex flex-wrap items-center gap-2 border-t border-slate-100">
              <span class="text-xs font-bold text-slate-500 flex items-center gap-1">
                <span class="material-symbols-outlined text-[16px] text-[#005BAC]">tag</span> Kata Kunci:
              </span>
              <a class="px-3 py-1 rounded-lg bg-slate-100 hover:bg-slate-900 hover:text-white text-slate-700 text-xs font-medium transition-colors" href="#">#Polsri</a>
              <a class="px-3 py-1 rounded-lg bg-slate-100 hover:bg-slate-900 hover:text-white text-slate-700 text-xs font-medium transition-colors" href="#">#Kemahasiswaan</a>
              <a class="px-3 py-1 rounded-lg bg-slate-100 hover:bg-slate-900 hover:text-white text-slate-700 text-xs font-medium transition-colors" href="#">#OrmawaPolsri</a>
              <a class="px-3 py-1 rounded-lg bg-slate-100 hover:bg-slate-900 hover:text-white text-slate-700 text-xs font-medium transition-colors" href="#">#VokasiJuara</a>
            </div>
          </div>

          <!-- Banner Callout: Ajakan Liputan / Publikasi -->
          <div class="p-6 rounded-3xl bg-slate-100 border border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-4 shadow-sm">
            <div class="flex items-center gap-4">
              <div class="w-12 h-12 rounded-2xl bg-[#005BAC] text-white flex items-center justify-center shrink-0 shadow-sm">
                <span class="material-symbols-outlined text-[28px]">campaign</span>
              </div>
              <div>
                <h2 class="text-base font-bold text-slate-900">Punya Dokumentasi atau Rilis Berita?</h2>
                <p class="text-xs text-slate-600">Publikasikan kegiatan ormawa atau prestasi jurusanmu melalui portal resmi Kemahasiswaan Polsri.</p>
              </div>
            </div>
            <a class="shrink-0 min-h-[44px] px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold shadow-sm flex items-center gap-2 transition-all" href="<?= base_url('program') ?>">
              <span>Kirim Rilis</span>
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
            </a>
          </div>

        </article>

        <!-- SIDEBAR INFORMASI (4 Kolom Sticky) -->
        <aside class="lg:col-span-4 flex flex-col gap-6 sticky top-24">

          <!-- 1. Kartu Informasi Publikasi -->
          <div class="p-6 rounded-3xl bg-white border border-slate-200 shadow-sm flex flex-col gap-4">
            <div class="flex items-center gap-2 pb-2 border-b border-slate-100">
              <span class="material-symbols-outlined text-[#005BAC] text-[22px]" aria-hidden="true">info</span>
              <h2 class="text-base font-bold text-slate-900">Informasi Publikasi</h2>
            </div>
            
            <div class="flex items-center gap-3 p-3 rounded-2xl bg-slate-50 border border-slate-100">
              <div class="w-11 h-11 rounded-xl bg-white p-1 border border-slate-200 shrink-0 flex items-center justify-center">
                <img src="<?= base_url('img/logo-polsri.png') ?>" alt="Logo Politeknik Negeri Sriwijaya" width="32" height="32" loading="lazy" decoding="async" class="w-8 h-8 object-contain">
              </div>
              <div class="flex flex-col min-w-0">
                <span class="text-sm font-bold text-slate-900 truncate">Kemahasiswaan Polsri</span>
                <span class="text-xs text-slate-600">Penerbit Dokumen Resmi</span>
              </div>
            </div>

            <div class="flex flex-col gap-2 text-xs">
              <div class="flex justify-between py-1.5 border-b border-slate-100">
                <span class="text-slate-600">Kategori</span>
                <span class="font-semibold text-slate-900 text-right"><?= esc($catName) ?></span>
              </div>
              <div class="flex justify-between py-1.5 border-b border-slate-100">
                <span class="text-slate-600">Tanggal Rilis</span>
                <span class="font-semibold text-slate-900 text-right"><?= esc($date) ?></span>
              </div>
              <div class="flex justify-between py-1.5 bg-slate-100 px-2.5 rounded-xl">
                <span class="text-slate-700 font-medium">Status Dokumen</span>
                <span class="font-bold text-slate-900 text-right">Terpublikasi Resmi</span>
              </div>
              <div class="flex justify-between py-1.5">
                <span class="text-slate-600">Akses Pembaca</span>
                <span class="inline-flex items-center gap-1 font-bold text-slate-800 bg-slate-100 px-2 py-0.5 rounded-full text-[11px]">
                  <span class="material-symbols-outlined text-[14px] text-[#005BAC]" aria-hidden="true">public</span> Terbuka Umum
                </span>
              </div>
            </div>
          </div>

          <!-- 2. Kartu Dokumentasi & Berita Terkait Lainnya -->
          <div class="p-6 rounded-3xl bg-white border border-slate-200 shadow-sm flex flex-col gap-4">
            <div class="flex items-center justify-between pb-2 border-b border-slate-100">
              <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-[#005BAC] text-[22px]" aria-hidden="true">article</span>
                <h2 class="text-base font-bold text-slate-900">Dokumentasi Terkait</h2>
              </div>
              <a class="text-xs text-[#005BAC] font-bold hover:underline" href="<?= base_url('organisasi') ?>">Lihat Semua</a>
            </div>

            <div class="flex flex-col gap-3">
              <?php foreach($relatedItems as $rel): 
                $rSlug = $rel['slug'] ?? '';
                if ($rSlug === $slug) continue;
                $rHref = base_url('post/' . $rSlug);
                $rTitle= format_title_case($rel['title'] ?? '');
                $rCat  = $rel['category_name'] ?? 'Dokumentasi';
                $rDate = $fmtDate($rel['published_at'] ?? $rel['created_at'] ?? '');
                $rCover= !empty($rel['cover_image']) ? $asset($rel['cover_image']) : '';
              ?>
              <a class="group flex items-start gap-3 p-2 rounded-2xl hover:bg-slate-50 transition-colors" href="<?= esc($rHref) ?>">
                <div class="w-16 h-16 rounded-xl overflow-hidden bg-slate-100 shrink-0 border border-slate-200 flex items-center justify-center">
                  <?php if($rCover !== ''): ?>
                    <img alt="<?= esc($rTitle) ?>" width="64" height="64" loading="lazy" decoding="async" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-200" src="<?= esc($rCover) ?>">
                  <?php else: ?>
                    <span class="material-symbols-outlined text-slate-500 text-2xl group-hover:scale-110 transition-transform" aria-hidden="true">newspaper</span>
                  <?php endif; ?>
                </div>
                <div class="flex flex-col min-w-0">
                  <span class="inline-flex self-start px-2 py-0.5 rounded bg-slate-100 text-slate-700 text-[10px] font-bold uppercase mb-1">
                    <?= esc($rCat) ?>
                  </span>
                  <h3 class="text-xs font-bold text-slate-800 group-hover:text-[#005BAC] transition-colors line-clamp-2 leading-snug">
                    <?= esc($rTitle) ?>
                  </h3>
                  <span class="text-[11px] text-slate-600 mt-1"><?= esc($rDate) ?></span>
                </div>
              </a>
              <?php endforeach; ?>
            </div>
          </div>

          <!-- 3. Tautan Cepat Layanan -->
          <div class="p-6 rounded-3xl bg-slate-900 text-white shadow-lg flex flex-col gap-3">
            <h2 class="text-sm font-bold text-white uppercase tracking-wider">Akses Cepat Layanan</h2>
            <p class="text-xs text-slate-300 leading-relaxed">
              Jelajahi informasi kemahasiswaan lainnya di portal resmi Polsri.
            </p>
            <div class="flex flex-col gap-2 mt-1">
              <a href="<?= base_url('organisasi') ?>" class="inline-flex items-center justify-between min-h-[44px] p-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-xs font-semibold text-slate-200 transition">
                <span>Direktori Ormawa &amp; UKM</span>
                <span class="material-symbols-outlined text-[16px] text-slate-300" aria-hidden="true">arrow_forward</span>
              </a>
              <a href="<?= base_url('prestasi') ?>" class="inline-flex items-center justify-between min-h-[44px] p-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-xs font-semibold text-slate-200 transition">
                <span>Daftar Prestasi Mahasiswa</span>
                <span class="material-symbols-outlined text-[16px] text-slate-300" aria-hidden="true">arrow_forward</span>
              </a>
              <a href="<?= base_url('download') ?>" class="inline-flex items-center justify-between min-h-[44px] p-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-xs font-semibold text-slate-200 transition">
                <span>Arsip &amp; Formulir SK</span>
                <span class="material-symbols-outlined text-[16px] text-slate-300" aria-hidden="true">arrow_forward</span>
              </a>
            </div>
          </div>

        </aside>

      </div>
    </div>
  </div>
</div>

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
      alert('Tautan artikel berhasil disalin!');
    });
  }
</script>

<?= $this->endSection() ?>
