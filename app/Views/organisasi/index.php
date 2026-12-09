<?= $this->extend('layout/main') ?>

<?= $this->section('head') ?>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
<style>
  .clean-card {
    background: #FFFFFF;
    border: 1px solid #F1F5F9;
    border-radius: 1.5rem;
    transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
  }
  .clean-card:hover {
    transform: translateY(-4px);
    border-color: rgba(255, 204, 0, 0.5);
    box-shadow: 0 16px 32px -8px rgba(15, 23, 42, 0.06);
  }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php
  $items = $items ?? [];

  // Helper untuk menentukan filter kategori ormawa
  $getCategory = function($o) {
      $type = strtoupper($o['type'] ?? '');
      $slug = strtolower($o['slug'] ?? '');
      $name = strtolower($o['name'] ?? '');

      if (in_array($type, ['BEM', 'MPM', 'DPM']) || strpos($slug, 'bem') !== false || strpos($slug, 'mpm') !== false) {
          return 'legislatif';
      }
      if ($type === 'HMJ' || strpos($slug, 'hmj') !== false) {
          return 'hmj';
      }
      if (strpos($slug, 'robot') !== false || strpos($slug, 'pec') !== false || strpos($name, 'penalaran') !== false || strpos($name, 'bahasa') !== false) {
          return 'riset';
      }
      if (strpos($slug, 'olahraga') !== false || strpos($slug, 'seni') !== false || strpos($name, 'harmoni') !== false || strpos($name, 'atletik') !== false) {
          return 'olahraga-seni';
      }
      return 'riset';
  };

  // Sample static data jika DB belum lengkap (palet warna konsisten & profesional)
  $sampleCards = [
      [
          'name'        => 'BEM Polsri',
          'subtitle'    => 'Badan Eksekutif Mahasiswa',
          'category'    => 'legislatif',
          'badge'       => 'EKSEKUTIF',
          'badge_color' => 'bg-slate-100 text-slate-800 border border-slate-200',
          'year'        => '2026/2027',
          'desc'        => 'Induk pelaksana kedaulatan mahasiswa, advokasi kesejahteraan, dan koordinasi pergerakan kampus.',
          'meta'        => 'Kabinet Sinergi',
          'slug'        => 'bem-polsri',
          'icon'        => null,
      ],
      [
          'name'        => 'MPM Polsri',
          'subtitle'    => 'Majelis Permusyawaratan',
          'category'    => 'legislatif',
          'badge'       => 'LEGISLATIF',
          'badge_color' => 'bg-slate-100 text-slate-800 border border-slate-200',
          'year'        => 'Parlemen',
          'desc'        => 'Lembaga tinggi legislatif perwakilan mahasiswa yang memegang fungsi pengawasan, legislasi, dan anggaran.',
          'meta'        => '3 Komisi Dewan',
          'slug'        => 'mpm-polsri',
          'icon'        => null,
      ],
      [
          'name'        => 'UKM Robotika',
          'subtitle'    => 'Riset Otomasi & IoT',
          'category'    => 'riset',
          'badge'       => 'TEKNOLOGI',
          'badge_color' => 'bg-slate-100 text-slate-800 border border-slate-200',
          'year'        => 'Juara KRI',
          'desc'        => 'Pengembangan inovasi robotika, mekanik terapan, dan otomasi industri delegasi Kontes Robot Indonesia.',
          'meta'        => '5 Tim Divisi',
          'slug'        => 'ukm-robotika',
          'icon'        => 'precision_manufacturing',
      ],
      [
          'name'        => 'UKM PEC',
          'subtitle'    => 'Polytechnic English Club',
          'category'    => 'riset',
          'badge'       => 'PENALARAN',
          'badge_color' => 'bg-slate-100 text-slate-800 border border-slate-200',
          'year'        => 'Bahasa & Debat',
          'desc'        => 'Pengasahan skill debat bahasa Inggris, pidato diplomasi, dan speech contest nasional politeknik (IPEC).',
          'meta'        => '4 Cabang Lomba',
          'slug'        => 'ukm-pec',
          'icon'        => 'record_voice_over',
      ],
      [
          'name'        => 'UKM Olahraga',
          'subtitle'    => 'Bakat & Atletik Kampus',
          'category'    => 'olahraga-seni',
          'badge'       => 'OLAHRAGA',
          'badge_color' => 'bg-slate-100 text-slate-800 border border-slate-200',
          'year'        => 'PORSENI',
          'desc'        => 'Menaungi cabang futsal, bulutangkis, bola basket, bola voli, dan catur binaan pelatih profesional.',
          'meta'        => '8 Cabang Aktif',
          'slug'        => 'ukm-olahraga',
          'icon'        => 'sports_soccer',
      ],
      [
          'name'        => 'Harmoni Seni',
          'subtitle'    => 'Paduan Suara & Teater',
          'category'    => 'olahraga-seni',
          'badge'       => 'SENI BUDAYA',
          'badge_color' => 'bg-slate-100 text-slate-800 border border-slate-200',
          'year'        => 'Sanggar & Musik',
          'desc'        => 'Wadah paduan suara, teater modern, grup musik akustik, serta pelestari seni tari khas Sriwijaya.',
          'meta'        => '4 Divisi Seni',
          'slug'        => 'ukm-harmoni-seni',
          'icon'        => 'theater_comedy',
      ],
      [
          'name'        => 'HMJ Teknik Elektro',
          'subtitle'    => 'Listrik, Telekomunikasi, Mekatronika',
          'category'    => 'hmj',
          'badge'       => 'HMJ REKAYASA',
          'badge_color' => 'bg-slate-100 text-slate-800 border border-slate-200',
          'year'        => 'Jurusan Elektro',
          'desc'        => 'Himpunan program studi keteknikan elektro berfokus inovasi sistem kendali PLC dan energi terbarukan.',
          'meta'        => '1,200+ Mahasiswa',
          'slug'        => 'hmj-teknik-elektro',
          'icon'        => 'bolt',
      ],
      [
          'name'        => 'HMJ Administrasi Bisnis',
          'subtitle'    => 'Manajerial & Wirausaha',
          'category'    => 'hmj',
          'badge'       => 'HMJ TATA NIAGA',
          'badge_color' => 'bg-slate-100 text-slate-800 border border-slate-200',
          'year'        => 'Jurusan Bisnis',
          'desc'        => 'Pengembangan kesekretariatan modern, manajemen pemasaran ritel, dan expo kewirausahaan tahunan.',
          'meta'        => '950+ Mahasiswa',
          'slug'        => 'hmj-administrasi-bisnis',
          'icon'        => 'storefront',
      ],
  ];

  // Identifikasi slug yang sudah ada di DB agar tidak bentrok
  $dbSlugs = array_column($items, 'slug');
