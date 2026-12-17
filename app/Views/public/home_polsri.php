<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<?= $this->section('head') ?>
<!-- Swiper CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<?= $this->endSection() ?>

<?php
/* ==========================================================
   HELPERS ASSET & IMAGE
========================================================== */
$asset = function (string $path): string {
    return resolve_media_url($path);
};

$logoUrl   = $asset('img/logo-polsri.png') ?: base_url('img/logo-polsri.png');
$urlTracer = $urlTracer ?? 'https://uptpkk.polsri.ac.id/tracer/';
$urlIka    = $urlIka    ?? 'https://ika.polsri.ac.id';

$ph16x9 = 'data:image/svg+xml;utf8,' . rawurlencode(
    '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1600 900">
        <rect width="1600" height="900" fill="#f1f5f9"/>
        <text x="800" y="450" text-anchor="middle" fill="#64748b" font-size="28" font-family="Arial">Polsri Layanan Kemahasiswaan</text>
    </svg>'
);

$imgTag = function (?string $srcPath, string $alt, string $class = 'w-full h-full object-cover', bool $lazy = true)
use ($asset, $ph16x9): string {
    $src  = $srcPath ? $asset($srcPath) : '';
    $real = $src !== '' ? esc($src, 'attr') : $ph16x9;
    $loadingAttr = $lazy ? ' loading="lazy"' : ' fetchpriority="high"';
    return '<img class="' . $class . '" src="' . $real . '" alt="' . esc($alt, 'attr') . '" width="800" height="450"' . $loadingAttr . ' decoding="async">';
};

/* ==========================================================
   CONTENT HELPERS
========================================================== */
$linkFor = function (array $row): string {
    if (!empty($row['slug'])) return base_url('post/' . $row['slug']);
    if (!empty($row['id']))   return base_url('post/' . $row['id']);
    if (!empty($row['url']))  return (string) $row['url'];
    return '#';
};

$fmtDate = function ($ts): string {
    if (empty($ts)) return '';
    $t = strtotime((string) $ts);
    if ($t === false) return '';
    return date('d M Y', $t);
};

$normalize = function (array $r) use ($linkFor): array {
    $rawTitle   = $r['title'] ?? ($r['name'] ?? 'Untitled');
    $rawExcerpt = $r['excerpt'] ?? ($r['summary'] ?? '');
    $rawContent = $r['content'] ?? '';
    $row = [
        'slug'          => $r['slug'] ?? null,
        'id'            => $r['id'] ?? null,
        'url'           => $r['url'] ?? null,
        'title'         => format_title_case($rawTitle),
        'excerpt'       => safe_excerpt($rawExcerpt, $rawContent, 'Informasi dan pengumuman resmi dari Layanan Kemahasiswaan Politeknik Negeri Sriwijaya.'),
        'cover_image'   => $r['cover_image'] ?? ($r['image'] ?? ''),
        'category_name' => $r['category_name'] ?? ($r['category'] ?? ''),
        'category_slug' => $r['category_slug'] ?? ($r['category'] ?? ''),
        'published_at'  => $r['published_at'] ?? ($r['created_at'] ?? null),
        'views'         => (int) ($r['views'] ?? 0),
        'author_name'   => $r['author_name'] ?? ($r['author'] ?? ''),
        'link'          => $r['link'] ?? null,
        'image'         => $r['image'] ?? null,
    ];
    $row['href'] = $linkFor($row);
    return $row;
};

/* ==========================================================
   DATA SOURCES & NORMALIZE
========================================================== */
$postsRaw     = (array) ($posts ?? []);
$featuredRaw  = (array) ($featured ?? []);
$carouselRaw  = (array) ($carousel ?? []);
$heroSlidesRaw = (array) ($heroSlides ?? []);

$slidesRaw = [];
if (!empty($heroSlidesRaw))        $slidesRaw = $heroSlidesRaw;
elseif (!empty($featuredRaw))       $slidesRaw = $featuredRaw;
elseif (!empty($carouselRaw))       $slidesRaw = $carouselRaw;
elseif (!empty($postsRaw))          $slidesRaw = array_slice($postsRaw, 0, 8);

$posts     = array_map($normalize, $postsRaw);
$featured  = array_map($normalize, $featuredRaw);
$dynSlides = array_map($normalize, $slidesRaw);

