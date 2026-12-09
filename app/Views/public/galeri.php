<?= $this->extend('layout/main') ?>

<?= $this->section('head') ?>
<!-- Google Fonts: Material Symbols Outlined -->
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" />

<script>
  // Extended Tailwind color tokens matching template
  if (typeof tailwind !== 'undefined') {
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          colors: {
            'primary': '#005BAC',
            'primary-container': '#0F172A',
            'on-primary-container': '#ffffff',
            'primary-fixed': '#e2e8f0',
            'secondary': '#005BAC',
            'secondary-container': '#cbd5e1',
            'surface': '#f8fafc',
            'surface-bright': '#ffffff',
            'surface-dim': '#e2e8f0',
            'surface-container-lowest': '#ffffff',
            'surface-container-low': '#f8fafc',
            'surface-container': '#f1f5f9',
            'surface-container-high': '#e2e8f0',
            'surface-container-highest': '#cbd5e1',
            'on-surface': '#0f172a',
            'on-surface-variant': '#475569',
            'tertiary': '#005BAC',
            'tertiary-fixed': '#f1f5f9',
            'on-tertiary-fixed': '#0f172a',
          },
          spacing: {
            'space-xs': '0.25rem',
            'space-sm': '0.5rem',
            'space-md': '1rem',
            'space-lg': '1.5rem',
            'space-xl': '2rem',
            'space-2xl': '3rem',
            'gutter': '1.5rem',
            'margin': '2rem',
          }
        }
      }
    };
  }
</script>

<style>
  .material-symbols-outlined {
    font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
    vertical-align: middle;
  }
  .gallery-card {
    transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
  }
  .gallery-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 20px 35px -10px rgba(15, 23, 42, 0.18);
  }
  .scrollbar-none::-webkit-scrollbar {
    display: none;
  }
  .scrollbar-none {
    -ms-overflow-style: none;
    scrollbar-width: none;
  }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php
  $items = $items ?? [];
  $totalCount = 842 + count($items);
?>

<div class="flex flex-col w-full bg-slate-50 text-slate-900 min-h-screen">

<!-- Top Page Header Section -->
<section class="w-full bg-surface-container-lowest shadow-sm">
<div 
class="max-w-7xl mx-auto px-margin py-space-xl">
<!-- Breadcrumb -->
<nav aria-label="Breadcrumb" class="flex 
items-center gap-space-xs font-label-md text-label-md text-on-surface-variant mb-space-md">
<a 
class="hover:text-primary transition-colors flex items-center gap-1" href="<?= base_url() ?>">
<span 
class="material-symbols-outlined text-[16px]">home</span>
          Beranda
        </a>
<span 
class="material-symbols-outlined text-[14px]">chevron_right</span>
<span class="text-on-surface font-bold">Galeri 
Dokumentasi</span>
</nav>
<!-- Title & Headline matching reference -->
<div class="flex flex-col md:flex-row 
md:items-end justify-between gap-space-md">
<div class="space-y-space-xs">
<div class="flex items-center 
gap-space-sm">
<div class="w-10 h-10 rounded-xl bg-tertiary-fixed flex items-center justify-center 
text-on-tertiary-fixed shadow-sm">
<span class="material-symbols-outlined 
text-[24px]">collections</span>
</div>
<h1 class="font-headline-xl text-headline-xl font-bold text-on-surface 
tracking-tight">Galeri</h1>
</div>
<p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl">
      
      Dokumentasi kegiatan dan aktivitas mahasiswa Polsri yang berprestasi, inovatif, dan berintegritas tinggi di 
kancah nasional maupun internasional.
          </p>
</div>
<!-- Quick Stats summary badge -->
<div class="flex 
items-center gap-space-md self-start md:self-auto bg-surface-container-low px-space-md py-space-xs rounded-xl">
<div 
class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-secondary 
text-[20px]">photo_camera</span>
<span class="font-label-md text-label-md text-on-surface 
font-bold">842+</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Foto 
Kegiatan</span>
</div>
<span class="w-1 h-1 rounded-full bg-outline-variant"></span>
<div class="flex 
items-center gap-space-xs">
<span class="material-symbols-outlined text-primary 
text-[20px]">verified</span>
<span class="font-label-md text-label-md text-on-surface 
font-bold">2026</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Arsip 
Resmi</span>
</div>
</div>
</div>
</div>
</section>