?>

<!-- BEGIN: Breadcrumb Bar -->
<div class="w-full bg-white border-b border-slate-100 py-3.5">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs font-semibold text-slate-400">
      <a class="hover:text-slate-700 transition flex items-center gap-1.5" href="<?= base_url() ?>">
        <i class="fa-solid fa-house text-[11px] text-slate-400"></i>
        <span>Beranda</span>
      </a>
      <i class="fa-solid fa-chevron-right text-[9px] text-slate-300"></i>
      <span class="text-slate-800 font-bold">Organisasi Mahasiswa (Ormawa)</span>
    </nav>
  </div>
</div>
<!-- END: Breadcrumb Bar -->

<!-- BEGIN: Fresh Hero Banner Ormawa -->
<section class="relative w-full bg-slate-50/50 pt-8 pb-14 border-b border-slate-200 overflow-hidden">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
    <div class="flex flex-col lg:flex-row items-center justify-between gap-10">
      
      <!-- Left Hero Text Content -->
      <div class="max-w-2xl text-left">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-slate-900 text-white font-bold text-[11px] uppercase tracking-wider mb-5">
          <span class="material-symbols-outlined text-[16px]">groups</span>
          <span>LEMBAGA &amp; WADAH KEMAHASISWAAN POLSRI</span>
        </div>

        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-slate-900 tracking-tight leading-[1.15] mb-4">
          Eksplorasi &amp; Kiprah Organisasi Mahasiswa Polsri
        </h1>

        <p class="text-sm sm:text-base text-slate-600 leading-relaxed font-normal mb-8 max-w-xl">
          Pusat inkubasi kepemimpinan, riset vokasi terapan, minat bakat, dan karakter unggul mahasiswa Politeknik Negeri Sriwijaya menuju generasi juara berdaya saing global.
        </p>

        <!-- 3 Quick Metrics Cards (Konsisten & Rapi) -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
          <!-- Stat 1 -->
          <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex items-center gap-3.5">
            <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-800 flex items-center justify-center flex-shrink-0 font-bold">
              <span class="material-symbols-outlined text-[24px]">verified</span>
            </div>
            <div>
              <div class="text-2xl font-black text-slate-900 leading-none">24 UKM</div>
              <div class="text-[11px] font-semibold text-slate-500 mt-1">Unit Kegiatan Aktif</div>
            </div>
          </div>

          <!-- Stat 2 -->
          <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex items-center gap-3.5">
            <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-800 flex items-center justify-center flex-shrink-0 font-bold">
              <span class="material-symbols-outlined text-[24px]">account_balance</span>
            </div>
            <div>
              <div class="text-2xl font-black text-slate-900 leading-none">8 HMJ</div>
              <div class="text-[11px] font-semibold text-slate-500 mt-1">Himpunan Jurusan</div>
            </div>
          </div>

          <!-- Stat 3 -->
          <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex items-center gap-3.5">
            <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-800 flex items-center justify-center flex-shrink-0 font-bold">
              <span class="material-symbols-outlined text-[24px]">gavel</span>
            </div>
            <div>
              <div class="text-2xl font-black text-slate-900 leading-none">2 Lembaga</div>
              <div class="text-[11px] font-semibold text-slate-500 mt-1">BEM &amp; MPM Polsri</div>
            </div>
          </div>
        </div>
      </div>

      <!-- Right Hero Visual Card -->
      <div class="relative w-full sm:w-auto flex justify-center">
        <div class="relative bg-white p-8 rounded-3xl border border-slate-200 shadow-xl flex flex-col items-center text-center max-w-sm">
          <div class="w-36 h-36 relative flex items-center justify-center mb-4 p-2 bg-slate-50 rounded-2xl border border-slate-200">
            <img alt="Logo Resmi Polsri" width="112" height="112" decoding="async" class="w-28 h-28 object-contain drop-shadow-md" src="<?= base_url('img/logo-polsri.png') ?>" onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/e/e0/Logo_Politeknik_Negeri_Sriwijaya.png'">
          </div>
          <span class="inline-block px-3 py-1 bg-slate-100 text-slate-800 text-[11px] font-bold uppercase rounded-full tracking-wider mb-2 border border-slate-200">Keluarga Besar Ormawa</span>
          <h2 class="text-lg font-extrabold text-slate-900">Politeknik Negeri Sriwijaya</h2>
          <p class="text-xs text-slate-500 mt-1">Wadah Resmi Kolaborasi &amp; Pergerakan Mahasiswa Terpadu</p>
          <div class="mt-5 pt-4 border-t border-slate-100 w-full flex items-center justify-around text-xs font-bold text-slate-700">
            <span class="flex items-center gap-1.5"><i class="fa-solid fa-circle-check text-emerald-600"></i> Legalitas SK</span>
            <span class="text-slate-300">•</span>
            <span class="flex items-center gap-1.5"><i class="fa-solid fa-shield text-[#005BAC]"></i> Vokasi Juara</span>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>