$welcomeSlide = [
    'slug'          => '',
    'id'            => null,
    'url'           => base_url('layanan'),
    'href'          => base_url('layanan'),
    'title'         => 'Selamat Datang di Portal Kemahasiswaan Polsri',
    'excerpt'       => 'Pusat informasi dan layanan terpadu mahasiswa Politeknik Negeri Sriwijaya: beasiswa, organisasi mahasiswa (Ormawa), prestasi, agenda kampus, serta arsip dokumen resmi.',
    'cover_image'   => 'images/polsri-hero.jpeg',
    'category_name' => 'Portal Resmi',
    'category_slug' => 'welcome',
    'badge_label'   => 'Selamat Datang',
    'card_badge'    => 'Polsri 2026',
    'date_label'    => 'Kampus Palembang',
    'cta_label'     => 'Jelajahi Layanan',
    'published_at'  => null,
    'views'         => 0,
    'author_name'   => 'Kemahasiswaan Polsri',
    'link'          => null,
    'image'         => null,
    'is_welcome'    => true,
];

// Slide pertama selalu Welcome Web permanen, diikuti maksimal 4 sorotan terbaru
$slides = array_merge([$welcomeSlide], array_slice($dynSlides, 0, 4));

$hero           = $slides[0];
$heroHref       = $hero['href'];
$heroTitle      = $hero['title'];
$heroExcerpt    = $hero['excerpt'];
$heroCatName    = $hero['category_name'];
$heroBadgeLabel = $hero['badge_label'];
$heroCtaLabel   = $hero['cta_label'];

/* Latest Posts: normalisasi berita terbaru untuk grid di bawah */
$latestPosts = array_map($normalize, (array) ($latestPosts ?? $postsRaw));
?>