<!-- Filter Category Tab Strip -->
<section class="w-full 
bg-surface">
<div class="max-w-7xl mx-auto px-margin pt-space-lg">
<div class="flex items-center gap-space-xs 
overflow-x-auto pb-space-sm scrollbar-none" role="tablist">
<button type="button" class="filter-btn min-h-[44px] px-space-md py-space-sm 
font-label-lg text-label-lg rounded-full bg-primary-container text-on-primary-container font-bold shadow-sm 
whitespace-nowrap transition-all flex items-center gap-space-xs" onclick="filterGallery('all', this)">
<span 
class="material-symbols-outlined text-[18px]">apps</span>
          Semua Kegiatan
        </button>
<button type="button"
class="filter-btn min-h-[44px] px-space-md py-space-sm font-label-lg text-label-lg rounded-full bg-surface-container-lowest 
text-on-surface-variant hover:text-on-surface hover:bg-surface-container font-semibold whitespace-nowrap 
transition-all flex items-center gap-space-xs" onclick="filterGallery('prestasi', this)">
<span 
class="material-symbols-outlined text-[18px]">emoji_events</span>
          Prestasi &amp; Kompetisi
        
</button>
<button type="button" class="filter-btn min-h-[44px] px-space-md py-space-sm font-label-lg text-label-lg rounded-full 
bg-surface-container-lowest text-on-surface-variant hover:text-on-surface hover:bg-surface-container font-semibold 
whitespace-nowrap transition-all flex items-center gap-space-xs" onclick="filterGallery('ormawa', this)">
<span 
class="material-symbols-outlined text-[18px]">groups</span>
          Organisasi &amp; UKM
        
</button>
<button type="button" class="filter-btn min-h-[44px] px-space-md py-space-sm font-label-lg text-label-lg rounded-full 
bg-surface-container-lowest text-on-surface-variant hover:text-on-surface hover:bg-surface-container font-semibold 
whitespace-nowrap transition-all flex items-center gap-space-xs" onclick="filterGallery('seminar', this)">
<span 
class="material-symbols-outlined text-[18px]">school</span>
          Seminar &amp; Kuliah Umum
        
</button>
<button type="button" class="filter-btn min-h-[44px] px-space-md py-space-sm font-label-lg text-label-lg rounded-full 
bg-surface-container-lowest text-on-surface-variant hover:text-on-surface hover:bg-surface-container font-semibold 
whitespace-nowrap transition-all flex items-center gap-space-xs" onclick="filterGallery('kampus', this)">
<span 
class="material-symbols-outlined text-[18px]">flag</span>
          Acara Kampus &amp; Dies Natalis
        
</button>
</div>
</div>
</section>