<!-- END: Fresh Hero Banner Ormawa -->

<!-- BEGIN: Direktori Rumpun Ormawa (Tabs & Kartu Visual Bersih) -->
<section class="w-full py-14 lg:py-20 bg-white border-t border-b border-slate-200">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    
    <!-- Section Header & Filter Tabs -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10">
      <div>
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-100 text-slate-800 border border-slate-200 text-[11px] font-bold uppercase tracking-wider mb-2">
          <span class="material-symbols-outlined text-[15px]">apps</span>
          DIREKTORI RESMI
        </span>
        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Rumpun Organisasi &amp; UKM</h2>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">Eksplorasi profil kepengurusan, divisi, dan program kerja aktif.</p>
      </div>

      <!-- Filter Segmented Tabs -->
      <div class="inline-flex p-1.5 bg-slate-100 rounded-2xl max-w-full overflow-x-auto gap-1 border border-slate-200">
        <button type="button" class="filter-tab min-h-[44px] px-4 py-2 rounded-xl text-xs font-bold transition-all bg-slate-900 text-white shadow-sm" data-filter="all">
          Semua
        </button>
        <button type="button" class="filter-tab min-h-[44px] px-4 py-2 rounded-xl text-xs font-bold transition-all text-slate-600 hover:text-slate-900" data-filter="legislatif">
          BEM &amp; MPM
        </button>
        <button type="button" class="filter-tab min-h-[44px] px-4 py-2 rounded-xl text-xs font-bold transition-all text-slate-600 hover:text-slate-900" data-filter="riset">
          UKM Penalaran &amp; Riset
        </button>
        <button type="button" class="filter-tab min-h-[44px] px-4 py-2 rounded-xl text-xs font-bold transition-all text-slate-600 hover:text-slate-900" data-filter="olahraga-seni">
          UKM Olahraga &amp; Seni
        </button>
        <button type="button" class="filter-tab min-h-[44px] px-4 py-2 rounded-xl text-xs font-bold transition-all text-slate-600 hover:text-slate-900" data-filter="hmj">
          Himpunan Jurusan
        </button>
      </div>
    </div>

    <!-- Direktori Cards Grid (Lapang, Terstruktur, Visual) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6" id="ormawa-card-grid">

      <!-- Dynamic DB Items -->
      <?php foreach ($items as $o): ?>
        <?php $cat = $getCategory($o); ?>
        <div class="clean-card p-6 flex flex-col justify-between ormawa-item" data-category="<?= esc($cat) ?>">
          <div>
            <div class="flex items-center justify-between mb-4">
              <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-slate-100 text-slate-800 border border-slate-200">
                <?= esc($o['type'] ?? 'ORMAWA') ?>
              </span>
              <span class="text-xs text-slate-400 font-semibold">Aktif</span>
            </div>
            
            <div class="flex items-center gap-3.5 mb-4">
              <div class="w-14 h-14 rounded-2xl bg-slate-50 p-2 border border-slate-200 flex items-center justify-center flex-shrink-0">
                <?php if (!empty($o['logo'])): ?>
                  <img src="<?= esc(base_url($o['logo'])) ?>" alt="Logo <?= esc($o['name']) ?>" width="40" height="40" loading="lazy" decoding="async" class="w-full h-full object-contain">
                <?php else: ?>
                  <img src="<?= base_url('img/logo-polsri.png') ?>" alt="Logo <?= esc($o['name']) ?>" width="40" height="40" loading="lazy" decoding="async" class="w-full h-full object-contain" onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/e/e0/Logo_Politeknik_Negeri_Sriwijaya.png'">
                <?php endif; ?>
              </div>
              <div>
                <a href="<?= base_url('organisasi/' . ($o['slug'] ?? '')) ?>" target="_blank" rel="noopener noreferrer" class="hover:text-[#005BAC] transition-colors">
                  <h3 class="text-base font-extrabold text-slate-900"><?= esc($o['name']) ?></h3>
                </a>
                <span class="text-[11px] text-slate-400 font-medium"><?= esc($o['type'] ?? 'Organisasi') ?></span>
              </div>
            </div>

            <p class="text-xs text-slate-500 leading-relaxed mb-4 line-clamp-3">
              <?= esc($o['description'] ?? 'Himpunan mahasiswa pembina kompetensi, kreasi, dan penalaran akademik.') ?>
            </p>
          </div>

          <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
            <span class="text-[11px] font-bold text-slate-400">Polsri</span>
            <a class="text-xs font-bold text-[#005BAC] hover:text-slate-900 flex items-center gap-1 transition-colors" href="<?= base_url('organisasi/' . ($o['slug'] ?? '')) ?>" target="_blank" rel="noopener noreferrer">
              Lihat Profil <i class="fa-solid fa-arrow-up-right-from-square text-[9px] ml-0.5"></i>
            </a>
          </div>
        </div>
      <?php endforeach; ?>

      <!-- Sample Directory Cards -->
      <?php foreach ($sampleCards as $sc): ?>
        <?php if (in_array($sc['slug'], $dbSlugs)) continue; ?>
        <div class="clean-card p-6 flex flex-col justify-between ormawa-item" data-category="<?= esc($sc['category']) ?>">
          <div>
            <div class="flex items-center justify-between mb-4">
              <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase <?= esc($sc['badge_color']) ?>">
                <?= esc($sc['badge']) ?>
              </span>
              <span class="text-xs text-slate-400 font-semibold"><?= esc($sc['year']) ?></span>
            </div>

            <div class="flex items-center gap-3.5 mb-4">
              <div class="w-14 h-14 rounded-2xl bg-amber-50 p-2 border border-amber-100 flex items-center justify-center flex-shrink-0">
                <?php if ($sc['icon']): ?>
                  <span class="material-symbols-outlined text-[28px] text-amber-700" aria-hidden="true"><?= esc($sc['icon']) ?></span>
                <?php else: ?>
                  <img alt="Logo <?= esc($sc['name']) ?>" width="40" height="40" loading="lazy" decoding="async" class="w-full h-full object-contain" src="<?= base_url('img/logo-polsri.png') ?>" onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/e/e0/Logo_Politeknik_Negeri_Sriwijaya.png'">
                <?php endif; ?>
              </div>
              <div>
                <a href="<?= base_url('organisasi/' . esc($sc['slug'])) ?>" target="_blank" rel="noopener noreferrer" class="hover:text-amber-600 transition-colors">
                  <h3 class="text-base font-extrabold text-slate-900"><?= esc($sc['name']) ?></h3>
                </a>
                <span class="text-[11px] text-slate-400 font-medium"><?= esc($sc['subtitle']) ?></span>
              </div>
            </div>

            <p class="text-xs text-slate-500 leading-relaxed mb-4">
              <?= esc($sc['desc']) ?>
            </p>
          </div>

          <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
            <span class="text-[11px] font-bold text-slate-500"><?= esc($sc['meta']) ?></span>
            <a class="text-xs font-bold text-amber-600 hover:text-slate-900 flex items-center gap-1 transition-colors" href="<?= base_url('organisasi/' . esc($sc['slug'])) ?>" target="_blank" rel="noopener noreferrer">
              Lihat Profil (Tab Baru) <i class="fa-solid fa-arrow-up-right-from-square text-[9px] ml-0.5"></i>
            </a>
          </div>
        </div>
      <?php endforeach; ?>

    </div>

  </div>