<!-- BEGIN: MainContent (Hero Section) -->
<div class="relative flex-1 flex flex-col justify-center overflow-hidden py-10 lg:py-16 bg-white">
  <!-- Large Graphic Text Watermark in Background -->
  <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full text-center pointer-events-none -z-10 select-none overflow-hidden" aria-hidden="true">
    <span class="inline-block lux-float-slow text-[12vw] font-black uppercase tracking-widest bg-watermark-text opacity-40 leading-none">
      POLSRI
    </span>
  </div>

  <!-- Hero Content Container -->
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
      
      <!-- Left Column: Headline and Achievement Details -->
      <div class="flex flex-col items-start z-10 lg:col-span-6 min-w-0">
        <!-- Category & Achievement Badges -->
        <div class="flex flex-wrap items-center gap-2.5 mb-5" data-lux-hero style="--lux-delay: 40ms;">
          <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold tracking-wider uppercase bg-amber-50 border border-amber-300 text-amber-800 shadow-sm">
            <span class="w-2 h-2 rounded-full bg-amber-500 animate-ping" aria-hidden="true"></span>
            <span id="hero-badge-label"><?= esc($heroBadgeLabel) ?></span>
          </span>
          <span id="hero-cat-label" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 border border-slate-200 text-slate-700">
            <?= esc(!empty($heroCatName) ? $heroCatName : 'Polsri 2026') ?>
          </span>
        </div>

        <!-- Main Hero Title -->
        <h1 class="hero-text-transition text-3xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-[1.1] text-slate-900 mb-3 break-words w-full" id="hero-main-title" data-lux-hero style="--lux-delay: 130ms;">
          <?= esc($heroTitle) ?>
        </h1>

        <!-- Subtitle / Recognition Summary -->
        <p class="hero-text-transition text-base sm:text-lg text-slate-600 font-normal leading-relaxed max-w-2xl mt-3 mb-8" id="hero-main-desc" data-lux-hero style="--lux-delay: 220ms;">
          <?= esc($heroExcerpt) ?>
        </p>

        <!-- Primary & Secondary CTA Buttons -->
        <div class="flex flex-wrap items-center gap-4 w-full sm:w-auto" data-lux-hero style="--lux-delay: 300ms;">
          <a id="hero-main-btn" class="lux-sheen inline-flex items-center justify-center gap-3 min-h-[44px] px-8 py-4 rounded-2xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-sm sm:text-base shadow-lg shadow-amber-500/25 hover:shadow-amber-500/40 hover:-translate-y-0.5 active:translate-y-0 transition-all duration-200 group" href="<?= esc($heroHref) ?>">
            <span id="hero-main-btn-label"><?= esc($heroCtaLabel) ?></span>
            <i class="fa-solid fa-arrow-right text-xs group-hover:translate-x-1 transition-transform" aria-hidden="true"></i>
          </a>
          <a class="inline-flex items-center justify-center gap-2.5 min-h-[44px] px-6 py-4 rounded-2xl bg-white hover:bg-slate-50 text-slate-700 hover:text-slate-900 font-semibold text-sm sm:text-base border border-slate-300 shadow-sm hover:border-slate-400 hover:-translate-y-0.5 transition-all duration-200" href="<?= base_url('prestasi') ?>">
            <i class="fa-solid fa-trophy text-amber-600 text-sm" aria-hidden="true"></i>
            <span>Semua Prestasi</span>
          </a>
        </div>

        <!-- Carousel Dots Navigation / Indicators -->
        <div role="group" aria-label="Navigasi Slide Utama" class="flex items-center gap-1 mt-8 pt-2" id="hero-dots" data-lux-hero style="--lux-delay: 380ms;">
          <?php foreach(array_slice($slides, 0, 5) as $idx => $s): ?>
            <button type="button" onclick="goToHeroSlide(<?= $idx ?>)" aria-label="Slide <?= $idx + 1 ?>" class="min-w-[44px] min-h-[44px] inline-flex items-center justify-center rounded-full">
              <span class="hero-dot block h-2 <?= $idx === 0 ? 'w-8 bg-amber-500 shadow-sm shadow-amber-500/40' : 'w-2 bg-slate-300 hover:bg-slate-400' ?> rounded-full transition-all duration-300"></span>
            </button>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Right Column: Interactive Featured Card with Swiper -->
      <div class="relative lg:col-span-6 min-w-0" data-lux-hero style="--lux-delay: 180ms;">
        <div class="swiper" id="heroFeaturedSwiper">
          <div class="swiper-wrapper">
            <?php foreach(array_slice($slides, 0, 5) as $idx => $s):
              $slideCover = !empty($s['cover_image']) ? $asset($s['cover_image']) : '';
              $isWelcome  = !empty($s['is_welcome']);
              $slideBadge = $s['card_badge'] ?? (stripos($s['category_name'] ?? '', 'prestasi') !== false ? 'Unggulan' : 'Terkini');
              $slideMeta  = $s['date_label'] ?? $fmtDate($s['published_at']);
            ?>
            <div class="swiper-slide">
              <div class="relative glass-card rounded-3xl p-4 sm:p-5 shadow-xl shadow-slate-200/60 border border-slate-200/90 transition-all duration-300 hover:border-amber-300 group flex flex-col sm:flex-row gap-5 items-stretch bg-white">
                <!-- Picture Frame Container -->
                <div class="relative overflow-hidden rounded-2xl w-full sm:w-5/12 h-[220px] sm:h-auto min-h-[220px] bg-slate-100 border border-slate-200 shadow-inner flex-shrink-0 flex items-center justify-center">
                  <?php if($slideCover !== ''): ?>
                    <?= $imgTag($s['cover_image'], $s['title'], 'w-full h-full object-cover ' . ($isWelcome ? 'object-center' : 'object-top') . ' group-hover:scale-105 transition-transform duration-700 ease-out', $idx > 0) ?>
                  <?php else: ?>
                    <img alt="Ilustrasi <?= esc($s['title']) ?> - Politeknik Negeri Sriwijaya" width="160" height="160" <?= $idx > 0 ? 'loading="lazy"' : 'fetchpriority="high"' ?> decoding="async" class="w-full h-full max-w-[160px] max-h-[160px] object-contain p-6 group-hover:scale-105 transition-transform duration-700 ease-out" src="<?= esc($logoUrl) ?>"/>
                  <?php endif; ?>
                  <!-- Top Floating Badges on Image -->
                  <div class="absolute top-3 left-3 flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold tracking-wide bg-white/95 backdrop-blur-md text-amber-800 border border-amber-300 shadow-md">
                    <i class="fa-solid <?= $isWelcome ? 'fa-building-columns' : 'fa-medal' ?> text-amber-600 text-xs" aria-hidden="true"></i>
                    <span><?= esc($slideBadge) ?></span>
                  </div>
                </div>

                <!-- Card Content Section -->
                <div class="flex-1 flex flex-col justify-between py-1 min-w-0">
                  <div>
                    <!-- Category & Date Row -->
                    <div class="flex items-center justify-between text-xs text-slate-600 font-medium mb-3 gap-2">
                      <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-50 border border-amber-200 text-amber-800 tracking-wider uppercase"><?= esc($s['category_name'] ?: 'Umum') ?></span>
                      <?php if ($slideMeta !== ''): ?>
                        <span class="flex items-center gap-1.5 text-slate-600 font-medium">
                          <i class="fa-regular <?= $isWelcome ? 'fa-compass' : 'fa-calendar' ?> text-[11px]" aria-hidden="true"></i>
                          <?= esc($slideMeta) ?>
                        </span>
                      <?php endif; ?>
                    </div>

                    <!-- Title and Subtitle -->
                    <div class="mb-4">
                      <h2 class="text-xl font-bold text-slate-900 tracking-tight group-hover:text-amber-700 transition-colors leading-snug line-clamp-2">
                        <?= esc($s['title']) ?>
                      </h2>
                      <p class="text-xs text-slate-600 font-medium mt-1.5 leading-relaxed line-clamp-2">
                        <?= esc($s['excerpt']) ?>
                      </p>
                    </div>
                  </div>

                  <!-- Footer Info & Controls -->
                  <div class="flex items-center justify-between pt-3 mt-2 border-t border-slate-100">
                    <div class="flex items-center gap-2 text-xs">
                      <div class="w-7 h-7 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200 flex items-center justify-center font-bold flex-shrink-0" aria-hidden="true">
                        <i class="fa-solid fa-check text-xs"></i>
                      </div>
                      <div class="leading-tight">
                        <span class="font-bold text-slate-800 block text-xs">Terverifikasi</span>
                        <span class="text-[11px] text-slate-600 font-medium">Kemahasiswaan Polsri</span>
                      </div>
                    </div>
                    <div class="flex items-center gap-2 flex-shrink-0">
                      <button aria-label="Slide Sebelumnya" class="hero-prev w-11 h-11 rounded-full flex items-center justify-center bg-slate-100 border border-slate-200 text-slate-700 hover:text-slate-900 hover:bg-slate-200 hover:border-slate-300 transition active:scale-95" type="button">
                        <i class="fa-solid fa-chevron-left text-xs" aria-hidden="true"></i>
                      </button>
                      <button aria-label="Slide Berikutnya" class="hero-next w-11 h-11 rounded-full flex items-center justify-center bg-slate-100 border border-slate-200 text-slate-700 hover:text-slate-900 hover:bg-slate-200 hover:border-slate-300 transition active:scale-95" type="button">
                        <i class="fa-solid fa-chevron-right text-xs" aria-hidden="true"></i>
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>
<!-- END: MainContent -->

