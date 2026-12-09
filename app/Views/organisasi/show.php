<?= $this->extend('layout/main') ?>

<?= $this->section('head') ?>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
<style>
  .org-hero-card {
    background: #FFFFFF;
    border: 1px solid #F1F5F9;
    border-radius: 1.5rem;
    box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.04);
  }
  .clean-post-card {
    background: #FFFFFF;
    border: 1px solid #F1F5F9;
    border-radius: 1.25rem;
    transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
  }
  .clean-post-card:hover {
    transform: translateY(-4px);
    border-color: #005BAC;
    box-shadow: 0 16px 32px -8px rgba(15, 23, 42, 0.08);
  }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- BEGIN: Breadcrumb Bar -->
<div class="w-full bg-white border-b border-slate-100 py-3.5">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs font-semibold text-slate-400">
      <a class="hover:text-slate-700 transition flex items-center gap-1.5" href="<?= base_url() ?>">
        <i class="fa-solid fa-house text-[11px] text-slate-400"></i>
        <span>Beranda</span>
      </a>
      <i class="fa-solid fa-chevron-right text-[9px] text-slate-300"></i>
      <a class="hover:text-slate-700 transition" href="<?= base_url('organisasi') ?>">
        <span>Organisasi Mahasiswa</span>
      </a>
      <i class="fa-solid fa-chevron-right text-[9px] text-slate-300"></i>
      <span class="text-slate-800 font-bold"><?= esc($org['name']) ?></span>
    </nav>
  </div>
</div>
<!-- END: Breadcrumb Bar -->

<!-- BEGIN: Organization Profile Hero Section -->
<section class="w-full bg-slate-50/50 py-10 lg:py-14 border-b border-slate-100">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    
    <div class="org-hero-card p-6 sm:p-8 md:p-10 relative overflow-hidden">
      <div class="flex flex-col md:flex-row items-start md:items-center gap-6 md:gap-8 relative z-10">
        <!-- Logo -->
        <div class="w-24 h-24 sm:w-28 sm:h-28 rounded-3xl bg-white p-3 border border-slate-200 flex items-center justify-center flex-shrink-0 shadow-sm">
          <?php if (!empty($org['logo'])): ?>
            <img src="<?= esc(base_url($org['logo'])) ?>" alt="Logo <?= esc($org['name']) ?>" width="88" height="88" decoding="async" class="w-full h-full object-contain">
          <?php else: ?>
            <img src="<?= base_url('img/logo-polsri.png') ?>" alt="Logo <?= esc($org['name']) ?>" width="88" height="88" decoding="async" class="w-full h-full object-contain" onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/e/e0/Logo_Politeknik_Negeri_Sriwijaya.png'">
          <?php endif; ?>
        </div>

        <!-- Info -->
        <div class="flex-1 min-w-0">
          <div class="flex flex-wrap items-center gap-2.5 mb-2.5">
            <span class="px-3 py-1 rounded-full text-[11px] font-extrabold uppercase bg-slate-100 text-slate-800 border border-slate-200">
              <?= esc($org['type'] ?? 'ORMAWA') ?> POLSRI
            </span>
            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-100">
              <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Lembaga Aktif
            </span>
          </div>

          <h1 class="text-2xl sm:text-3xl lg:text-4xl font-black text-slate-900 tracking-tight leading-tight">
            <?= esc($org['name']) ?>
          </h1>

          <?php if (!empty($org['description'])): ?>
            <p class="text-sm sm:text-base text-slate-600 leading-relaxed font-normal mt-3 max-w-3xl">
              <?= esc($org['description']) ?>
            </p>
          <?php endif; ?>

          <!-- Social Media & Contact Links -->
          <div class="flex flex-wrap items-center gap-3 mt-5 pt-5 border-t border-slate-100 text-xs">
            <?php if (!empty($org['instagram'])): ?>
              <a href="https://instagram.com/<?= ltrim(esc($org['instagram']), '@') ?>" target="_blank" rel="noopener noreferrer"
                 class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 text-slate-700 hover:bg-slate-200 font-bold transition">
                <i class="fa-brands fa-instagram text-sm"></i>
                <span>@<?= ltrim(esc($org['instagram']), '@') ?></span>
              </a>
            <?php endif; ?>

            <?php if (!empty($org['website'])): ?>
              <a href="<?= esc($org['website']) ?>" target="_blank" rel="noopener noreferrer"
                 class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 text-slate-700 hover:bg-slate-200 font-bold transition">
                <i class="fa-solid fa-globe text-sm"></i>
                <span>Website Resmi</span>
              </a>
            <?php endif; ?>

            <span class="text-slate-400 font-medium ml-auto hidden sm:inline-block">
              Politeknik Negeri Sriwijaya
            </span>
          </div>
        </div>
      </div>

      <!-- Vision & Mission Grid (if available) -->
      <?php if (!empty($org['vision']) || !empty($org['mission'])): ?>
        <div class="mt-8 pt-6 border-t border-slate-100 grid md:grid-cols-2 gap-5 text-sm">
          <?php if (!empty($org['vision'])): ?>
            <div class="bg-slate-50 rounded-2xl p-5 border border-slate-200">
              <div class="font-extrabold text-slate-900 text-xs uppercase tracking-wider mb-2 flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[16px] text-[#005BAC]">visibility</span>
                <span>Visi Organisasi</span>
              </div>
              <p class="text-slate-700 leading-relaxed font-medium">
                <?= nl2br(esc($org['vision'])) ?>
              </p>
            </div>
          <?php endif; ?>

          <?php if (!empty($org['mission'])): ?>
            <div class="bg-slate-50 rounded-2xl p-5 border border-slate-200">
              <div class="font-extrabold text-slate-900 text-xs uppercase tracking-wider mb-2 flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[16px] text-[#005BAC]">flag</span>
                <span>Misi Organisasi</span>
              </div>
              <p class="text-slate-700 leading-relaxed font-medium">
                <?= nl2br(esc($org['mission'])) ?>
              </p>
            </div>
          <?php endif; ?>
        </div>
      <?php endif; ?>

    </div>

  </div>