</section>
<!-- END: Direktori Rumpun Ormawa -->

<!-- BEGIN: Dokumentasi Aktual & Berita Ormawa (Visual Image Cards) -->
<section class="w-full py-14 lg:py-20 bg-[#FAFAFB]">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
      <div>
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-100 text-slate-800 border border-slate-200 text-[11px] font-extrabold uppercase tracking-wider mb-2">
          <span class="material-symbols-outlined text-[15px] text-[#005BAC]">photo_camera</span>
          AKTIVITAS &amp; KIPRAH
        </span>
        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Dokumentasi Kegiatan Ormawa</h2>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">Potret dinamika kepengurusan, pelatihan, dan kolaborasi mahasiswa Polsri.</p>
      </div>

      <a class="inline-flex items-center gap-2 text-xs font-bold text-slate-800 hover:text-[#005BAC] transition" href="<?= base_url('galeri') ?>">
        <span>Lihat Semua Berita</span>
        <i class="fa-solid fa-arrow-right text-[11px]"></i>
      </a>
    </div>

    <!-- 3 Visual Photo Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
      
      <!-- Article Card 1 -->
      <article class="clean-card overflow-hidden flex flex-col group">
        <div class="relative w-full h-52 overflow-hidden bg-slate-100">
          <img alt="Pelantikan resmi serentak pengurus Ormawa Polsri" width="640" height="360" loading="lazy" decoding="async" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="https://images.unsplash.com/photo-1523580494863-6f3031224c94?auto=format&fit=crop&w=800&q=80">
          <div class="absolute top-3.5 left-3.5">
            <span class="px-3 py-1 rounded-full bg-slate-900/90 backdrop-blur-sm text-white font-extrabold text-[10px] uppercase tracking-wider">
              LEGISLATIF &amp; EKSEKUTIF
            </span>
          </div>
        </div>
        <div class="p-6 flex flex-col flex-1 justify-between">
          <div>
            <div class="flex items-center gap-2 text-[11px] font-bold text-slate-400 mb-2">
              <span class="text-[#005BAC] uppercase font-extrabold">KAMPUS UTAMA</span>
              <span>•</span>
              <span>04 MAR 2026</span>
            </div>
            <h3 class="text-base font-extrabold text-slate-900 group-hover:text-[#005BAC] transition-colors mb-2 leading-snug">
              Pelantikan Serentak Pengurus Ormawa Polsri Periode 2026/2027
            </h3>
            <p class="text-xs text-slate-500 line-clamp-2 leading-relaxed mb-5">
              Pengukuhan resmi seluruh pengurus BEM, MPM, HMJ, serta 24 UKM dalam semangat integrasi dan sinergi vokasi unggul.
            </p>
          </div>
          <a class="inline-flex items-center gap-2 text-xs font-bold text-slate-900 group-hover:text-[#005BAC] transition-colors" href="<?= base_url('post/pelantikan-serentak-pengurus-ormawa-2026') ?>">
            <span>BACA DOKUMENTASI</span>
            <i class="fa-solid fa-arrow-right text-[10px] group-hover:translate-x-1 transition-transform"></i>
          </a>
        </div>
      </article>

      <!-- Article Card 2 -->
      <article class="clean-card overflow-hidden flex flex-col group">
        <div class="relative w-full h-52 overflow-hidden bg-slate-100">
          <img alt="Pelatihan kepemimpinan LKMM-TM Polsri" width="640" height="360" loading="lazy" decoding="async" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=800&q=80">
          <div class="absolute top-3.5 left-3.5">
            <span class="px-3 py-1 rounded-full bg-slate-900/90 backdrop-blur-sm text-white font-extrabold text-[10px] uppercase tracking-wider">
              KEPEMIMPINAN
            </span>
          </div>
        </div>
        <div class="p-6 flex flex-col flex-1 justify-between">
          <div>
            <div class="flex items-center gap-2 text-[11px] font-bold text-slate-400 mb-2">
              <span class="text-[#005BAC] uppercase font-extrabold">PELATIHAN</span>
              <span>•</span>
              <span>28 FEB 2026</span>
            </div>
            <h3 class="text-base font-extrabold text-slate-900 group-hover:text-[#005BAC] transition-colors mb-2 leading-snug">
              Latihan Keterampilan Manajemen Mahasiswa (LKMM-TM) 2026
            </h3>
            <p class="text-xs text-slate-500 line-clamp-2 leading-relaxed mb-5">
              Penggemblengan 120 delegasi terpilih mengenai strategic thinking, manajemen krisis, dan kepemimpinan adaptif.
            </p>
          </div>
          <a class="inline-flex items-center gap-2 text-xs font-bold text-slate-900 group-hover:text-[#005BAC] transition-colors" href="<?= base_url('post/lkmm-tm-polsri-2026') ?>">
            <span>BACA DOKUMENTASI</span>
            <i class="fa-solid fa-arrow-right text-[10px] group-hover:translate-x-1 transition-transform"></i>
          </a>
        </div>
      </article>

      <!-- Article Card 3 -->
      <article class="clean-card overflow-hidden flex flex-col group">
        <div class="relative w-full h-52 overflow-hidden bg-slate-100">
          <img alt="Rapat koordinasi pimpinan ormawa Polsri" width="640" height="360" loading="lazy" decoding="async" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=800&q=80">
          <div class="absolute top-3.5 left-3.5">
            <span class="px-3 py-1 rounded-full bg-slate-900/90 backdrop-blur-sm text-white font-extrabold text-[10px] uppercase tracking-wider">
              KONSOLIDASI
            </span>
          </div>
        </div>
        <div class="p-6 flex flex-col flex-1 justify-between">
          <div>
            <div class="flex items-center gap-2 text-[11px] font-bold text-slate-400 mb-2">
              <span class="text-[#005BAC] uppercase font-extrabold">KOORDINASI</span>
              <span>•</span>
              <span>15 FEB 2026</span>
            </div>
            <h3 class="text-base font-extrabold text-slate-900 group-hover:text-[#005BAC] transition-colors mb-2 leading-snug">
              Sinkronisasi Kalender Kerja &amp; Evaluasi Anggaran Ormawa
            </h3>
            <p class="text-xs text-slate-500 line-clamp-2 leading-relaxed mb-5">
              Konsolidasi terpadu mencegah tumpang tindih program kerja dan penyerapan dana pembinaan kegiatan tepat sasaran.
            </p>
          </div>
          <a class="inline-flex items-center gap-2 text-xs font-bold text-slate-900 group-hover:text-[#005BAC] transition-colors" href="<?= base_url('post/sinkronisasi-kalender-kerja-ormawa-2026') ?>">
            <span>BACA DOKUMENTASI</span>
            <i class="fa-solid fa-arrow-right text-[10px] group-hover:translate-x-1 transition-transform"></i>
          </a>
        </div>
      </article>

    </div>

  </div>
