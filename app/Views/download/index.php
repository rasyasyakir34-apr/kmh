<?= $this->extend('layout/main') ?>

<?= $this->section('head') ?>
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
  $rows    = $rows ?? [];
  $catalog = $catalog ?? [];
  $totalDocs = count($rows) + count($catalog);
?>

<?= view('public/partials/page-hero', [
      'heroEyebrow' => 'Pusat Layanan Dokumen',
      'heroCrumb'   => 'Arsip & Unduhan',
      'heroTitle'   => 'Arsip &',
      'heroAccent'  => ' Unduhan Resmi',
      'heroIntro'   => 'Pusat pengunduhan formulir administrasi kemahasiswaan, format LPJ Ormawa, pedoman tata tertib, dan berkas resmi Politeknik Negeri Sriwijaya.',
      'heroStats'   => [
          ['value' => (string) $totalDocs, 'label' => 'Dokumen Tersedia'],
          ['value' => '4', 'label' => 'Kategori Arsip'],
      ],
      'heroActions' => [
          ['label' => 'Jelajahi Formulir Standar', 'url' => '#katalog-standar', 'style' => 'primary'],
          ['label' => 'Verifikasi Sertifikat Digital', 'url' => base_url('sertifikat/cek'), 'style' => 'ghost'],
      ],
    ]) ?>