<!-- 4-Column Photo Grid -->
<section class="w-full bg-slate-50 py-space-lg">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6" id="gallery-grid">

      <!-- Dynamic DB Items (if available) -->
      <?php if (!empty($items)): ?>
        <?php foreach ($items as $item): ?>
          <?php
            $img = $item['image_path'] ?? '';
            $imgSrc = !empty($img) ? (filter_var($img, FILTER_VALIDATE_URL) ? $img : base_url($img)) : 'https://images.unsplash.com/photo-1523580494863-6f3031224c94?auto=format&fit=crop&w=800&q=80';
            $title = $item['title'] ?? 'Dokumentasi Kegiatan';
            $date = !empty($item['created_at']) ? date('d F Y', strtotime($item['created_at'])) : date('d F Y');
            $caption = $item['caption'] ?? 'Dokumentasi aktivitas resmi mahasiswa Politeknik Negeri Sriwijaya.';
            $category = 'prestasi';
            $titleLower = strtolower($title);
            if (strpos($titleLower, 'seminar') !== false || strpos($titleLower, 'kuliah') !== false || strpos($titleLower, 'workshop') !== false) {
                $category = 'seminar';
            } elseif (strpos($titleLower, 'ormawa') !== false || strpos($titleLower, 'ukm') !== false || strpos($titleLower, 'bem') !== false || strpos($titleLower, 'hmj') !== false) {
                $category = 'ormawa';
            } elseif (strpos($titleLower, 'dies') !== false || strpos($titleLower, 'wisuda') !== false || strpos($titleLower, 'kampus') !== false || strpos($titleLower, 'upacara') !== false) {
                $category = 'kampus';
            }
            $catLabel = [
                'prestasi' => 'PRESTASI',
                'ormawa'   => 'ORMAWA',
                'seminar'  => 'SEMINAR',
                'kampus'   => 'KAMPUS',
            ][$category] ?? 'DOKUMENTASI';
          ?>
          <div class="gallery-card group relative bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 cursor-pointer flex flex-col aspect-[4/5]"
               data-category="<?= esc($category) ?>"
               onclick="openModal(<?= htmlspecialchars(json_encode($title), ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars(json_encode($date), ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars(json_encode($catLabel), ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars(json_encode($caption), ENT_QUOTES, 'UTF-8') ?>)">
            <div class="relative w-full h-full overflow-hidden bg-slate-100">
              <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                   src="<?= esc($imgSrc) ?>"
                   alt="<?= esc($title) ?>"
                   width="600"
                   height="750"
                   loading="lazy"
                   decoding="async" />
              <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/20 to-transparent opacity-85 group-hover:opacity-95 transition-opacity"></div>
              
              <div class="absolute top-3 left-3">
                <span class="px-3 py-1 rounded-full bg-slate-900/90 text-white font-bold text-[11px] shadow-sm uppercase tracking-wider">
                  <?= esc($catLabel) ?>
                </span>
              </div>

              <div class="absolute bottom-0 inset-x-0 p-4 text-white flex flex-col justify-end">
                <div class="flex items-center gap-1 text-[11px] text-slate-300 font-medium mb-1">
                  <span class="material-symbols-outlined text-[14px]">calendar_today</span>
                  <span><?= esc($date) ?></span>
                </div>
                <h3 class="font-bold text-base leading-snug text-white group-hover:text-slate-200 transition-colors line-clamp-2">
                  <?= esc($title) ?>
                </h3>
                <p class="text-xs text-slate-300 line-clamp-1 mt-1">
                  <?= esc($caption) ?>
                </p>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>

      <?php if (empty($items)): ?>
        <div class="col-span-full py-20 text-center bg-white rounded-3xl border border-slate-200/80 p-8 shadow-sm max-w-xl mx-auto">
          <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-slate-100 border border-slate-200 flex items-center justify-center text-3xl text-slate-400 shadow-sm">
            <span class="material-symbols-outlined text-[32px]">collections</span>
          </div>
          <h3 class="text-xl font-bold text-slate-800 mb-2">Belum Ada Dokumentasi Galeri</h3>
          <p class="text-sm text-slate-500 max-w-md mx-auto">Foto-foto dan dokumentasi kegiatan resmi mahasiswa Politeknik Negeri Sriwijaya akan ditampilkan di sini.</p>
        </div>
      <?php endif; ?>
    </div>

    <!-- Load More / Pagination Action -->
<div 
class="mt-space-2xl flex flex-col items-center justify-center gap-space-sm">
<button class="px-space-xl 
py-space-sm bg-surface-container-lowest hover:bg-surface-container text-on-surface font-label-lg text-label-lg 
font-bold rounded-full shadow-sm hover:shadow-md transition-all flex items-center gap-space-xs" 
onclick="alert('Menampilkan arsip dokumentasi tahun sebelumnya...')" type="button">
<span 
class="material-symbols-outlined text-primary text-[20px]">refresh</span>
          Muat Lebih Banyak Dokumentasi
 
       </button>
<span class="font-body-sm text-body-sm text-on-surface-variant">
          Menampilkan 8 dari 842 
dokumentasi kemahasiswaan
        </span>
</div>
</div>
</section>

  </div>
</section>