</section>
<!-- END: Dokumentasi Aktual & Berita Ormawa -->

<!-- BEGIN: Bar Akses Administrasi Ormawa di Bagian Bawah -->
<section class="w-full py-10 bg-white border-t border-slate-100">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="lux-banner-glow relative overflow-hidden rounded-3xl bg-slate-900 text-white p-7 sm:p-9 shadow-lg flex flex-col lg:flex-row items-center justify-between gap-6">
      <div class="relative z-10 max-w-xl">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 text-slate-200 border border-white/15 font-extrabold text-[10px] uppercase tracking-wider mb-2.5">
          <span class="material-symbols-outlined text-[14px]">task_alt</span>
          <span>LAYANAN ADMINISTRASI DIGITAL</span>
        </div>
        <h3 class="text-xl sm:text-2xl font-black text-white mb-1.5">
          Butuh Sertifikat Kegiatan atau Legalitas SK?
        </h3>
        <p class="text-xs sm:text-sm text-slate-300 font-normal leading-relaxed">
          Pengurus Ormawa dapat mengajukan penomoran sertifikat kegiatan resmi, legalitas kepanitiaan, serta unduh SK kepengurusan secara terpadu.
        </p>
      </div>
      <div class="relative z-10 flex flex-wrap items-center gap-3 w-full lg:w-auto">
        <a class="flex-1 sm:flex-initial inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-[#005BAC] hover:bg-[#004D91] text-white text-xs font-black transition-all shadow-md" href="<?= base_url('program') ?>">
          <span class="material-symbols-outlined text-[18px]">verified</span>
          <span>Ajukan Sertifikat Ormawa</span>
        </a>
        <a class="flex-1 sm:flex-initial inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-bold transition-all border border-slate-700" href="<?= base_url('download') ?>">
          <span class="material-symbols-outlined text-[18px]">download</span>
          <span>Unduh SK Kepengurusan</span>
        </a>
      </div>
    </div>
  </div>