<!-- BEGIN: QuickAccessSection -->
<section class="relative py-12 lg:py-16 border-t border-slate-200 bg-white" id="akses-cepat">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
    <!-- 1. Section Header -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8" data-lux="up">
      <div class="flex items-start gap-3.5">
        <!-- Vertical Accent Bar in Polsri Blue & Yellow -->
        <span class="w-1.5 h-12 rounded-full bg-amber-500 flex-shrink-0 shadow-md shadow-amber-500/20"></span>
        <div>
          <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900 flex items-center gap-2">
            Akses Cepat
          </h2>
          <p class="text-sm text-slate-500 font-normal mt-1">
            Layanan mahasiswa paling populer bulan ini.
          </p>
        </div>
      </div>
      <!-- Right Side Indicator -->
      <div class="flex items-center gap-2 self-start sm:self-auto">
        <span class="h-1.5 w-10 rounded-full bg-amber-500 shadow-sm shadow-amber-500/30"></span>
        <span class="h-1.5 w-3 rounded-full bg-slate-300"></span>
        <span class="h-1.5 w-3 rounded-full bg-slate-200"></span>
      </div>
    </div>

    <!-- 2. Kartu Layanan Akses Cepat (3-Column Grid) -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-5">
      <!-- Card 1: Unit Kegiatan Mahasiswa -->
      <a class="service-card rounded-2xl p-6 flex items-center gap-4 group shadow-sm hover:shadow-xl hover:shadow-slate-200/80 bg-white transition-all" href="<?= base_url('organisasi') ?>">
        <div class="w-12 h-12 rounded-xl bg-amber-500 text-slate-950 flex items-center justify-center shadow-md shadow-amber-500/20 group-hover:scale-105 transition-transform duration-300 flex-shrink-0">
          <i class="fa-solid fa-users text-lg"></i>
        </div>
        <h3 class="text-base font-bold text-slate-900 group-hover:text-amber-600 transition-colors leading-snug">Unit Kegiatan Mahasiswa</h3>
      </a>

      <!-- Card 2: Prestasi -->
      <a class="service-card rounded-2xl p-6 flex items-center gap-4 group shadow-sm hover:shadow-xl hover:shadow-slate-200/80 bg-white transition-all" href="<?= base_url('prestasi') ?>">
        <div class="w-12 h-12 rounded-xl bg-amber-500 text-slate-950 flex items-center justify-center shadow-md shadow-amber-500/20 group-hover:scale-105 transition-transform duration-300 flex-shrink-0">
          <i class="fa-solid fa-trophy text-lg"></i>
        </div>
        <h3 class="text-base font-bold text-slate-900 group-hover:text-amber-600 transition-colors leading-snug">Prestasi</h3>
      </a>

      <!-- Card 3: Agenda Kampus -->
      <a class="service-card rounded-2xl p-6 flex items-center gap-4 group shadow-sm hover:shadow-xl hover:shadow-slate-200/80 bg-white transition-all" href="<?= base_url('agenda') ?>">
        <div class="w-12 h-12 rounded-xl bg-amber-500 text-slate-950 flex items-center justify-center shadow-md shadow-amber-500/20 group-hover:scale-105 transition-transform duration-300 flex-shrink-0">
          <i class="fa-regular fa-calendar-days text-lg"></i>
        </div>
        <h3 class="text-base font-bold text-slate-900 group-hover:text-amber-600 transition-colors leading-snug">Agenda Kampus</h3>
      </a>
    </div>

    <!-- 3. Baris Berikutnya: Arsip & Dokumen + Banner Tracer Study -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
      <!-- Kartu Kecil: Arsip & Dokumen -->
      <a class="service-card rounded-2xl p-6 flex items-center gap-4 group lg:col-span-4 shadow-sm hover:shadow-xl hover:shadow-slate-200/80 bg-white transition-all" href="<?= base_url('download') ?>">
        <div class="w-12 h-12 rounded-xl bg-slate-900 text-white flex items-center justify-center shadow-md shadow-slate-900/10 group-hover:scale-105 transition-transform duration-300 flex-shrink-0">
          <i class="fa-regular fa-folder-open text-lg"></i>
        </div>
        <h3 class="text-base font-bold text-slate-900 group-hover:text-amber-600 transition-colors leading-snug">Arsip &amp; Dokumen</h3>
      </a>

      <!-- Banner Besar: Tracer Study / Portal IKA -->
      <div data-lux="up" class="lux-banner-glow relative overflow-hidden rounded-3xl lg:col-span-8 p-6 sm:p-8 bg-slate-900 text-white shadow-xl flex flex-col sm:flex-row items-center justify-between gap-6 group hover:border-amber-400/50 transition-all duration-300">
        <div class="relative z-10 max-w-xl">
          <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold tracking-wider uppercase bg-amber-500/10 border border-amber-400/30 text-amber-400 mb-3 shadow-sm">
            <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse"></span>
            TRACER STUDY
          </span>
          <h3 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight mb-2 leading-tight">Masa Depan Dimulai di Sini</h3>
          <p class="text-xs sm:text-sm text-slate-300 leading-relaxed mb-6 max-w-md">Hubungkan potensimu dengan jaringan industri global melalui portal alumni terpadu.</p>
          <a class="lux-sheen inline-flex items-center gap-2 min-h-[44px] px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-xs uppercase tracking-wide shadow-lg shadow-amber-500/20 active:scale-95 transition-all duration-200" href="<?= esc($urlTracer) ?>" target="_blank" rel="noopener noreferrer">
            <span>Kunjungi Portal IKA</span>
            <i class="fa-solid fa-arrow-up-right-from-square text-xs" aria-hidden="true"></i>
          </a>
        </div>
        <div class="relative flex-shrink-0 flex items-center justify-center">
          <div class="lux-float-slow relative w-28 h-28 sm:w-32 sm:h-32 rounded-3xl bg-slate-800 border border-white/10 shadow-2xl flex items-center justify-center p-5 group-hover:scale-105 transition-transform duration-300">
            <div class="w-16 h-16 sm:w-20 sm:h-20 flex items-center justify-center flex-shrink-0">
              <img alt="Logo Politeknik Negeri Sriwijaya" width="80" height="80" loading="lazy" decoding="async" class="w-full h-full object-contain drop-shadow-lg" src="<?= esc($logoUrl) ?>"/>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- END: QuickAccessSection -->

