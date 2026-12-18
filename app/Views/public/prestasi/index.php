<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<?php
$asset = function (string $path): string {
    return resolve_media_url($path);
};

$fmtDate = function($ts){
    if(empty($ts)) return '';
    $t = strtotime((string)$ts);
    return $t ? date('d M Y', $t) : '';
};

$rows        = (array) ($rows ?? []);
$excelConfig = (array) ($excelConfig ?? []);
$sheetUrl    = trim((string) ($excelConfig['sheet_url'] ?? ''));
$sheetTitle  = trim((string) ($excelConfig['sheet_title'] ?? 'Input Data Prestasi Mahasiswa (Excel / Google Sheets)'));
$sheetNote   = trim((string) ($excelConfig['sheet_note'] ?? ''));
$sheetActive = ! array_key_exists('is_active', $excelConfig) || ! empty($excelConfig['is_active']);
$isAdminUser = in_array((string) (session('user.role') ?? ''), ['admin', 'wadir'], true);

// Data prestasi dari database
$defaultAchievements = [];
$achievements = !empty($rows) ? $rows : [];

$totalCount = count($achievements);
$spotlight = $achievements[0] ?? null;
?>

<!-- BEGIN: Breadcrumb & Hero Prestasi Banner -->
<section class="bg-gradient-to-b from-slate-50 via-white to-white border-b border-slate-200/80 pt-6 pb-10">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
    <!-- Breadcrumb -->
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs font-semibold text-slate-500 mb-6">
      <a class="hover:text-amber-600 transition flex items-center gap-1.5" href="<?= base_url() ?>">
        <i class="fa-solid fa-house text-slate-400 text-[11px]"></i>
        <span>Beranda</span>
      </a>
      <i class="fa-solid fa-chevron-right text-[10px] text-slate-400"></i>
      <span class="text-slate-900 font-bold">Prestasi Mahasiswa</span>
    </nav>

    <!-- Banner Sorotan Prestasi Unggulan -->
    <div data-lux-hero style="--lux-delay: 60ms;" class="lux-banner-glow relative overflow-hidden rounded-3xl bg-slate-950 text-white p-6 sm:p-8 lg:p-10 shadow-xl border border-slate-800 flex flex-col lg:flex-row items-center justify-between gap-8">
      <div class="relative z-10 max-w-2xl">
        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-extrabold uppercase tracking-wider bg-[#ffcc00] text-slate-950 mb-4 shadow-sm">
          <i class="fa-solid fa-star text-xs"></i>
          <span>Prestasi Unggulan Terkini</span>
        </div>
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight text-white leading-tight mb-3">
          Direktori Prestasi Mahasiswa Polsri
        </h1>
        <p class="text-sm sm:text-base text-slate-300 font-normal leading-relaxed mb-6">
          Dokumentasi rekam jejak juara, prestasi akademik, bakat minat, serta talenta mahasiswa Politeknik Negeri Sriwijaya di tingkat regional, nasional, dan internasional.
        </p>
        <div class="flex flex-wrap items-center gap-4 text-xs font-semibold text-slate-300">
          <div class="flex items-center gap-2 bg-slate-900/90 border border-slate-800 px-3.5 py-2 rounded-xl">
            <i class="fa-solid fa-trophy text-[#ffcc00]"></i>
            <span>150+ Medali Nasional (2026)</span>
          </div>
          <div class="flex items-center gap-2 bg-slate-900/90 border border-slate-800 px-3.5 py-2 rounded-xl">
            <i class="fa-solid fa-earth-americas text-sky-400"></i>
            <span>45+ Rekognisi Internasional</span>
          </div>
          <?php if ($sheetActive): ?>
            <a href="<?= $sheetUrl !== '' ? esc($sheetUrl) : '#input-prestasi-excel' ?>"
               <?= $sheetUrl !== '' ? 'target="_blank" rel="noopener noreferrer"' : '' ?>
               class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#ffcc00] hover:bg-amber-300 text-slate-950 font-extrabold text-xs shadow-sm transition">
              <i class="fa-solid fa-file-excel"></i>
              <span>Input Data Prestasi (Excel)</span>
              <?php if ($sheetUrl !== ''): ?>
                <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
              <?php endif; ?>
            </a>
          <?php endif; ?>
        </div>
      </div>

      <!-- Quick Spotlight Widget inside banner -->
      <div class="relative flex-shrink-0 w-full lg:w-96 rounded-2xl bg-slate-900/90 border border-slate-800 p-5 shadow-inner">
        <?php if (!empty($spotlight)): ?>
        <div class="flex items-center justify-between text-xs text-slate-400 mb-2.5">
          <span class="text-[#ffcc00] font-bold uppercase tracking-wider text-[11px]">
            <i class="fa-solid fa-award mr-1"></i> Highlight Terbaru
          </span>
          <span><?= esc($fmtDate($spotlight['event_date'] ?? $spotlight['created_at'] ?? '')) ?></span>
        </div>
        <h2 class="text-base font-bold text-white mb-1.5 leading-snug line-clamp-1">
          <?= esc(format_title_case($spotlight['title'] ?? '')) ?>
        </h2>
        <p class="text-xs text-slate-300 mb-3 leading-relaxed line-clamp-2">
          <?= esc(safe_excerpt($spotlight['excerpt'] ?? '', $spotlight['content'] ?? '', 'Prestasi membanggakan delegasi mahasiswa Politeknik Negeri Sriwijaya.')) ?>
        </p>
        <div class="flex items-center justify-between pt-3 border-t border-slate-800">
          <span class="text-[11px] font-bold text-emerald-400 flex items-center gap-1.5">
            <i class="fa-solid fa-circle-check"></i> Terverifikasi Puspresnas
          </span>
          <a class="text-xs font-bold text-[#ffcc00] hover:underline flex items-center gap-1" href="<?= base_url('prestasi/' . ($spotlight['slug'] ?? $spotlight['id'] ?? '')) ?>">
            Lihat <i class="fa-solid fa-arrow-right text-[10px]"></i>
          </a>
        </div>
        <?php else: ?>
        <div class="text-center py-6">
          <i class="fa-solid fa-trophy text-3xl text-amber-500/40 mb-2"></i>
          <p class="text-xs text-slate-400">Belum ada highlight prestasi terkini.</p>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>
<!-- END: Breadcrumb & Hero Prestasi Banner -->

<!-- BEGIN: Prestasi Directory Main Section -->
<div class="relative py-12 lg:py-16 bg-white flex-1">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">

    <?php if ($sheetActive): ?>
      <!-- Portal Input Data Prestasi Mahasiswa via Excel / Google Sheets -->
      <section id="input-prestasi-excel" class="mb-10 rounded-3xl border border-slate-200 bg-slate-50/80 p-6 sm:p-7 shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <div class="space-y-2 max-w-3xl">
          <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-800 text-[11px] font-extrabold uppercase tracking-wider">
            <i class="fa-solid fa-file-excel"></i>
            <span>Pendataan Mahasiswa · Google Sheets / Excel</span>
          </div>
          <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
            <?= esc($sheetTitle) ?>
          </h2>
          <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
            <?= esc($sheetNote) ?>
          </p>
          <?php if ($sheetUrl === ''): ?>
            <p class="text-xs font-semibold text-amber-800 bg-amber-50 border border-amber-200 rounded-xl px-3.5 py-2 inline-block">
              Tautan spreadsheet Excel sedang disiapkan oleh Admin Kemahasiswaan.
              <?php if ($isAdminUser): ?>
                <a href="<?= base_url('admin/prestasi#excel-link-card') ?>" class="underline font-bold text-[#005BAC] ml-1">Atur Link Excel di Admin →</a>
              <?php endif; ?>
            </p>
          <?php endif; ?>
        </div>

        <div class="flex flex-wrap items-center gap-3 shrink-0">
          <?php if ($sheetUrl !== ''): ?>
            <a href="<?= esc($sheetUrl) ?>" target="_blank" rel="noopener noreferrer"
               class="inline-flex items-center gap-2 min-h-[44px] px-5 py-3 rounded-xl bg-[#005BAC] hover:bg-[#004D91] text-white text-xs sm:text-sm font-extrabold shadow-sm transition">
              <i class="fa-solid fa-table"></i>
              <span>Buka &amp; Input di Excel</span>
              <i class="fa-solid fa-arrow-up-right-from-square text-[11px]"></i>
            </a>
          <?php endif; ?>
          <a href="<?= base_url('prestasi/template-excel') ?>"
             class="inline-flex items-center gap-2 min-h-[44px] px-4 py-3 rounded-xl bg-white hover:bg-slate-100 text-slate-800 border border-slate-300 text-xs font-bold transition">
            <i class="fa-solid fa-download"></i>
            <span>Template Format (.xlsx)</span>
          </a>
        </div>
      </section>
    <?php endif; ?>
    <!-- Filter Pill Buttons & Search Bar Controls -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 mb-10 pb-6 border-b border-slate-200">
      <!-- Filter Tabs (Pill Buttons) -->
      <div class="flex flex-wrap items-center gap-2" id="filterTabs">
        <button type="button" onclick="filterPrestasi('all')" class="prestasi-filter-btn min-h-[44px] px-5 py-2.5 rounded-xl bg-slate-900 text-white font-extrabold text-xs sm:text-sm shadow-sm transition" data-filter="all">
          Semua Prestasi
        </button>
        <button type="button" onclick="filterPrestasi('nasional')" class="prestasi-filter-btn min-h-[44px] px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs sm:text-sm transition" data-filter="nasional">
          Tingkat Nasional
        </button>
        <button type="button" onclick="filterPrestasi('internasional')" class="prestasi-filter-btn min-h-[44px] px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs sm:text-sm transition" data-filter="internasional">
          Tingkat Internasional
        </button>
        <button type="button" onclick="filterPrestasi('regional')" class="prestasi-filter-btn min-h-[44px] px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs sm:text-sm transition" data-filter="regional">
          Tingkat Provinsi / Regional
        </button>
      </div>

      <!-- Search & Filter bar for Prestasi -->
      <div class="relative w-full lg:w-80">
        <input id="searchPrestasi" aria-label="Cari prestasi mahasiswa" oninput="searchPrestasiCards()" class="w-full h-11 pl-10 pr-4 text-xs bg-slate-50 border border-slate-200 rounded-xl text-slate-800 placeholder-slate-500 focus:outline-none focus:border-slate-400 focus:bg-white focus:ring-2 focus:ring-slate-200 transition-all" placeholder="Cari nama prestasi / mahasiswa / prodi..." type="text">
        <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-500 text-xs pointer-events-none" aria-hidden="true"></i>
      </div>
    </div>

    <!-- Section Title and Counter -->
    <div class="flex items-center justify-between mb-8">
      <div class="flex items-center gap-3">
        <span class="w-1.5 h-8 rounded-full bg-[#005BAC] flex-shrink-0 shadow-sm"></span>
        <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight text-slate-900">
          Daftar Prestasi Mahasiswa
        </h2>
      </div>
      <span id="counterBadge" class="text-xs font-semibold text-slate-600 bg-slate-100 px-3 py-1.5 rounded-full border border-slate-200">
        Menampilkan <?= $totalCount ?> Prestasi
      </span>
    </div>

    <!-- 6 Full Article Cards Grid (3 Columns x 2 Rows) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-7" id="prestasiGrid">
      <?php if (empty($achievements)): ?>
        <div class="col-span-full py-16 text-center bg-white rounded-3xl border border-slate-200/80 p-8 shadow-sm">
          <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-slate-100 border border-slate-200 flex items-center justify-center text-3xl text-slate-500 shadow-sm">
            <i class="fa-solid fa-trophy" aria-hidden="true"></i>
          </div>
          <h3 class="text-xl font-bold text-slate-800 mb-2">Belum Ada Data Prestasi</h3>
          <p class="text-sm text-slate-600 max-w-md mx-auto">Dokumentasi prestasi mahasiswa Politeknik Negeri Sriwijaya akan ditampilkan di sini setelah dipublikasikan oleh tim kemahasiswaan.</p>
        </div>
      <?php else: ?>
      <?php 
      $categoryBadgeColors = [
          'nasional'      => 'bg-slate-900',
          'internasional' => 'bg-[#005BAC]',
          'provinsi'      => 'bg-slate-800',
          'regional'      => 'bg-slate-700',
      ];

      foreach($achievements as $idx => $r): 
        $slug      = $r['slug'] ?? $r['id'] ?? '';
        $href      = base_url('prestasi/' . $slug);
        $cat       = $r['category'] ?? 'Nasional';
        $catKey    = strtolower($cat);
        $badgeCls  = $categoryBadgeColors[$catKey] ?? 'bg-slate-900';
        $cover     = !empty($r['cover_image']) ? $asset($r['cover_image']) : '';
        $dateStr   = $fmtDate($r['event_date'] ?? $r['created_at'] ?? '');
        $authorStr = $r['author'] ?? ($r['author_name'] ?? 'Tim Kemahasiswaan');
        $itemTitle = format_title_case($r['title'] ?? '');
        $itemExcerpt = safe_excerpt($r['excerpt'] ?? '', $r['content'] ?? '', 'Dokumentasi prestasi mahasiswa Politeknik Negeri Sriwijaya.');
      ?>
      <article class="news-card flex flex-col justify-between h-full overflow-hidden group bg-white" data-category="<?= esc($catKey) ?>">
        <div class="flex flex-col flex-1">
          <!-- Thumbnail with Category Pill -->
          <div class="relative w-full h-56 overflow-hidden bg-slate-100">
            <?php if($cover !== ''): ?>
              <img alt="<?= esc($itemTitle) ?>" width="640" height="360" loading="lazy" decoding="async" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out" src="<?= esc($cover) ?>">
            <?php else: ?>
              <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-slate-100 to-slate-200 p-8">
                <i class="fa-solid fa-trophy text-5xl text-slate-400/50 group-hover:scale-110 transition-transform duration-500" aria-hidden="true"></i>
              </div>
            <?php endif; ?>
            <div class="absolute top-4 left-4 z-10">
              <span class="inline-block px-3 py-1 rounded-lg text-[11px] font-extrabold uppercase tracking-wider <?= $badgeCls ?> text-white shadow-md">
                <?= esc($cat) ?>
              </span>
            </div>
          </div>

          <!-- Content Body -->
          <div class="p-6 flex flex-col flex-1">
            <div class="flex items-center gap-1.5 text-xs font-bold text-[#005BAC] mb-2.5">
              <span><?= esc(strtoupper($cat)) ?></span>
              <span class="text-slate-400" aria-hidden="true">•</span>
              <span class="text-slate-600 font-medium"><?= esc($dateStr) ?></span>
            </div>
            <h3 class="text-lg font-bold text-slate-900 group-hover:text-[#005BAC] transition-colors leading-snug line-clamp-2 mb-2.5 prestasi-title">
              <?= esc($itemTitle) ?>
            </h3>
            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed line-clamp-3 mb-4 prestasi-excerpt">
              <?= esc($itemExcerpt) ?>
            </p>
          </div>
        </div>

        <!-- Card Footer -->
        <div class="px-6 pb-6 pt-3 border-t border-slate-100 flex items-center justify-between mt-auto bg-white">
          <span class="text-xs text-slate-600 font-medium truncate max-w-[170px]">
            <i class="fa-regular fa-user text-[11px] mr-1 text-slate-500" aria-hidden="true"></i> <?= esc($authorStr) ?>
          </span>
          <a class="inline-flex items-center gap-1.5 min-h-[44px] text-xs font-extrabold tracking-wide text-slate-900 group-hover:text-[#005BAC] transition-colors uppercase" href="<?= esc($href) ?>">
            <span>BACA DETAIL</span>
            <i class="fa-solid fa-arrow-right text-[10px] group-hover:translate-x-1 transition-transform" aria-hidden="true"></i>
          </a>
        </div>
      </article>
      <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <!-- Empty search/filter message -->
    <div id="noPrestasiMsg" class="hidden text-center py-16">
      <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-slate-100 flex items-center justify-center text-slate-500 text-2xl">
        <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
      </div>
      <h3 class="text-lg font-bold text-slate-800 mb-1">Prestasi tidak ditemukan</h3>
      <p class="text-xs text-slate-600">Coba ubah kata kunci pencarian atau kategori filter.</p>
    </div>

    <?php if (!empty($achievements)): ?>
    <!-- BEGIN: Pagination Navigasi Halaman -->
    <div class="flex items-center justify-center gap-2 mt-14 pt-8 border-t border-slate-200">
      <button type="button" aria-label="Halaman Sebelumnya" class="w-11 h-11 rounded-xl border border-slate-200 bg-white text-slate-500 cursor-not-allowed flex items-center justify-center text-xs transition" disabled="">
        <i class="fa-solid fa-chevron-left text-[11px]" aria-hidden="true"></i>
      </button>
      <button type="button" aria-current="page" class="w-11 h-11 rounded-xl bg-[#ffcc00] text-slate-950 font-extrabold flex items-center justify-center text-xs shadow-sm">
        1
      </button>
      <button type="button" class="w-11 h-11 rounded-xl border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 hover:border-slate-300 font-bold flex items-center justify-center text-xs transition">
        2
      </button>
      <button type="button" class="w-11 h-11 rounded-xl border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 hover:border-slate-300 font-bold flex items-center justify-center text-xs transition">
        3
      </button>
      <span class="px-2 text-slate-500 font-bold text-xs select-none">...</span>
      <button type="button" class="px-4 h-11 rounded-xl border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 hover:border-slate-300 font-bold flex items-center gap-1.5 text-xs transition">
        <span>Selanjutnya</span>
        <i class="fa-solid fa-chevron-right text-[10px]" aria-hidden="true"></i>
      </button>
    </div>
    <?php endif; ?>
    <!-- END: Pagination -->
  </div>
</div>
<!-- END: Prestasi Directory Main Section -->

<script>
let currentCategory = 'all';

function filterPrestasi(cat) {
    currentCategory = cat;
    const buttons = document.querySelectorAll('.prestasi-filter-btn');
    buttons.forEach(b => {
        if (b.dataset.filter === cat) {
            b.className = 'prestasi-filter-btn px-5 py-2.5 rounded-xl bg-slate-900 text-white font-extrabold text-xs sm:text-sm shadow-sm transition';
        } else {
            b.className = 'prestasi-filter-btn px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs sm:text-sm transition';
        }
    });

    applyFilters();
}

function searchPrestasiCards() {
    applyFilters();
}

function applyFilters() {
    const query = (document.getElementById('searchPrestasi').value || '').toLowerCase().trim();
    const cards = document.querySelectorAll('#prestasiGrid article');
    let visibleCount = 0;

    cards.forEach(card => {
        const cat = (card.dataset.category || '').toLowerCase();
        const title = (card.querySelector('.prestasi-title')?.textContent || '').toLowerCase();
        const excerpt = (card.querySelector('.prestasi-excerpt')?.textContent || '').toLowerCase();

        const matchCat = (currentCategory === 'all') 
            || (currentCategory === 'nasional' && cat.includes('nasional'))
            || (currentCategory === 'internasional' && cat.includes('internasional'))
            || (currentCategory === 'regional' && (cat.includes('regional') || cat.includes('provinsi')));

        const matchQuery = !query || title.includes(query) || excerpt.includes(query) || cat.includes(query);

        if (matchCat && matchQuery) {
            card.style.display = '';
            card.classList.remove('lux-filter-enter');
            void card.offsetWidth;
            card.style.animationDelay = (Math.min(visibleCount, 5) * 50) + 'ms';
            card.classList.add('lux-filter-enter', 'is-revealed');
            visibleCount++;
        } else {
            card.style.display = 'none';
        }
    });

    const counterBadge = document.getElementById('counterBadge');
    if (counterBadge) {
        counterBadge.textContent = `Menampilkan ${visibleCount} dari <?= $totalCount ?> Prestasi`;
    }

    const noMsg = document.getElementById('noPrestasiMsg');
    if (noMsg) {
        noMsg.classList.toggle('hidden', visibleCount > 0);
    }
}
</script>

<?= $this->endSection() ?>