</section>
<!-- END: Bar Akses Administrasi Ormawa -->

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
  document.addEventListener("DOMContentLoaded", () => {
    const tabs = document.querySelectorAll(".filter-tab");
    const cards = document.querySelectorAll(".ormawa-item");

    tabs.forEach(tab => {
      tab.addEventListener("click", () => {
        const filter = tab.getAttribute("data-filter");

        // Set active button state
        tabs.forEach(t => {
          t.classList.remove("bg-slate-900", "text-white", "shadow-sm");
          t.classList.add("text-slate-600");
        });
        tab.classList.add("bg-slate-900", "text-white", "shadow-sm");
        tab.classList.remove("text-slate-600");

        // Filter cards smoothly
        let visibleIdx = 0;
        cards.forEach(card => {
          const category = card.getAttribute("data-category");
          if (filter === "all" || category === filter) {
            card.style.display = "flex";
            card.style.opacity = "";
            card.classList.remove("lux-filter-enter");
            void card.offsetWidth;
            card.style.animationDelay = (Math.min(visibleIdx, 5) * 50) + "ms";
            card.classList.add("lux-filter-enter", "is-revealed");
            visibleIdx++;
          } else {
            card.style.display = "none";
          }
        });
      });
    });
  });
</script>
<?= $this->endSection() ?>