<!-- BEGIN: NewsSection -->
<section class="relative py-16 bg-slate-50/70 border-t border-slate-200" id="berita-terkini">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
    <!-- Header Section -->
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-10" data-lux="up">
      <div class="flex items-start gap-3.5">
        <span class="w-1.5 h-12 rounded-full bg-amber-500 flex-shrink-0 shadow-md shadow-amber-500/20"></span>
        <div>
          <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900 flex items-center gap-2">
            Berita &amp; Pengumuman Terkini
          </h2>
          <p class="text-sm text-slate-500 font-normal mt-1">
            Informasi prestasi, kegiatan kemahasiswaan, dan beasiswa terbaru.
          </p>
        </div>
      </div>

      <!-- Category Filter Tabs & View All Button -->
      <div class="flex flex-wrap items-center gap-2.5 w-full lg:w-auto">
        <div class="inline-flex flex-wrap items-center gap-1 p-1 bg-white border border-slate-200 rounded-xl shadow-sm text-xs font-semibold max-w-full" id="categoryFilterTabs" role="group" aria-label="Filter kategori berita">
          <button type="button" onclick="filterNews('all')" aria-pressed="true" class="cat-btn min-h-[44px] px-3.5 py-2 rounded-lg bg-amber-500 text-slate-950 font-bold shadow-sm transition" data-category="all">Semua</button>
          <button type="button" onclick="filterNews('prestasi')" aria-pressed="false" class="cat-btn min-h-[44px] px-3.5 py-2 rounded-lg text-slate-600 hover:text-amber-700 hover:bg-slate-50 transition" data-category="prestasi">Prestasi</button>
          <button type="button" onclick="filterNews('beasiswa')" aria-pressed="false" class="cat-btn min-h-[44px] px-3.5 py-2 rounded-lg text-slate-600 hover:text-amber-700 hover:bg-slate-50 transition" data-category="beasiswa">Beasiswa</button>
          <button type="button" onclick="filterNews('kegiatan')" aria-pressed="false" class="cat-btn min-h-[44px] px-3.5 py-2 rounded-lg text-slate-600 hover:text-amber-700 hover:bg-slate-50 transition" data-category="kegiatan">Kegiatan</button>
        </div>
        <a class="inline-flex items-center gap-1.5 min-h-[44px] px-4 py-2 rounded-xl bg-white border border-slate-200 hover:border-amber-400 hover:bg-amber-50/50 text-slate-700 hover:text-amber-700 text-xs font-bold transition shadow-sm group" href="<?= base_url('berita') ?>">
          <span>Lihat Semua Berita</span>
          <i class="fa-solid fa-arrow-right text-[11px] group-hover:translate-x-1 transition-transform" aria-hidden="true"></i>
        </a>
      </div>
    </div>

    <!-- 6 News Cards Grid (3 Columns x 2 Rows) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-7" id="newsGrid">
      <?php 
      $displayPosts = array_slice($latestPosts, 0, 6);
      if (empty($displayPosts)): ?>
        <div class="col-span-full py-16 text-center bg-slate-50 rounded-3xl border border-slate-200/80 p-8 shadow-sm">
          <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-white border border-slate-200 flex items-center justify-center text-2xl text-slate-500 shadow-sm">
            <i class="fa-regular fa-newspaper" aria-hidden="true"></i>
          </div>
          <h3 class="text-lg font-bold text-slate-800 mb-1">Belum Ada Berita Terbaru</h3>
          <p class="text-sm text-slate-600 max-w-md mx-auto">Pengumuman dan berita resmi kemahasiswaan Politeknik Negeri Sriwijaya akan ditampilkan di sini.</p>
        </div>
      <?php else: ?>
      <?php 
      $colorBadges = [
          'bg-slate-900', 'bg-[#005BAC]'
      ];
      foreach($displayPosts as $idx => $row): 
        $badgeColor = $colorBadges[$idx % count($colorBadges)];
        $catLower   = strtolower($row['category_name'] ?? '');
        $rowCover   = !empty($row['cover_image']) ? $asset($row['cover_image']) : '';
      ?>
      <article class="news-card flex flex-col justify-between overflow-hidden group bg-white" data-category="<?= esc($catLower) ?>">
        <div>
          <!-- Thumbnail with Category Pill -->
          <div class="relative w-full h-56 overflow-hidden bg-slate-100">
            <?php if($rowCover !== ''): ?>
              <?= $imgTag($row['cover_image'], $row['title'], 'w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out', true) ?>
            <?php else: ?>
              <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-slate-100 to-slate-200 p-8">
                <img alt="Ilustrasi <?= esc($row['title']) ?> (Politeknik Negeri Sriwijaya)" width="96" height="96" loading="lazy" decoding="async" class="w-24 h-24 object-contain p-2 opacity-60 group-hover:scale-110 transition-transform duration-500" src="<?= esc($logoUrl) ?>"/>
              </div>
            <?php endif; ?>
            <div class="absolute top-4 left-4">
              <span class="inline-block px-3 py-1 rounded-lg text-[11px] font-extrabold uppercase tracking-wider <?= $badgeColor ?> text-white shadow-md">
                <?= esc($row['category_name'] ?: 'BERITA') ?>
              </span>
            </div>
          </div>

          <!-- Body Content -->
          <div class="p-6">
            <!-- Metadata Row -->
            <div class="flex items-center gap-1.5 text-xs font-bold text-amber-800 mb-2.5">
              <span><?= esc($row['category_name'] ?: 'BERITA') ?></span>
              <span class="text-slate-400" aria-hidden="true">•</span>
              <span class="text-slate-600 font-medium"><?= esc($fmtDate($row['published_at'])) ?></span>
            </div>
            <!-- Title -->
            <h3 class="text-lg font-bold text-slate-900 group-hover:text-amber-700 transition-colors leading-snug line-clamp-2 mb-2.5">
              <?= esc($row['title']) ?>
            </h3>
            <!-- Excerpt -->
            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed line-clamp-3 mb-4">
              <?= esc($row['excerpt']) ?>
            </p>
          </div>
        </div>

        <!-- Card Footer -->
        <div class="px-6 pb-6 pt-3 border-t border-slate-100 flex items-center justify-between mt-auto">
          <span class="text-xs text-slate-600 font-medium truncate max-w-[170px]">
            <i class="fa-regular fa-user text-[11px] mr-1 text-slate-500" aria-hidden="true"></i> <?= esc($row['author_name'] ?: 'Tim Kemahasiswaan') ?>
          </span>
          <a class="inline-flex items-center gap-1.5 min-h-[44px] text-xs font-extrabold tracking-wide text-slate-900 group-hover:text-amber-700 transition-colors uppercase" href="<?= esc($linkFor($row)) ?>">
            <span>BACA DETAIL</span>
            <i class="fa-solid fa-arrow-right text-[10px] group-hover:translate-x-1 transition-transform" aria-hidden="true"></i>
          </a>
        </div>
      </article>
      <?php endforeach; ?>
      <div id="newsFilterEmpty" class="hidden col-span-full py-14 text-center bg-white rounded-3xl border border-slate-200/80 p-8 shadow-sm">
        <div class="w-14 h-14 mx-auto mb-3 rounded-2xl bg-slate-100 border border-slate-200 flex items-center justify-center text-xl text-slate-600">
          <i class="fa-regular fa-folder-open" aria-hidden="true"></i>
        </div>
        <h3 class="text-base font-bold text-slate-800 mb-1">Belum Ada Berita di Kategori Ini</h3>
        <p class="text-xs sm:text-sm text-slate-600 max-w-md mx-auto mb-4">Berita untuk kategori yang dipilih belum tersedia pada daftar berita terbaru.</p>
        <button type="button" onclick="filterNews('all')" class="min-h-[44px] px-5 py-2 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-bold transition">Tampilkan Semua Berita</button>
      </div>
      <?php endif; ?>
    </div>
  </div>