</section>
<!-- END: Organization Profile Hero Section -->

<!-- BEGIN: Main Body Content (Divisi & Artikel Ormawa) -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
  <div class="grid lg:grid-cols-3 gap-10">

    <!-- Left / Center: Artikel & Berita Kegiatan Ormawa (2 Cols) -->
    <div class="lg:col-span-2 space-y-8">
      
      <div>
        <div class="flex items-center justify-between mb-6">
          <div>
            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-slate-100 text-slate-800 text-[10px] font-extrabold uppercase tracking-wider mb-1.5 border border-slate-200">
              PUBLIKASI RESMI
            </span>
            <h2 class="text-2xl font-black text-slate-900 tracking-tight">Artikel &amp; Kegiatan Organisasi</h2>
            <p class="text-xs text-slate-500 mt-0.5">Dokumentasi kegiatan, informasi rekrutmen, dan rilis berita dari <?= esc($org['name']) ?>.</p>
          </div>
        </div>

        <?php if (!empty($posts)): ?>
          <div class="grid sm:grid-cols-2 gap-5">
            <?php foreach ($posts as $p): ?>
              <article class="clean-post-card flex flex-col justify-between overflow-hidden">
                <div>
                  <!-- Cover Image -->
                  <div class="w-full h-44 bg-slate-100 relative overflow-hidden">
                    <?php if (!empty($p['cover_image'])): ?>
                      <img src="<?= esc(base_url($p['cover_image'])) ?>" alt="<?= esc($p['title']) ?>" class="w-full h-full object-cover">
                    <?php else: ?>
                      <div class="w-full h-full flex flex-col items-center justify-center bg-slate-100 text-slate-400 p-4 text-center">
                        <span class="material-symbols-outlined text-[36px] text-slate-400 mb-1">newspaper</span>
                        <span class="text-xs font-bold text-slate-600"><?= esc($org['name']) ?></span>
                      </div>
                    <?php endif; ?>

                    <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-slate-900/80 backdrop-blur-md text-white text-[10px] font-extrabold uppercase tracking-wider">
                      <?= esc($p['category_name'] ?? 'Kegiatan') ?>
                    </span>
                  </div>

                  <!-- Content info -->
                  <div class="p-5">
                    <div class="flex items-center gap-2 text-xs text-slate-400 mb-2">
                      <span class="flex items-center gap-1">
                        <i class="fa-regular fa-calendar text-[11px]"></i>
                        <?= !empty($p['published_at']) ? date('d M Y', strtotime($p['published_at'])) : date('d M Y', strtotime($p['created_at'])) ?>
                      </span>
                    </div>

                    <h3 class="text-base font-extrabold text-slate-900 leading-snug line-clamp-2 hover:text-[#005BAC] transition-colors">
                      <a href="<?= base_url('berita/' . esc($p['slug'])) ?>" target="_blank" rel="noopener noreferrer">
                        <?= esc(format_title_case($p['title'])) ?>
                      </a>
                    </h3>

                    <p class="text-xs text-slate-600 leading-relaxed mt-2 line-clamp-3">
                      <?= esc(safe_excerpt($p['excerpt'] ?? '', $p['content'] ?? '')) ?>
                    </p>
                  </div>
                </div>

                <div class="px-5 pb-5 pt-3 border-t border-slate-100 flex items-center justify-between">
                  <span class="text-[11px] font-semibold text-slate-400">
                    <?= esc($p['author_name'] ?? $org['name']) ?>
                  </span>
                  <a href="<?= base_url('berita/' . esc($p['slug'])) ?>" target="_blank" rel="noopener noreferrer"
                     class="text-xs font-bold text-[#005BAC] hover:text-slate-900 flex items-center gap-1 transition-colors">
                    <span>Baca Selengkapnya</span>
                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                  </a>
                </div>
              </article>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <div class="rounded-2xl border border-slate-200/80 bg-white p-10 text-center">
            <div class="w-14 h-14 mx-auto rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mb-3">
              <span class="material-symbols-outlined text-[28px]">article</span>
            </div>
            <h3 class="text-base font-bold text-slate-800">Belum Ada Artikel Kegiatan</h3>
            <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">
              Akun resmi <?= esc($org['name']) ?> belum mengunggah rilis artikel atau dokumentasi kegiatan.
            </p>
          </div>
        <?php endif; ?>

      </div>

    </div>

    <!-- Right Sidebar: Struktur, Divisi & Informasi Tambahan (1 Col) -->
    <div class="space-y-6">
      
      <!-- Box Struktur & Divisi -->
      <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm">
        <div class="flex items-center gap-2 mb-4 pb-3 border-b border-slate-100">
          <span class="material-symbols-outlined text-[20px] text-[#005BAC]">account_tree</span>
          <h3 class="text-base font-extrabold text-slate-900">Struktur &amp; Divisi</h3>
        </div>

        <?php if (empty($sections)): ?>
          <p class="text-xs text-slate-500 leading-relaxed">
            Struktur divisi atau kepengurusan belum ditambahkan. Pengurus dapat melengkapinya melalui portal admin ormawa.
          </p>
        <?php else: ?>
          <div class="space-y-3">
            <?php foreach ($sections as $s): ?>
              <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                <div class="font-bold text-slate-900 text-xs sm:text-sm flex items-center justify-between">
                  <span><?= esc($s['title']) ?></span>
                </div>
                <?php if (!empty($s['content'])): ?>
                  <div class="text-xs text-slate-600 mt-2 leading-relaxed">
                    <?= sanitize_html($s['content']) ?>
                  </div>
                <?php endif; ?>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>

      <!-- Box Informasi Legalitas Kampus -->
      <div class="bg-slate-50 rounded-2xl border border-slate-200 p-6 text-xs text-slate-700">
        <div class="flex items-center gap-2 font-extrabold text-slate-900 mb-2">
          <span class="material-symbols-outlined text-[18px] text-[#005BAC]">verified_user</span>
          <span>Legalitas Organisasi</span>
        </div>
        <p class="leading-relaxed text-slate-600 mb-3">
          Organisasi ini terdaftar dan berada di bawah binaan Wakil Direktur Bidang Kemahasiswaan Politeknik Negeri Sriwijaya.
        </p>
        <div class="pt-3 border-t border-slate-200 flex items-center justify-between font-bold text-slate-800">
          <span>Status Ormawa</span>
          <span class="text-emerald-700 font-extrabold">Aktif &amp; Terverifikasi</span>
        </div>
      </div>

    </div>

  </div>
</div>
<!-- END: Main Body Content -->

<?= $this->endSection() ?>