<section class="py-10 md:py-14 bg-slate-50/70 min-h-[60vh]">
  <div class="max-w-6xl mx-auto px-4 md:px-6 space-y-10">

    <!-- Filter & Pencarian Dokumen -->
    <div class="bg-white rounded-3xl p-4 sm:p-5 border border-slate-200 shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-4">
      <div class="relative flex-1 flex items-center bg-slate-50 rounded-2xl px-4 py-2.5 border border-slate-200/80 focus-within:bg-white focus-within:border-[#005BAC] focus-within:ring-2 focus-within:ring-[#005BAC]/15 transition-all">
        <span class="material-symbols-outlined text-slate-400 text-[20px] mr-2.5">search</span>
        <input id="archiveSearchInput"
               type="text"
               aria-label="Cari dokumen atau formulir arsip"
               placeholder="Cari formulir dispensasi, format LPJ Ormawa, surat rekomendasi beasiswa, atau pedoman..."
               class="w-full bg-transparent border-0 outline-none text-slate-900 placeholder:text-slate-500 text-sm focus:ring-0 p-0">
      </div>

      <div class="flex items-center gap-1.5 overflow-x-auto pb-1 lg:pb-0" id="archiveFilterTabs">
        <button type="button" data-filter="all" class="archive-tab min-h-[40px] px-3.5 py-2 rounded-xl bg-slate-900 text-white text-xs font-bold whitespace-nowrap transition">
          Semua (<?= $totalDocs ?>)
        </button>
        <button type="button" data-filter="administrasi" class="archive-tab min-h-[40px] px-3.5 py-2 rounded-xl bg-slate-100 text-slate-700 hover:bg-slate-200 text-xs font-bold whitespace-nowrap transition">
          Administrasi &amp; Surat
        </button>
        <button type="button" data-filter="ormawa" class="archive-tab min-h-[40px] px-3.5 py-2 rounded-xl bg-slate-100 text-slate-700 hover:bg-slate-200 text-xs font-bold whitespace-nowrap transition">
          Ormawa &amp; LPJ
        </button>
        <button type="button" data-filter="beasiswa" class="archive-tab min-h-[40px] px-3.5 py-2 rounded-xl bg-slate-100 text-slate-700 hover:bg-slate-200 text-xs font-bold whitespace-nowrap transition">
          Beasiswa &amp; PKM
        </button>
        <button type="button" data-filter="pedoman" class="archive-tab min-h-[40px] px-3.5 py-2 rounded-xl bg-slate-100 text-slate-700 hover:bg-slate-200 text-xs font-bold whitespace-nowrap transition">
          Pedoman &amp; Legalitas
        </button>
      </div>
    </div>

    <!-- Berkas Unggahan dari Database (jika ada) -->
    <?php if (! empty($rows)): ?>
      <div class="space-y-4">
        <div class="flex items-center justify-between gap-3">
          <div>
            <span class="text-[11px] uppercase tracking-widest text-[#005BAC] font-extrabold">Unggahan Terbaru</span>
            <h2 class="text-xl sm:text-2xl font-black text-[#0F172A] tracking-tight">Berkas Arsip Terpublikasi</h2>
          </div>
          <span class="px-3 py-1 rounded-full bg-blue-50 text-[#005BAC] text-xs font-bold">
            <?= count($rows) ?> Berkas
          </span>
        </div>

        <div class="grid grid-cols-1 gap-3.5">
          <?php foreach ($rows as $r): ?>
            <?php
              $ext  = strtoupper(pathinfo((string) ($r['file_path'] ?? ''), PATHINFO_EXTENSION) ?: 'FILE');
              $size = number_format(($r['size'] ?? 0) / 1024, 1);
              $date = ! empty($r['created_at']) ? date('d M Y', strtotime($r['created_at'])) : '';
            ?>
            <div class="archive-item bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:border-[#005BAC]/40 hover:shadow-sm transition"
                 data-category="unggah">
              <div class="flex items-start gap-4 min-w-0">
                <div class="shrink-0 w-12 h-12 rounded-2xl bg-blue-50 text-[#005BAC] border border-blue-100 flex items-center justify-center text-xs font-black">
                  <?= esc($ext) ?>
                </div>
                <div class="min-w-0">
                  <h3 class="text-base font-extrabold text-[#0F172A] leading-snug">
                    <?= esc($r['title']) ?>
                  </h3>
                  <?php if (! empty($r['description'])): ?>
                    <p class="mt-1 text-xs sm:text-sm text-slate-600 line-clamp-2"><?= esc($r['description']) ?></p>
                  <?php endif; ?>
                  <div class="mt-1.5 flex flex-wrap items-center gap-2 text-[11px] text-slate-500 font-medium">
                    <span class="font-bold text-slate-700"><?= esc($ext) ?></span>
                    <span aria-hidden="true">•</span>
                    <span><?= $size ?> KB</span>
                    <?php if ($date): ?>
                      <span aria-hidden="true">•</span>
                      <span><?= esc($date) ?></span>
                    <?php endif; ?>
                  </div>
                </div>
              </div>

              <div class="flex items-center gap-2 shrink-0">
                <a href="<?= base_url('download/' . esc($r['slug'])) ?>"
                   class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold transition inline-flex items-center gap-1.5">
                  <span class="material-symbols-outlined text-[16px]">visibility</span>
                  <span>Pratinjau</span>
                </a>
                <a href="<?= base_url('download/file/' . esc($r['slug'])) ?>"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="px-4 py-2 rounded-xl bg-[#005BAC] hover:bg-[#004D91] text-white text-xs font-bold transition inline-flex items-center gap-1.5 shadow-sm">
                  <span class="material-symbols-outlined text-[16px]">download</span>
                  <span>Unduh</span>
                </a>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>

    <!-- Katalog Dokumen & Formulir Standar Kemahasiswaan -->
    <div id="katalog-standar" class="scroll-mt-24 space-y-5">
      <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2">
        <div>
          <span class="text-[11px] uppercase tracking-widest text-[#005BAC] font-extrabold">Dokumen Terstandardisasi</span>
          <h2 class="text-xl sm:text-2xl font-black text-[#0F172A] tracking-tight">Formulir, Format LPJ &amp; Pedoman Mahasiswa</h2>
          <p class="text-xs sm:text-sm text-slate-600 mt-1">
            Template resmi Subbag Kemahasiswaan &amp; Alumni Politeknik Negeri Sriwijaya siap unduh dan lengkapi persyaratan pengajuannya.
          </p>
        </div>
        <span id="archiveResultCount" class="text-xs font-bold text-slate-500 shrink-0">
          Menampilkan <?= count($catalog) ?> dokumen standar
        </span>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-5" id="archiveCatalogGrid">
        <?php foreach ($catalog as $idx => $doc): ?>
          <article class="archive-item bg-white rounded-3xl border border-slate-200 p-6 flex flex-col justify-between gap-5 hover:border-[#005BAC]/40 hover:shadow-md transition-all"
                   data-category="<?= esc($doc['category']) ?>">
            <div class="space-y-3">
              <div class="flex items-start justify-between gap-3">
                <div class="flex items-center gap-2 flex-wrap">
                  <span class="px-3 py-1 rounded-full bg-blue-50 text-[#005BAC] border border-blue-100 text-[10px] font-extrabold uppercase tracking-wider">
                    <?= esc($doc['cat_label']) ?>
                  </span>
                  <span class="text-[11px] font-bold text-slate-400">
                    <?= esc($doc['code']) ?>
                  </span>
                </div>
                <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 text-[11px] font-extrabold shrink-0">
                  <?= esc($doc['format']) ?>
                </span>
              </div>

              <div>
                <h3 class="text-lg font-extrabold text-[#0F172A] leading-snug">
                  <?= esc($doc['title']) ?>
                </h3>
                <p class="text-xs sm:text-sm text-slate-600 mt-1.5 leading-relaxed">
                  <?= esc($doc['description']) ?>
                </p>
              </div>

              <?php if (! empty($doc['requirements'])): ?>
                <div class="rounded-2xl bg-slate-50 border border-slate-200/70 p-3.5">
                  <div class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1.5">
                    Ringkasan Syarat &amp; Alur
                  </div>
                  <ul class="space-y-1 text-xs text-slate-600 list-disc list-inside">
                    <?php foreach (array_slice($doc['requirements'], 0, 2) as $req): ?>
                      <li><?= esc($req) ?></li>
                    <?php endforeach; ?>
                  </ul>
                </div>
              <?php endif; ?>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-between gap-3">
              <span class="text-xs font-semibold text-slate-500">
                <?= esc($doc['size_label']) ?>
              </span>
              <div class="flex items-center gap-2">
                <button type="button"
                        onclick="openDocModal(<?= $idx ?>)"
                        class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold transition inline-flex items-center gap-1.5">
                  <span class="material-symbols-outlined text-[16px]">info</span>
                  <span>Syarat &amp; Isi</span>
                </button>
                <a href="<?= base_url('download/template/' . esc($doc['slug'])) ?>"
                   class="px-4 py-2 rounded-xl bg-[#005BAC] hover:bg-[#004D91] text-white text-xs font-bold transition inline-flex items-center gap-1.5 shadow-sm">
                  <span class="material-symbols-outlined text-[16px]">download</span>
                  <span>Unduh (.doc)</span>
                </a>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>

      <!-- Empty state saat pencarian tidak cocok -->
      <div id="archiveEmptySearch" class="hidden rounded-3xl bg-white border border-slate-200 p-10 text-center">
        <span class="material-symbols-outlined text-4xl text-slate-300 mb-2">search_off</span>
        <h3 class="text-lg font-bold text-slate-900">Dokumen tidak ditemukan</h3>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">Coba ubah kata kunci pencarian atau pilih kategori "Semua".</p>
      </div>
    </div>

    <!-- Layanan Terkait & Loket Kemahasiswaan -->
    <div class="rounded-3xl bg-slate-900 text-white p-6 sm:p-8 flex flex-col lg:flex-row lg:items-center justify-between gap-6 shadow-md">
      <div class="space-y-2 max-w-2xl">
        <div class="inline-flex items-center gap-2 text-[11px] font-extrabold uppercase tracking-widest text-amber-400">
          <span class="material-symbols-outlined text-[18px]">support_agent</span>
          <span>Loket Administrasi &amp; Legalisir</span>
        </div>
        <h2 class="text-xl sm:text-2xl font-extrabold text-white">
          Perlu Legalisir Berkas atau Verifikasi Sertifikat Digital?
        </h2>
        <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
          Pengajuan surat resmi dan legalisir piagam dilayani di <strong>Gedung KPA Lantai 2</strong> (Senin–Jumat, 08.00–16.00 WIB) atau hubungi <a href="mailto:kemahasiswaan@polsri.ac.id" class="underline text-amber-300">kemahasiswaan@polsri.ac.id</a>.
        </p>
      </div>
      <div class="flex flex-wrap items-center gap-3 shrink-0">
        <a href="<?= base_url('sertifikat/cek') ?>"
           class="px-5 py-3 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-extrabold transition inline-flex items-center gap-2">
          <span class="material-symbols-outlined text-[18px]">verified</span>
          <span>Cek Sertifikat Digital</span>
        </a>
        <a href="<?= base_url('layanan') ?>"
           class="px-5 py-3 rounded-xl bg-slate-800 hover:bg-slate-700 text-white border border-slate-700 text-xs font-bold transition inline-flex items-center gap-2">
          <span class="material-symbols-outlined text-[18px]">arrow_back</span>
          <span>Semua Layanan</span>
        </a>
      </div>
    </div>

  </div>