</section>
<!-- END: NewsSection -->

<!-- Swiper JS & Interactions -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // 1. Initialize Hero Swiper
    const slidesData = <?= json_encode(array_slice($slides, 0, 5)) ?>;
    const heroMainTitle = document.getElementById('hero-main-title');
    const heroMainDesc = document.getElementById('hero-main-desc');
    const heroMainBtn = document.getElementById('hero-main-btn');
    const heroMainBtnLabel = document.getElementById('hero-main-btn-label');
    const heroBadgeLabel = document.getElementById('hero-badge-label');
    const heroCatLabel = document.getElementById('hero-cat-label');

    const heroSwiper = new Swiper('#heroFeaturedSwiper', {
        loop: slidesData.length > 1,
        speed: 850,
        grabCursor: true,
        autoplay: { delay: 6000, disableOnInteraction: false },
        navigation: {
            nextEl: '.hero-next',
            prevEl: '.hero-prev',
        },
        on: {
            slideChange: function() {
                const idx = this.realIndex;
                const dots = document.querySelectorAll('#hero-dots .hero-dot');
                dots.forEach((dot, i) => {
                    if (i === idx) {
                        dot.className = 'hero-dot block h-2 w-8 bg-amber-500 shadow-sm shadow-amber-500/40 rounded-full transition-all duration-300';
                    } else {
                        dot.className = 'hero-dot block h-2 w-2 bg-slate-300 hover:bg-slate-400 rounded-full transition-all duration-300';
                    }
                });

                if (slidesData[idx]) {
                    const s = slidesData[idx];
                    if (heroMainTitle) heroMainTitle.classList.add('is-swapping');
                    if (heroMainDesc) heroMainDesc.classList.add('is-swapping');
                    setTimeout(() => {
                        if (heroMainTitle) {
                            heroMainTitle.textContent = s.title || '';
                            heroMainTitle.classList.remove('is-swapping');
                        }
                        if (heroMainDesc) {
                            heroMainDesc.textContent = s.excerpt || '';
                            heroMainDesc.classList.remove('is-swapping');
                        }
                    }, 180);
                    if (heroMainBtn && s.href) heroMainBtn.href = s.href;
                    if (heroMainBtnLabel) heroMainBtnLabel.textContent = s.cta_label || 'Lihat Selengkapnya';
                    if (heroCatLabel) heroCatLabel.textContent = s.category_name || 'Polsri 2026';
                    if (heroBadgeLabel) {
                        const isPrestasi = (s.category_name || '').toLowerCase().includes('prestasi');
                        heroBadgeLabel.textContent = s.badge_label || (isPrestasi ? 'Prestasi Unggulan' : 'Sorotan Utama');
                    }
                }
            }
        }
    });

    window.goToHeroSlide = function(idx) {
        if (heroSwiper) heroSwiper.slideToLoop(idx);
    };

    // 2. Category Filter for News Cards (with staggered luxury reveal)
    window.filterNews = function(cat) {
        const buttons = document.querySelectorAll('.cat-btn');
        buttons.forEach(b => {
            const active = b.dataset.category === cat;
            b.setAttribute('aria-pressed', active ? 'true' : 'false');
            if (active) {
                b.className = 'cat-btn min-h-[44px] px-3.5 py-2 rounded-lg bg-amber-500 text-slate-950 font-bold shadow-sm transition';
            } else {
                b.className = 'cat-btn min-h-[44px] px-3.5 py-2 rounded-lg text-slate-600 hover:text-amber-700 hover:bg-slate-50 transition';
            }
        });

        const cards = document.querySelectorAll('#newsGrid article');
        const emptyBox = document.getElementById('newsFilterEmpty');
        let visibleCount = 0;

        cards.forEach(c => {
            const cardCat = (c.dataset.category || '').toLowerCase();
            let match = false;
            if (cat === 'all') {
                match = true;
            } else if (cat === 'kegiatan') {
                match = cardCat.includes('kegiatan') || cardCat.includes('organisasi');
            } else {
                match = cardCat.includes(cat.toLowerCase());
            }

            if (match) {
                c.style.display = '';
                c.classList.remove('lux-filter-enter');
                void c.offsetWidth;
                c.style.animationDelay = (Math.min(visibleCount, 5) * 55) + 'ms';
                c.classList.add('lux-filter-enter', 'is-revealed');
                visibleCount++;
            } else {
                c.style.display = 'none';
            }
        });

        if (emptyBox) {
            emptyBox.classList.toggle('hidden', visibleCount > 0);
        }
    };
});
</script>

<?= $this->endSection() ?>