<div class="fixed inset-0 z-50 bg-[#0F172A]/70 backdrop-blur-sm hidden flex items-center 
justify-center p-space-md" id="preview-modal">
<div class="bg-surface-container-lowest rounded-2xl max-w-2xl 
w-full p-space-xl shadow-2xl relative animate-in fade-in zoom-in duration-200">
<button type="button" aria-label="Tutup Detail" 
class="absolute top-4 right-4 w-11 h-11 rounded-full bg-surface-container hover:bg-surface-container-high flex 
items-center justify-center text-on-surface transition-colors" onclick="closeModal()">
<span 
class="material-symbols-outlined text-[20px]">close</span>
</button>
<div class="space-y-space-md">
<div 
class="flex items-center gap-space-sm">
<span class="px-space-sm py-1 rounded-full bg-primary-container 
text-on-primary-container font-label-sm text-label-sm font-bold" id="modal-category">
            PRESTASI
       
   </span>
<span class="flex items-center gap-1 font-body-sm text-body-sm text-on-surface-variant">
<span 
class="material-symbols-outlined text-[16px]">calendar_today</span>
<span id="modal-date">01 Januari 
2026</span>
</span>
</div>
<h3 class="font-headline-lg text-headline-lg font-bold text-on-surface leading-tight" 
id="modal-title">
          Judul Dokumentasi Kegiatan
        </h3>
<div class="p-space-md 
bg-surface-container-low rounded-xl">
<p class="font-body-lg text-body-lg text-on-surface-variant leading-relaxed" 
id="modal-desc">
            Deskripsi lengkap dokumentasi kegiatan mahasiswa Politeknik Negeri Sriwijaya.
        
  </p>
</div>
<div class="flex items-center justify-between pt-space-xs">
<div class="flex items-center 
gap-space-xs text-on-surface-variant font-label-md text-label-md">
<span class="material-symbols-outlined 
text-[18px]">account_balance</span>
<span>Humas &amp; Kemahasiswaan Polsri</span>
</div>
<button 
class="px-space-lg py-space-xs bg-primary-container text-on-primary-container font-label-lg text-label-lg font-bold 
rounded-lg shadow-sm hover:brightness-95 transition-all" onclick="closeModal()">
            Tutup
          
</button>
</div>
</div>
</div>
</div>
</div>

</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
  function filterGallery(category, btnElement) {
    const items = document.querySelectorAll('.gallery-card');
    const buttons = document.querySelectorAll('.filter-btn');
    
    buttons.forEach(btn => {
      btn.classList.remove('bg-slate-900', 'text-white', 'shadow-sm', 'font-bold');
      btn.classList.add('bg-white', 'text-slate-600', 'font-semibold');
    });
    
    if (btnElement) {
      btnElement.classList.remove('bg-white', 'text-slate-600', 'font-semibold');
      btnElement.classList.add('bg-slate-900', 'text-white', 'shadow-sm', 'font-bold');
    }

    let visibleIdx = 0;
    items.forEach(item => {
      if (category === 'all' || item.dataset.category === category) {
        item.style.display = 'flex';
        item.classList.remove('lux-filter-enter');
        void item.offsetWidth;
        item.style.animationDelay = (Math.min(visibleIdx, 5) * 50) + 'ms';
        item.classList.add('lux-filter-enter', 'is-revealed');
        visibleIdx++;
      } else {
        item.style.display = 'none';
      }
    });
  }

  function openModal(title, date, category, desc) {
    const titleEl = document.getElementById('modal-title');
    const dateEl = document.getElementById('modal-date');
    const catEl = document.getElementById('modal-category');
    const descEl = document.getElementById('modal-desc');
    const modal = document.getElementById('preview-modal');

    if (titleEl) titleEl.innerText = title;
    if (dateEl) dateEl.innerText = date;
    if (catEl) catEl.innerText = category;
    if (descEl) descEl.innerText = desc;
    if (modal) {
      modal.classList.remove('hidden');
      document.body.style.overflow = 'hidden';
    }
  }

  function closeModal() {
    const modal = document.getElementById('preview-modal');
    if (modal) {
      modal.classList.add('hidden');
      document.body.style.overflow = '';
    }
  }

  // Dismiss on ESC or click outside
  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeModal();
  });

  const modalEl = document.getElementById('preview-modal');
  if (modalEl) {
    modalEl.addEventListener('click', function(e) {
      if (e.target === this) closeModal();
    });
  }
</script>
<?= $this->endSection() ?>
