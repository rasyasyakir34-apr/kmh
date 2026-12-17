<!doctype html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">

  <?php
    // ==========================================================
    // Branding & Meta
    // ==========================================================
    $appName   = 'Polsri Layanan Kemahasiswaan';
    $appShort  = 'Polsri Layanan';
    $title     = $title ?? $appName;
    $desc      = $metaDescription
                ?? 'Portal resmi Politeknik Negeri Sriwijaya: berita kampus, layanan kemahasiswaan, beasiswa, dan kegiatan mahasiswa.';
    $author    = $metaAuthor ?? 'Politeknik Negeri Sriwijaya';

    $activeNav = $activeNav ?? '';

    $logoUrl    = base_url('img/logo-polsri.png');
    $faviconUrl = base_url('favicon.ico');
    $metaImage  = $metaImage ?? $logoUrl;

    $urlIka    = $urlIka ?? 'https://ika.polsri.ac.id';
    $urlTracer = $urlTracer ?? 'https://uptpkk.polsri.ac.id/tracer/';

    $isActive = fn($key) => ($activeNav === $key);
    $isLayananActive = in_array($activeNav, ['layanan', 'program', 'beasiswa', 'kreativitas', 'pengabdian', 'download', 'umum'], true);

    $containerFull    = $containerFull ?? 'w-full px-4 sm:px-6 lg:px-12 2xl:px-24';
    $containerContent = $containerContent ?? 'max-w-6xl mx-auto px-4 sm:px-6 lg:px-8';

    // Organisasi Tabs
    $orgTabs = [
      'mpm' => ['label' => 'MPM',  'type' => 'MPM'],
      'bem' => ['label' => 'BEM & DPM',  'type' => 'BEM'],
      'hmj' => ['label' => 'Himpunan Jurusan', 'type' => 'HMJ'],
      'ukm' => ['label' => 'Unit Kegiatan Mahasiswa (UKM)', 'type' => 'UKM'],
    ];
  ?>

  <title><?= esc($title) ?></title>
  <meta name="description" content="<?= esc($desc) ?>">
  <meta name="author" content="<?= esc($author) ?>">
  <meta name="robots" content="index,follow">
  <link rel="canonical" href="<?= esc(current_url()) ?>">

  <meta name="theme-color" content="#FFFFFF">

  <meta property="og:title" content="<?= esc($title) ?>">
  <meta property="og:description" content="<?= esc($desc) ?>">
  <meta property="og:type" content="website">
  <meta property="og:url" content="<?= esc(current_url()) ?>">
  <meta property="og:image" content="<?= esc($metaImage) ?>">
  <meta name="twitter:card" content="summary_large_image">

  <link rel="icon" href="<?= $faviconUrl ?>" sizes="any">
  <link rel="apple-touch-icon" href="<?= base_url('apple-touch-icon.png') ?>">

  <meta name="csrf-token" content="<?= csrf_token() ?>">
  <meta name="csrf-hash" content="<?= csrf_hash() ?>">

  <!-- Google Fonts: Plus Jakarta Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- Font Awesome CDN -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <!-- Tailwind CSS CDN -->
  <script>
    (() => {
      try {
        if (localStorage.getItem('polsri_theme') === 'dark') {
          document.documentElement.classList.add('dark');
          document.documentElement.style.colorScheme = 'dark';
        }
      } catch (e) {}
    })();
  </script>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          fontFamily: {
            sans: ['"Plus Jakarta Sans"', 'sans-serif'],
          },
          colors: {
            brand: {
              navy: '#0F172A',
              deep: '#1E293B',
              cyan: '#0284C7',
              accentCyan: '#0369A1',
              gold: '#F59E0B',
              amber: '#D97706',
              goldHover: '#B45309',
            }
          }
        }
      }
    }
  </script>

  <!-- Custom Styles -->
  <style data-purpose="custom-layout">
    html, body {
      overflow-x: hidden;
    }

    body {
      background-color: #FFFFFF;
      color: #0F172A;
    }

    /* Focus state yang jelas untuk navigasi keyboard */
    a:focus-visible,
    button:focus-visible,
    input:focus-visible,
    select:focus-visible,
    textarea:focus-visible {
      outline: 2px solid #0284C7;
      outline-offset: 2px;
    }
    
    /* Subtle radial background glow lights */
    .hero-glow-cyan {
      background: radial-gradient(circle, rgba(56, 189, 248, 0.08) 0%, rgba(255, 255, 255, 0) 70%);
    }
    .hero-glow-gold {
      background: radial-gradient(circle, rgba(245, 158, 11, 0.1) 0%, rgba(255, 255, 255, 0) 65%);
    }

    /* Subtle decorative background watermark text */
    .bg-watermark-text {
      user-select: none;
      -webkit-text-stroke: 1.5px rgba(15, 23, 42, 0.04);
      color: transparent;
    }

    /* Glassmorphism utility for light mode */
    .glass-nav {
      background: rgba(255, 255, 255, 0.92);
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
      border-bottom: 1px solid #E2E8F0;
    }
    
    .glass-card {
      background: #FFFFFF;
      border: 1px solid #E2E8F0;
    }

    .service-card {
      background: #FFFFFF;
      border: 1px solid #E2E8F0;
      transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .service-card:hover {
      transform: translateY(-4px);
      border-color: rgba(245, 158, 11, 0.4);
      box-shadow: 0 16px 32px -8px rgba(245, 158, 11, 0.12), 0 4px 12px -2px rgba(15, 23, 42, 0.05);
    }

    /* News card styling */
    .news-card {
      background: #FFFFFF;
      border: 1px solid #E2E8F0;
      border-radius: 1.5rem;
      transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .news-card:hover {
      transform: translateY(-6px);
      border-color: rgba(245, 158, 11, 0.45);
      box-shadow: 0 20px 35px -10px rgba(15, 23, 42, 0.08), 0 1px 3px 0 rgba(0, 0, 0, 0.05);
    }

    /* Scroll progress */
    #scroll-progress {
      position: fixed; top: 0; left: 0; height: 3px; width: 0; z-index: 100;
      background: linear-gradient(90deg, #F59E0B, #0284C7);
      transition: width .12s ease-out;
    }

    ::-webkit-scrollbar { width: 6px; }
    ::-webkit-scrollbar-track { background: #F1F5F9; }
    ::-webkit-scrollbar-thumb { background: #CBD5E1; border-radius: 3px; }
    ::-webkit-scrollbar-thumb:hover { background: #F59E0B; }

    /* ==========================================================
       Dark Mode Support (html.dark)
       ========================================================== */
    html.dark body {
      background-color: #0B1120 !important;
      color: #E2E8F0 !important;
    }

    html.dark .glass-nav {
      background: rgba(15, 23, 42, 0.9) !important;
      border-bottom-color: #1E293B !important;
    }

    html.dark header.glass-nav.is-scrolled {
      background: rgba(15, 23, 42, 0.96) !important;
      border-bottom-color: #334155 !important;
    }

    html.dark #mobile-nav {
      background: rgba(15, 23, 42, 0.98) !important;
      border-top-color: #1E293B !important;
    }

    html.dark #mobile-nav a:hover {
      background-color: #1E293B !important;
    }

    html.dark .bg-watermark-text {
      -webkit-text-stroke: 1.5px rgba(226, 232, 240, 0.06);
    }

    html.dark .glass-card,
    html.dark .service-card,
    html.dark .news-card,
    html.dark .pcard {
      background-color: #111827 !important;
      border-color: #243247 !important;
    }

    html.dark main > div.bg-white,
    html.dark main > section.bg-white,
    html.dark main > div[class*="bg-slate-50"],
    html.dark main > section[class*="bg-slate-50"],
    html.dark main > section[class*="bg-[#F8FAFC]"],
    html.dark main > section[class*="from-slate-50"] {
      background-color: #0B1120 !important;
      background-image: none !important;
    }

    html.dark main [class*="bg-white"]:not(.bg-amber-500):not(.bg-amber-400) {
      background-color: #111827 !important;
    }

    html.dark main [class*="bg-slate-50"],
    html.dark main [class*="bg-[#F8FAFC]"] {
      background-color: #162033 !important;
    }

    html.dark main [class*="bg-slate-100"],
    html.dark header [class*="bg-slate-100"] {
      background-color: #1E293B !important;
    }

    html.dark main [class*="bg-blue-50"],
    html.dark main [class*="bg-indigo-50"] {
      background-color: rgba(59, 130, 246, 0.14) !important;
    }

    html.dark header [class*="bg-amber-50"],
    html.dark main [class*="bg-amber-50"] {
      background-color: rgba(245, 158, 11, 0.14) !important;
    }

    html.dark main [class*="bg-emerald-50"] {
      background-color: rgba(16, 185, 129, 0.14) !important;
    }

    html.dark .border-slate-100,
    html.dark .border-slate-200,
    html.dark .border-slate-200\/80,
    html.dark .border-slate-200\/90,
    html.dark .border-slate-300,
    html.dark .border-blue-100,
    html.dark .border-amber-200,
    html.dark .border-amber-300,
    html.dark .ring-slate-100 {
      border-color: #243247 !important;
      --tw-ring-color: #243247 !important;
    }

    html.dark .divide-slate-100 > :not([hidden]) ~ :not([hidden]) {
      border-color: #1E293B !important;
    }

    html.dark .text-slate-900:not(.bg-amber-500):not(.bg-amber-400):not(.bg-white),
    html.dark .text-\[\#0F172A\] {
      color: #F8FAFC !important;
    }

    html.dark .text-slate-800 {
      color: #E2E8F0 !important;
    }

    html.dark .text-slate-700 {
      color: #CBD5E1 !important;
    }

    html.dark .text-slate-600 {
      color: #94A3B8 !important;
    }

    html.dark .text-slate-500 {
      color: #94A3B8 !important;
    }

    html.dark .text-\[\#005BAC\] {
      color: #60A5FA !important;
    }

    html.dark .text-amber-700,
    html.dark .text-amber-800 {
      color: #FBBF24 !important;
    }

    html.dark input,
    html.dark select,
    html.dark textarea {
      color: #F1F5F9 !important;
    }

    html.dark input::placeholder,
    html.dark textarea::placeholder {
      color: #94A3B8 !important;
    }

    html.dark ::-webkit-scrollbar-track { background: #0F172A; }
    html.dark ::-webkit-scrollbar-thumb { background: #334155; }
  </style>

  <!-- Luxury Motion System -->
  <link rel="stylesheet" href="<?= base_url('css/luxury-motion.css') ?>?v=2">
  <script>
    if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      document.documentElement.classList.add('lux-ready');
    }
  </script>

  <?= $this->renderSection('head') ?>
</head>

<body class="min-h-screen antialiased flex flex-col font-sans selection:bg-amber-100 selection:text-amber-900 bg-white text-slate-800">
  <?= view('partials/polsri_loader') ?>
  <div id="scroll-progress" aria-hidden="true"></div>

  <!-- BEGIN: MainHeader -->
  <header class="sticky top-0 z-50 w-full glass-nav shadow-sm transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-20 gap-4">
        <!-- Logo and Brand Identity -->
        <a aria-label="Beranda Polsri Kemahasiswaan" class="flex items-center gap-3.5 group flex-shrink-0" href="<?= base_url() ?>">
          <div class="relative flex items-center justify-center w-11 h-11 flex-shrink-0">
            <img alt="Logo Politeknik Negeri Sriwijaya" width="44" height="44" class="w-full h-full object-contain drop-shadow-sm" src="<?= esc($logoUrl) ?>"/>
          </div>
          <div class="flex flex-col">
            <span class="text-xl font-bold tracking-tight text-slate-900 group-hover:text-amber-600 transition-colors">Polsri</span>
            <span class="text-xs font-semibold tracking-wide text-slate-600 uppercase">Layanan Kemahasiswaan</span>
          </div>
        </a>

        <!-- Desktop Navigation Links -->
        <nav class="hidden xl:flex items-center gap-1 font-semibold text-sm text-slate-700" aria-label="Navigasi utama">
          <a class="px-3.5 py-2.5 rounded-xl whitespace-nowrap <?= $isActive('home') ? 'text-amber-700 font-bold bg-amber-50/80' : 'text-slate-700 hover:text-amber-700 hover:bg-slate-100' ?> transition-all" <?= $isActive('home') ? 'aria-current="page"' : '' ?> href="<?= base_url() ?>">HOME</a>
          
          <a class="px-3.5 py-2.5 rounded-xl whitespace-nowrap <?= $isActive('prestasi') ? 'text-amber-700 bg-amber-50/80 font-bold' : 'text-slate-700 hover:text-amber-700 hover:bg-slate-100' ?> transition-all flex items-center gap-1.5" <?= $isActive('prestasi') ? 'aria-current="page"' : '' ?> href="<?= base_url('prestasi') ?>">
            PRESTASI
            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse" aria-hidden="true"></span>
          </a>

          <!-- Organisasi Link (Tanpa dropdown) -->
          <a class="px-3.5 py-2.5 rounded-xl whitespace-nowrap <?= $isActive('organisasi') ? 'text-amber-700 bg-amber-50/80 font-bold' : 'text-slate-700 hover:text-amber-700 hover:bg-slate-100' ?> transition-all" <?= $isActive('organisasi') ? 'aria-current="page"' : '' ?> href="<?= base_url('organisasi') ?>">ORGANISASI MAHASISWA</a>

          <!-- Layanan Link (Tanpa dropdown) -->
          <a class="px-3.5 py-2.5 rounded-xl whitespace-nowrap <?= $isLayananActive ? 'text-amber-700 bg-amber-50/80 font-bold' : 'text-slate-700 hover:text-amber-700 hover:bg-slate-100' ?> transition-all" <?= $isLayananActive ? 'aria-current="page"' : '' ?> href="<?= base_url('layanan') ?>">LAYANAN</a>

          <a class="px-3.5 py-2.5 rounded-xl whitespace-nowrap <?= $isActive('alumni') ? 'text-amber-700 bg-amber-50/80 font-bold' : 'text-slate-700 hover:text-amber-700 hover:bg-slate-100' ?> transition-all" <?= $isActive('alumni') ? 'aria-current="page"' : '' ?> href="<?= base_url('alumni') ?>">ALUMNI</a>
          <a class="px-3.5 py-2.5 rounded-xl whitespace-nowrap <?= $isActive('galeri') ? 'text-amber-700 bg-amber-50/80 font-bold' : 'text-slate-700 hover:text-amber-700 hover:bg-slate-100' ?> transition-all" <?= $isActive('galeri') ? 'aria-current="page"' : '' ?> href="<?= base_url('galeri') ?>">GALERI</a>
        </nav>

        <!-- Right Side Utility Controls & CTA -->
        <div class="flex items-center gap-2.5">
          <!-- Sleek Search Input -->
          <form action="<?= base_url('search') ?>" method="get" class="relative hidden sm:block w-44 md:w-52 focus-within:w-60 transition-all duration-300">
            <input name="q" value="<?= esc(service('request')->getGet('q') ?? '') ?>" aria-label="Cari informasi kemahasiswaan" class="w-full h-10 pl-9 pr-4 text-xs bg-slate-100/90 border border-slate-200 rounded-full text-slate-800 placeholder-slate-500 focus:outline-none focus:border-amber-500 focus:bg-white focus:ring-2 focus:ring-amber-400/20 transition-all" placeholder="Cari informasi..." type="text"/>
            <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-500 text-xs pointer-events-none" aria-hidden="true"></i>
          </form>

          <!-- Quick Theme Toggle Button -->
          <button id="themeToggleBtn" aria-label="Ganti Tema" aria-pressed="false" title="Ganti ke mode gelap" onclick="toggleTheme()" class="w-10 h-10 rounded-full flex items-center justify-center border border-slate-200 bg-slate-100/80 text-slate-600 hover:text-amber-700 hover:border-amber-300 hover:bg-amber-50 transition shrink-0" type="button">
            <i class="fa-solid fa-moon text-sm" aria-hidden="true"></i>
          </button>

          <!-- Masuk Portal Link (teks saja, ringkas) -->
          <?php if(session('user')): ?>
            <a href="<?= base_url('admin') ?>" class="hidden sm:inline-flex items-center gap-1 px-2 py-1 text-xs font-semibold text-slate-700 hover:text-amber-700 whitespace-nowrap transition-colors">Admin</a>
            <a href="<?= base_url('logout') ?>" class="hidden sm:inline-flex items-center px-2 py-1 text-xs font-medium text-slate-500 hover:text-rose-600 whitespace-nowrap transition-colors">Logout</a>
          <?php else: ?>
            <a href="<?= base_url('login') ?>" title="Masuk Portal Admin &amp; Ormawa" aria-label="Login Portal Admin dan Ormawa" class="hidden sm:inline-flex items-center gap-1.5 px-2 py-1.5 text-xs font-semibold text-slate-700 hover:text-amber-700 whitespace-nowrap transition-colors">
              <i class="fa-regular fa-user text-[11px]" aria-hidden="true"></i>
              <span>Login</span>
            </a>
          <?php endif; ?>

          <!-- Mobile Hamburger Toggle -->
          <button id="btn-mobile" type="button" aria-label="Buka Menu Navigasi" aria-expanded="false" aria-controls="mobile-nav" class="xl:hidden min-w-[44px] min-h-[44px] inline-flex items-center justify-center p-2 rounded-xl text-slate-700 hover:text-amber-700 hover:bg-slate-100 transition-transform active:scale-95">
            <i class="fa-solid fa-bars text-xl" aria-hidden="true"></i>
          </button>
        </div>
      </div>
    </div>

    <!-- Mobile Nav -->
    <nav id="mobile-nav" class="lux-drawer xl:hidden border-t border-slate-200 bg-white/95 backdrop-blur-xl text-sm" aria-label="Navigasi mobile">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 py-4 space-y-1">
        <a href="<?= base_url('/') ?>" <?= $isActive('home') ? 'aria-current="page"' : '' ?> class="flex items-center min-h-[44px] py-2.5 px-3 rounded-xl <?= $isActive('home') ? 'bg-amber-50 text-amber-700 font-bold' : 'text-slate-700 hover:bg-slate-50 hover:text-amber-700' ?> transition">Home</a>
        <a href="<?= base_url('prestasi') ?>" <?= $isActive('prestasi') ? 'aria-current="page"' : '' ?> class="flex items-center min-h-[44px] py-2.5 px-3 rounded-xl <?= $isActive('prestasi') ? 'bg-amber-50 text-amber-700 font-bold' : 'text-slate-700 hover:bg-slate-50 hover:text-amber-700' ?> transition">Prestasi</a>
        <a href="<?= base_url('organisasi') ?>" <?= $isActive('organisasi') ? 'aria-current="page"' : '' ?> class="flex items-center min-h-[44px] py-2.5 px-3 rounded-xl <?= $isActive('organisasi') ? 'bg-amber-50 text-amber-700 font-bold' : 'text-slate-700 hover:bg-slate-50 hover:text-amber-700' ?> transition">Organisasi Mahasiswa</a>
        <a href="<?= base_url('galeri') ?>" <?= $isActive('galeri') ? 'aria-current="page"' : '' ?> class="flex items-center min-h-[44px] py-2.5 px-3 rounded-xl <?= $isActive('galeri') ? 'bg-amber-50 text-amber-700 font-bold' : 'text-slate-700 hover:bg-slate-50 hover:text-amber-700' ?> transition">Galeri</a>
        <div class="pt-2 pb-1 px-3 text-[10px] font-bold uppercase tracking-wider text-slate-600 border-t border-slate-100 mt-2">Layanan</div>
        <a href="<?= base_url('program') ?>" <?= ($isActive('layanan') || $isActive('program')) ? 'aria-current="page"' : '' ?> class="flex items-center min-h-[44px] py-2.5 px-3 rounded-xl <?= ($isActive('layanan') || $isActive('program')) ? 'bg-amber-50 text-amber-700 font-bold' : 'text-slate-700 hover:bg-slate-50 hover:text-amber-700' ?> transition">Program Kemahasiswaan</a>
        <a href="<?= base_url('beasiswa') ?>" <?= $isActive('beasiswa') ? 'aria-current="page"' : '' ?> class="flex items-center min-h-[44px] py-2.5 px-3 rounded-xl <?= $isActive('beasiswa') ? 'bg-amber-50 text-amber-700 font-bold' : 'text-slate-700 hover:bg-slate-50 hover:text-amber-700' ?> transition">Beasiswa</a>
        <a href="<?= base_url('kreativitas') ?>" <?= $isActive('kreativitas') ? 'aria-current="page"' : '' ?> class="flex items-center min-h-[44px] py-2.5 px-3 rounded-xl <?= $isActive('kreativitas') ? 'bg-amber-50 text-amber-700 font-bold' : 'text-slate-700 hover:bg-slate-50 hover:text-amber-700' ?> transition">Program Kreativitas</a>
        <a href="<?= base_url('pengabdian') ?>" <?= $isActive('pengabdian') ? 'aria-current="page"' : '' ?> class="flex items-center min-h-[44px] py-2.5 px-3 rounded-xl <?= $isActive('pengabdian') ? 'bg-amber-50 text-amber-700 font-bold' : 'text-slate-700 hover:bg-slate-50 hover:text-amber-700' ?> transition">Pengabdian Masyarakat</a>
        <a href="<?= base_url('download') ?>" <?= $isActive('download') ? 'aria-current="page"' : '' ?> class="flex items-center min-h-[44px] py-2.5 px-3 rounded-xl <?= $isActive('download') ? 'bg-amber-50 text-amber-700 font-bold' : 'text-slate-700 hover:bg-slate-50 hover:text-amber-700' ?> transition">Arsip &amp; Dokumen</a>
        <div class="pt-2 pb-1 px-3 text-[10px] font-bold uppercase tracking-wider text-slate-600 border-t border-slate-100 mt-2">Alumni</div>
        <a href="<?= esc($urlIka) ?>" target="_blank" rel="noopener noreferrer" class="flex items-center min-h-[44px] py-2.5 px-3 rounded-xl text-slate-700 hover:bg-slate-50 hover:text-amber-700 transition">Beranda Alumni</a>
        <a href="<?= base_url('alumni#kegiatan') ?>" <?= $isActive('alumni') ? 'aria-current="page"' : '' ?> class="flex items-center min-h-[44px] py-2.5 px-3 rounded-xl <?= $isActive('alumni') ? 'bg-amber-50 text-amber-700 font-bold' : 'text-slate-700 hover:bg-slate-50 hover:text-amber-700' ?> transition">Jejaring Alumni</a>
        <a href="<?= esc($urlTracer) ?>" target="_blank" rel="noopener noreferrer" class="flex items-center min-h-[44px] py-2.5 px-3 rounded-xl text-slate-700 hover:bg-slate-50 hover:text-amber-700 transition">Tracer Study</a>
        <div class="mt-2 pt-3 border-t border-slate-100">
          <?php if(session('user')): ?>
            <a href="<?= base_url('admin') ?>" class="flex items-center min-h-[44px] py-2.5 px-3 rounded-xl text-slate-700 hover:bg-slate-50 hover:text-amber-700 transition">Admin</a>
            <a href="<?= base_url('logout') ?>" class="flex items-center min-h-[44px] py-2.5 px-3 rounded-xl text-slate-700 hover:bg-slate-50 hover:text-amber-700 transition">Logout</a>
          <?php else: ?>
            <a href="<?= base_url('login') ?>" class="flex items-center gap-2 min-h-[44px] py-2.5 px-3 text-slate-700 font-semibold hover:text-amber-700 transition">
              <i class="fa-regular fa-user text-xs" aria-hidden="true"></i>
              <span>Login</span>
            </a>
          <?php endif; ?>
        </div>
      </div>
    </nav>
  </header>
  <!-- END: MainHeader -->

  <!-- Flash Messages -->
  <?php
    $flashMap = [
      'error'   => 'border-rose-200 bg-rose-50 text-rose-700',
      'success' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
      'warning' => 'border-amber-200 bg-amber-50 text-amber-800',
      'info'    => 'border-sky-200 bg-sky-50 text-sky-700',
    ];
  ?>
  <?php foreach ($flashMap as $type => $cls):
    if($msg = session()->getFlashdata($type)): ?>
    <div class="<?= $containerFull ?> mt-4" role="status" aria-live="polite">
      <div class="p-3 rounded-xl shadow-sm border <?= $cls ?>">
        <?= esc($msg) ?>
      </div>
    </div>
  <?php endif; endforeach; ?>

  <?= $this->renderSection('before_content') ?>

  <main id="main" class="w-full p-0 flex-1">
    <?= $this->renderSection('content') ?>
  </main>

  <?= $this->renderSection('after_content') ?>

  <!-- BEGIN: MainFooter -->
  <footer class="bg-slate-900 text-slate-300 border-t border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10">
        <!-- Brand & Info Column -->
        <div class="lg:col-span-5 flex flex-col items-start">
          <a class="flex items-center gap-3.5 mb-5" href="<?= base_url() ?>">
            <div class="w-12 h-12 flex-shrink-0 flex items-center justify-center bg-slate-800/80 p-1.5 rounded-2xl border border-slate-700">
              <img alt="Logo Politeknik Negeri Sriwijaya" width="48" height="48" loading="lazy" decoding="async" class="w-full h-full object-contain" src="<?= esc($logoUrl) ?>"/>
            </div>
            <div class="flex flex-col">
              <span class="text-xl font-bold tracking-tight text-white">POLSRI</span>
              <span class="text-xs font-semibold tracking-wider text-amber-400 uppercase">Layanan Kemahasiswaan</span>
            </div>
          </a>
          <p class="text-xs sm:text-sm text-slate-300 leading-relaxed max-w-sm mb-6">
            Pusat layanan informasi kemahasiswaan, pengembangan potensi diri, beasiswa, dan prestasi mahasiswa Politeknik Negeri Sriwijaya.
          </p>
          <!-- TODO: ganti URL placeholder media sosial di bawah ini dengan akun resmi Polsri -->
          <div class="flex items-center gap-3">
            <a aria-label="Instagram Polsri (placeholder)" title="TODO: Isi URL Instagram resmi Polsri" class="w-11 h-11 rounded-xl bg-slate-800 border border-slate-700 flex items-center justify-center text-slate-300 hover:text-amber-400 hover:border-amber-400/40 transition" href="https://instagram.com/TODO_POLSRI" target="_blank" rel="noopener noreferrer">
              <i class="fa-brands fa-instagram text-sm" aria-hidden="true"></i>
            </a>
            <a aria-label="YouTube Polsri (placeholder)" title="TODO: Isi URL YouTube resmi Polsri" class="w-11 h-11 rounded-xl bg-slate-800 border border-slate-700 flex items-center justify-center text-slate-300 hover:text-amber-400 hover:border-amber-400/40 transition" href="https://youtube.com/@TODO_POLSRI" target="_blank" rel="noopener noreferrer">
              <i class="fa-brands fa-youtube text-sm" aria-hidden="true"></i>
            </a>
            <a aria-label="Facebook Polsri (placeholder)" title="TODO: Isi URL Facebook resmi Polsri" class="w-11 h-11 rounded-xl bg-slate-800 border border-slate-700 flex items-center justify-center text-slate-300 hover:text-amber-400 hover:border-amber-400/40 transition" href="https://facebook.com/TODO_POLSRI" target="_blank" rel="noopener noreferrer">
              <i class="fa-brands fa-facebook-f text-sm" aria-hidden="true"></i>
            </a>
            <a aria-label="X Polsri (placeholder)" title="TODO: Isi URL X resmi Polsri" class="w-11 h-11 rounded-xl bg-slate-800 border border-slate-700 flex items-center justify-center text-slate-300 hover:text-amber-400 hover:border-amber-400/40 transition" href="https://x.com/TODO_POLSRI" target="_blank" rel="noopener noreferrer">
              <i class="fa-brands fa-x-twitter text-sm" aria-hidden="true"></i>
            </a>
          </div>
        </div>

        <!-- Quick Links -->
        <div class="lg:col-span-2">
          <h2 class="text-sm font-bold text-white uppercase tracking-wider mb-3 border-l-2 border-amber-500 pl-2.5">
            Tautan Cepat
          </h2>
          <ul class="space-y-0.5 text-xs text-slate-300">
            <li><a class="inline-flex items-center min-h-[44px] hover:text-amber-400 transition" href="<?= base_url() ?>">Beranda Utama</a></li>
            <li><a class="inline-flex items-center min-h-[44px] hover:text-amber-400 transition" href="<?= base_url('beasiswa') ?>">Portal Beasiswa</a></li>
            <li><a class="inline-flex items-center min-h-[44px] hover:text-amber-400 transition" href="<?= base_url('prestasi') ?>">Prestasi Mahasiswa</a></li>
            <li><a class="inline-flex items-center min-h-[44px] hover:text-amber-400 transition" href="<?= base_url('organisasi') ?>">Organisasi (Ormawa)</a></li>
            <li><a class="inline-flex items-center min-h-[44px] hover:text-amber-400 transition" href="<?= base_url('download') ?>">Arsip &amp; Formulir</a></li>
          </ul>
        </div>

        <!-- Layanan & Bantuan -->
        <div class="lg:col-span-2">
          <h2 class="text-sm font-bold text-white uppercase tracking-wider mb-3 border-l-2 border-amber-500 pl-2.5">
            Layanan
          </h2>
          <ul class="space-y-0.5 text-xs text-slate-300">
            <li><a class="inline-flex items-center min-h-[44px] hover:text-amber-400 transition" href="<?= base_url('program') ?>">Surat Rekomendasi</a></li>
            <li><a class="inline-flex items-center min-h-[44px] hover:text-amber-400 transition" href="<?= base_url('organisasi') ?>">Legalitas Kegiatan</a></li>
            <li><a class="inline-flex items-center min-h-[44px] hover:text-amber-400 transition" href="<?= base_url('program') ?>">Konseling Mahasiswa</a></li>
            <li><a class="inline-flex items-center min-h-[44px] hover:text-amber-400 transition" href="<?= esc($urlTracer) ?>" target="_blank" rel="noopener noreferrer">Tracer Study IKA</a></li>
            <!-- TODO: route /kontak sebelumnya 404 (belum tersedia di Routes.php); lengkapi halaman kontak sebelum mengarahkannya ke /kontak -->
            <li><a class="inline-flex items-center min-h-[44px] hover:text-amber-400 transition" href="#" title="TODO: Halaman kontak belum tersedia">Pusat Bantuan</a></li>
          </ul>
        </div>

        <!-- Kontak Kampus -->
        <div class="lg:col-span-3">
          <h2 class="text-sm font-bold text-white uppercase tracking-wider mb-4 border-l-2 border-amber-500 pl-2.5">
            Kontak Kampus
          </h2>
          <ul class="space-y-3 text-xs text-slate-300">
            <li class="flex items-start gap-2.5">
              <i class="fa-solid fa-location-dot text-amber-500 mt-0.5" aria-hidden="true"></i>
              <span>Jl. Srijaya Negara, Bukit Besar, Palembang, Sumatera Selatan 30139</span>
            </li>
            <li class="flex items-center gap-2.5">
              <i class="fa-solid fa-phone text-amber-500" aria-hidden="true"></i>
              <span>(0711) 353414</span>
            </li>
            <li class="flex items-center gap-2.5">
              <i class="fa-solid fa-envelope text-amber-500" aria-hidden="true"></i>
              <span>kemahasiswaan@polsri.ac.id</span>
            </li>
            <li class="flex items-center gap-2.5">
              <i class="fa-solid fa-globe text-amber-500" aria-hidden="true"></i>
              <span>https://www.polsri.ac.id</span>
            </li>
          </ul>
        </div>
      </div>

      <!-- Copyright Divider -->
      <div class="mt-12 pt-8 border-t border-slate-800 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-300">
        <p>© <?= date('Y') ?> Bagian Kemahasiswaan - Politeknik Negeri Sriwijaya. Seluruh Hak Cipta Dilindungi.</p>
        <div class="flex flex-wrap items-center gap-6">
          <!-- TODO: buat halaman Kebijakan Privasi, Syarat & Ketentuan, serta Peta Situs HTML -->
          <a class="inline-flex items-center min-h-[44px] text-slate-300 hover:text-amber-400 transition" href="#">Kebijakan Privasi</a>
          <a class="inline-flex items-center min-h-[44px] text-slate-300 hover:text-amber-400 transition" href="#">Syarat &amp; Ketentuan</a>
          <a class="inline-flex items-center min-h-[44px] text-slate-300 hover:text-amber-400 transition" href="#">Peta Situs</a>
        </div>
      </div>
    </div>
  </footer>
  <!-- END: MainFooter -->

  <!-- Back to Top Luxury Button -->
  <button id="luxBackToTop" type="button" aria-label="Kembali ke atas" title="Kembali ke atas">
    <svg class="lux-ring" viewBox="0 0 46 46" aria-hidden="true">
      <circle cx="23" cy="23" r="20" fill="none" stroke="rgba(255,255,255,0.12)" stroke-width="2"></circle>
      <circle id="luxRingProgress" cx="23" cy="23" r="20" fill="none" stroke="#F59E0B" stroke-width="2.2" stroke-linecap="round" stroke-dasharray="125.66" stroke-dashoffset="125.66"></circle>
    </svg>
    <i class="fa-solid fa-arrow-up text-xs relative z-10"></i>
  </button>

  <script>
  (() => {
    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // 1. Mobile Menu Drawer Toggle (smooth CSS drawer)
    const btnMobile = document.getElementById('btn-mobile');
    const mobileNav = document.getElementById('mobile-nav');
    if (btnMobile && mobileNav) {
      btnMobile.addEventListener('click', () => {
        const isOpen = mobileNav.classList.toggle('is-open');
        btnMobile.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        const icon = btnMobile.querySelector('i');
        if (icon) {
          icon.classList.toggle('fa-bars', !isOpen);
          icon.classList.toggle('fa-xmark', isOpen);
        }
      });
    }

    // 2. Scroll Progress, Header Elevation & Back-to-Top Ring
    const bar = document.getElementById('scroll-progress');
    const header = document.querySelector('header.glass-nav');
    const backToTop = document.getElementById('luxBackToTop');
    const ringProgress = document.getElementById('luxRingProgress');
    const ringCirc = 125.66;

    let scrollTicking = false;
    const updateScrollUI = () => {
      scrollTicking = false;
      const y = window.scrollY || window.pageYOffset || 0;
      const maxScroll = Math.max(1, document.documentElement.scrollHeight - window.innerHeight);
      const pct = Math.min(100, Math.max(0, (y / maxScroll) * 100));

      if (bar) bar.style.width = pct + '%';
      if (header) header.classList.toggle('is-scrolled', y > 24);
      if (backToTop) backToTop.classList.toggle('is-visible', y > 360);
      if (ringProgress) {
        ringProgress.style.strokeDashoffset = (ringCirc - (pct / 100) * ringCirc).toFixed(2);
      }
    };

    window.addEventListener('scroll', () => {
      if (!scrollTicking) {
        scrollTicking = true;
        window.requestAnimationFrame(updateScrollUI);
      }
    }, { passive: true });
    updateScrollUI();

    if (backToTop) {
      backToTop.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: prefersReduced ? 'auto' : 'smooth' });
      });
    }

    // 3. Theme toggle (persisted in localStorage)
    const themeBtn = document.getElementById('themeToggleBtn');
    const syncThemeBtn = () => {
      const isDark = document.documentElement.classList.contains('dark');
      document.documentElement.style.colorScheme = isDark ? 'dark' : 'light';
      if (themeBtn) {
        themeBtn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
        themeBtn.setAttribute('title', isDark ? 'Ganti ke mode terang' : 'Ganti ke mode gelap');
        const icon = themeBtn.querySelector('i');
        if (icon) {
          icon.classList.toggle('fa-moon', !isDark);
          icon.classList.toggle('fa-sun', isDark);
        }
      }
    };
    syncThemeBtn();

    window.toggleTheme = () => {
      const isDark = document.documentElement.classList.toggle('dark');
      try {
        localStorage.setItem('polsri_theme', isDark ? 'dark' : 'light');
      } catch (e) {}
      syncThemeBtn();
    };

    // 4. Scroll-Triggered Luxury Reveal & Pointer Spotlight
    if (!prefersReduced) {
      // Auto-tag common cards/sections if not explicitly tagged
      const autoSelectors = [
        '.service-card',
        '.news-card',
        '.pcard',
        '.clean-card',
        '.gallery-card',
        '.alumni-card',
        '.clean-post-card',
        '.document-item',
        'footer .grid > div'
      ];

      autoSelectors.forEach((sel) => {
        document.querySelectorAll(sel).forEach((el) => {
          if (!el.hasAttribute('data-lux') && !el.closest('[data-lux-skip]')) {
            el.setAttribute('data-lux', 'up');
          }
          if (!el.classList.contains('lux-spotlight') && !el.matches('footer .grid > div, .document-item')) {
            el.classList.add('lux-spotlight');
          }
        });
      });

      // Assign smart stagger per parent container
      const grouped = new Map();
      document.querySelectorAll('[data-lux]').forEach((el) => {
        const parent = el.parentElement || document.body;
        const idx = grouped.get(parent) || 0;
        if (!el.style.getPropertyValue('--lux-delay')) {
          const delay = Math.min(idx % 6, 5) * 75;
          el.style.setProperty('--lux-delay', delay + 'ms');
        }
        grouped.set(parent, idx + 1);
      });

      const revealEl = (el) => {
        el.classList.add('is-revealed');
      };

      if ('IntersectionObserver' in window) {
        const io = new IntersectionObserver((entries, obs) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              revealEl(entry.target);
              obs.unobserve(entry.target);
            }
          });
        }, { threshold: 0.08, rootMargin: '0px 0px -40px 0px' });

        document.querySelectorAll('[data-lux]').forEach((el) => {
          const rect = el.getBoundingClientRect();
          if (rect.top < window.innerHeight * 0.92) {
            revealEl(el);
          } else {
            io.observe(el);
          }
        });
      } else {
        document.querySelectorAll('[data-lux]').forEach(revealEl);
      }

      // Pointer Spotlight tracking (passive, GPU-friendly)
      document.addEventListener('pointermove', (e) => {
        const card = e.target.closest('.lux-spotlight');
        if (!card) return;
        const rect = card.getBoundingClientRect();
        const x = ((e.clientX - rect.left) / Math.max(1, rect.width)) * 100;
        const y = ((e.clientY - rect.top) / Math.max(1, rect.height)) * 100;
        card.style.setProperty('--mx', x.toFixed(1) + '%');
        card.style.setProperty('--my', y.toFixed(1) + '%');
      }, { passive: true });
    }
  })();
  </script>

  <?= $this->renderSection('scripts') ?>
</body>
</html>