</section>

<!-- Modal Detail Syarat & Struktur Dokumen -->
<div id="docDetailModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 backdrop-blur-sm p-4" role="dialog" aria-modal="true" aria-labelledby="docModalTitle">
  <div class="bg-white rounded-3xl max-w-xl w-full shadow-2xl border border-slate-200 overflow-hidden">
    <div class="p-6 border-b border-slate-100 flex items-start justify-between gap-4">
      <div>
        <span id="docModalBadge" class="inline-block px-3 py-1 rounded-full bg-blue-50 text-[#005BAC] text-[10px] font-extrabold uppercase tracking-wider mb-2"></span>
        <h3 id="docModalTitle" class="text-lg sm:text-xl font-black text-[#0F172A] leading-snug"></h3>
      </div>
      <button type="button" onclick="closeDocModal()" aria-label="Tutup detail dokumen" class="w-9 h-9 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center shrink-0">
        <span class="material-symbols-outlined text-[20px]">close</span>
      </button>
    </div>
    <div class="p-6 space-y-5 max-h-[65vh] overflow-y-auto">
      <p id="docModalDesc" class="text-sm text-slate-600 leading-relaxed"></p>
      <div>
        <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-500 mb-2">Persyaratan &amp; Ketentuan</h4>
        <ul id="docModalReqs" class="space-y-1.5 text-sm text-slate-700 list-disc list-inside"></ul>
      </div>
      <div>
        <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-500 mb-2">Bagian / Format Isian</h4>
        <ol id="docModalSecs" class="space-y-1.5 text-sm text-slate-700 list-decimal list-inside"></ol>
      </div>
    </div>
    <div class="p-5 bg-slate-50 border-t border-slate-100 flex items-center justify-end gap-3">
      <button type="button" onclick="closeDocModal()" class="px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-slate-700 text-xs font-bold hover:bg-slate-100 transition">
        Tutup
      </button>
      <a id="docModalDownload" href="#" class="px-5 py-2.5 rounded-xl bg-[#005BAC] hover:bg-[#004D91] text-white text-xs font-bold transition inline-flex items-center gap-1.5 shadow-sm">
        <span class="material-symbols-outlined text-[16px]">download</span>
        <span>Unduh Template (.doc)</span>
      </a>
    </div>
  </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
  const archiveCatalogData = <?= json_encode($catalog, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) ?>;
  const archiveDownloadBase = <?= json_encode(base_url('download/template/')) ?>;

  function openDocModal(index) {
    const doc = archiveCatalogData[index];
    if (!doc) return;

    document.getElementById('docModalBadge').textContent = doc.cat_label + ' · ' + doc.code;
    document.getElementById('docModalTitle').textContent = doc.title;
    document.getElementById('docModalDesc').textContent = doc.description;

    const reqList = document.getElementById('docModalReqs');
    reqList.innerHTML = '';
    (doc.requirements || []).forEach(item => {
      const li = document.createElement('li');
      li.textContent = item;
      reqList.appendChild(li);
    });

    const secList = document.getElementById('docModalSecs');
    secList.innerHTML = '';
    (doc.sections || []).forEach(item => {
      const li = document.createElement('li');
      li.textContent = item;
      secList.appendChild(li);
    });

    document.getElementById('docModalDownload').setAttribute('href', archiveDownloadBase + encodeURIComponent(doc.slug));

    const modal = document.getElementById('docDetailModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
  }

  function closeDocModal() {
    const modal = document.getElementById('docDetailModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
  }

  document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('archiveSearchInput');
    const tabs = document.querySelectorAll('.archive-tab');
    const cards = document.querySelectorAll('#archiveCatalogGrid .archive-item');
    const emptyBox = document.getElementById('archiveEmptySearch');
    const countLabel = document.getElementById('archiveResultCount');
    const modal = document.getElementById('docDetailModal');

    let activeCat = 'all';

    function filterArchive() {
      const q = searchInput ? searchInput.value.toLowerCase().trim() : '';
      let visible = 0;

      cards.forEach(card => {
        const cat = card.getAttribute('data-category');
        const text = card.textContent.toLowerCase();
        const matchCat = activeCat === 'all' || cat === activeCat;
        const matchQuery = q === '' || text.includes(q);
        const show = matchCat && matchQuery;

        card.style.display = show ? 'flex' : 'none';
        if (show) visible++;
      });

      if (emptyBox) {
        emptyBox.classList.toggle('hidden', visible > 0);
      }
      if (countLabel) {
        countLabel.textContent = 'Menampilkan ' + visible + ' dokumen standar';
      }
    }

    if (searchInput) {
      searchInput.addEventListener('input', filterArchive);
    }

    tabs.forEach(tab => {
      tab.addEventListener('click', () => {
        activeCat = tab.getAttribute('data-filter') || 'all';
        tabs.forEach(t => {
          t.classList.remove('bg-slate-900', 'text-white');
          t.classList.add('bg-slate-100', 'text-slate-700');
        });
        tab.classList.add('bg-slate-900', 'text-white');
        tab.classList.remove('bg-slate-100', 'text-slate-700');
        filterArchive();
      });
    });

    const initialCat = new URLSearchParams(window.location.search).get('cat');
    if (initialCat) {
      const targetTab = Array.from(tabs).find(t => t.getAttribute('data-filter') === initialCat);
      if (targetTab) targetTab.click();
    }

    if (modal) {
      modal.addEventListener('click', (e) => {
        if (e.target === modal) closeDocModal();
      });
      document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
          closeDocModal();
        }
      });
    }
  });
</script>
<?= $this->endSection() ?>
