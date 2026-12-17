<!doctype html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">

  <title><?= esc($title ?? 'Admin Panel') ?></title>

  <!-- Tailwind CSS (hasil build — lihat tailwind.app.config.js, bangun dengan: npm run build:css) -->
  <link rel="stylesheet" href="<?= base_url('css/tailwind-app.css') ?>">

  <?= $this->renderSection('head') ?>
</head>

<body class="bg-slate-50 text-slate-800 antialiased">
<?= view('partials/polsri_loader') ?>
<?php
  /**
   * =========================
   * ACTIVE NAV + ORG CONTEXT
   * =========================
   * - activeNav dipakai untuk highlight menu
   * - support prefix: organisasi.sections dianggap aktif untuk organisasi
   */
  $activeNav = $activeNav ?? 'dashboard';
  $org       = $org ?? null; // sections controller kirim 'org'

  $isActive = function(string $key) use ($activeNav): bool {
    if ($activeNav === $key) return true;
    return str_starts_with($activeNav, $key . '.');
  };

  // ====== Mini helper icon SVG (tanpa library) ======
  $icon = function(string $name): string {
    return match($name){
      'dashboard' => '<svg viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 13h8V3H3v10zm10 8h8V11h-8v10zM3 21h8v-6H3v6zm10-10h8V3h-8v8z"/></svg>',
      'posts' => '<svg viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16v4H4zM4 10h16v4H4zM4 16h10v4H4z"/></svg>',
      'categories' => '<svg viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 7a3 3 0 0 1 3-3h4l2 2h4a3 3 0 0 1 3 3v9a3 3 0 0 1-3 3H7a3 3 0 0 1-3-3V7z"/></svg>',
      'widgets' => '<svg viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="8" height="8" rx="2"/><rect x="13" y="3" width="8" height="5" rx="2"/><rect x="13" y="10" width="8" height="11" rx="2"/><rect x="3" y="13" width="8" height="8" rx="2"/></svg>',
      'menus' => '<svg viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h10"/></svg>',
      'events' => '<svg viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>',
      'beasiswa' => '<svg viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10L12 4 2 10l10 6 10-6z"/><path d="M6 12v5c0 1 3 3 6 3s6-2 6-3v-5"/></svg>',

      // ARTIKEL UMUM
      'umum' => '<svg viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M19 20H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v1m2 13a2 2 0 0 1-2-2V9a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2z"/>
        <path d="M7 8h6M7 12h4"/>
      </svg>',

      // ORGANISASI
      'organisasi' => '<svg viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M5 10l7-6 7 6"/>
        <path d="M7 21v-7a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v7"/>
        <path d="M9 21v-4h6v4"/>
      </svg>',

      // SECTIONS (baru)
      'sections' => '<svg viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M4 6h16M4 12h16M4 18h10"/>
      </svg>',

      'downloads' => '<svg viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
        <path d="M7 10l5 5 5-5"/>
        <path d="M12 15V3"/>
      </svg>',
      'prestasi' => '<svg viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"><path d="M8 21h8"/><path d="M12 17v4"/><path d="M7 4h10"/><path d="M7 4a5 5 0 0 0 10 0"/><circle cx="12" cy="9" r="3"/></svg>',
      'galeri' => '<svg viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>',
      'carousel' => '<svg viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M8 5v14M16 5v14"/></svg>',
      'settings' => '<svg viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.6 1.6 0 0 0 .3 1.7l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.6 1.6 0 0 0-1.7-.3 1.6 1.6 0 0 0-1 1.5V22a2 2 0 1 1-4 0v-.2a1.6 1.6 0 0 0-1-1.5 1.6 1.6 0 0 0-1.7.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1A1.6 1.6 0 0 0 4.6 15a1.6 1.6 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1A1.6 1.6 0 0 0 4.6 9a1.6 1.6 0 0 0-.3-1.7l-.1-.1A2 2 0 1 1 7 4.4l.1.1A1.6 1.6 0 0 0 9 4.6 1.6 1.6 0 0 0 10.5 3V3a2 2 0 1 1 4 0v.1A1.6 1.6 0 0 0 15 4.6a1.6 1.6 0 0 0 1.7-.3l.1-.1A2 2 0 1 1 20 7l-.1.1A1.6 1.6 0 0 0 19.4 9c0 .6.3 1.2.9 1.5H21a2 2 0 1 1 0 4h-.1a1.6 1.6 0 0 0-1.5 1z"/></svg>',
      'users' => '<svg viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
      'sertifikat' => '<svg viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="14" rx="2"/><path d="M7 8h10M7 12h6"/><circle cx="17" cy="14" r="3"/><path d="M15.5 16.5L15 21l2-1 2 1-.5-4.5"/></svg>',
      'notifikasi' => '<svg viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>',
      default => '<span class="w-5 h-5 inline-block"></span>'
    };
  };

  // ====== Menu Admin (update + Organisasi) ======
  $me = session()->get('user');
  $isOrmawa = ($me['role'] ?? '') === 'mahasiswa';

  $notifUnread = 0;
  $notifLatest = [];
  if (! empty($me)) {
      try {
          $notifUnread = \App\Libraries\NotificationService::unreadCount((array) $me);
          $notifLatest = \App\Libraries\NotificationService::getForUser((array) $me, 8);
      } catch (\Throwable $e) {
          $notifUnread = 0;
          $notifLatest = [];
      }
  }

  if ($isOrmawa) {
      $myOrgId    = (int) ($me['organization_id'] ?? 0);
      $orgEditUrl = $myOrgId > 0 ? base_url("admin/organisasi/{$myOrgId}/edit") : base_url('admin');
      $orgSecUrl  = $myOrgId > 0 ? base_url("admin/organisasi/{$myOrgId}/sections") : base_url('admin');

      $adminMenus = [
          ['key'=>'dashboard','label'=>'Dashboard Ormawa','url'=>base_url('admin'),'icon'=>'dashboard'],
          ['key'=>'notifikasi','label'=>'Notifikasi','url'=>base_url('admin/notifikasi'),'icon'=>'notifikasi','badge'=>$notifUnread],
          ['key'=>'organisasi','label'=>'Profil Organisasi','url'=>$orgEditUrl,'icon'=>'organisasi'],
          ['key'=>'sections','label'=>'Struktur & Divisi','url'=>$orgSecUrl,'icon'=>'sections'],
          ['key'=>'posts','label'=>'Artikel Kegiatan','url'=>base_url('admin/posts'),'icon'=>'posts'],
          ['key'=>'sertifikat','label'=>'Pengajuan Sertifikat','url'=>base_url('admin/sertifikat'),'icon'=>'sertifikat'],
      ];
  } else {
      $adminMenus = [
          ['key'=>'dashboard','label'=>'Dashboard','url'=>base_url('admin'),'icon'=>'dashboard'],
          ['key'=>'notifikasi','label'=>'Notifikasi','url'=>base_url('admin/notifikasi'),'icon'=>'notifikasi','badge'=>$notifUnread],
          ['key'=>'categories','label'=>'Kategori','url'=>base_url('admin/categories'),'icon'=>'categories'],
          ['key'=>'widgets','label'=>'Widget Sidebar','url'=>base_url('admin/widgets'),'icon'=>'widgets'],
          ['key'=>'menus','label'=>'Menu Navigasi','url'=>base_url('admin/menus'),'icon'=>'menus'],
          ['key'=>'events','label'=>'Agenda / Event','url'=>base_url('admin/events'),'icon'=>'events'],
          ['key'=>'beasiswa','label'=>'Beasiswa / Lowongan','url'=>base_url('admin/beasiswa'),'icon'=>'beasiswa'],
          ['key'=>'kreativitas','label'=>'Program Kreativitas','url'=>base_url('admin/kreativitas'),'icon'=>'beasiswa'],
          ['key'=>'pengabdian','label'=>'Pengabdian Masyarakat','url'=>base_url('admin/pengabdian'),'icon'=>'beasiswa'],

          // ARTIKEL UMUM
          ['key'=>'umum','label'=>'Artikel Umum','url'=>base_url('admin/umum'),'icon'=>'umum'],

          // ORGANISASI
          ['key'=>'organisasi','label'=>'Organisasi Mahasiswa','url'=>base_url('admin/organisasi'),'icon'=>'organisasi'],

          ['key'=>'downloads','label'=>'Dokumen & Unduhan','url'=>base_url('admin/downloads'),'icon'=>'downloads'],
          ['key'=>'sertifikat','label'=>'Sertifikat, Proposal & LPJ','url'=>base_url('admin/sertifikat'),'icon'=>'sertifikat'],
          ['key'=>'prestasi','label'=>'Prestasi Mahasiswa','url'=>base_url('admin/prestasi'),'icon'=>'prestasi'],
          ['key'=>'galeri','label'=>'Galeri','url'=>base_url('admin/galeri'),'icon'=>'galeri'],
          // ['key'=>'carousel','label'=>'Carousel Beranda','url'=>base_url('admin/carousel'),'icon'=>'carousel'],
          ['key'=>'users','label'=>'Manajemen User','url'=>base_url('admin/users'),'icon'=>'users'],
          ['key'=>'settings','label'=>'Pengaturan Situs','url'=>base_url('admin/settings'),'icon'=>'settings'],
      ];

      // Manajemen User hanya untuk role admin (role wadir tidak melihat menunya).
      if (($me['role'] ?? '') !== 'admin') {
          $adminMenus = array_values(array_filter($adminMenus, static fn($m) => $m['key'] !== 'users'));
      }
  }
?>

<div class="min-h-screen w-full flex">

  <!-- ===== SIDEBAR DESKTOP (collapsible) ===== -->
  <aside id="adminSidebar"
         class="hidden md:flex md:flex-col bg-white border-r border-slate-200
                w-72 transition-all duration-200 ease-out">

    <!-- Brand -->
    <div class="h-16 flex items-center gap-3 px-4 border-b border-slate-100">
      <div class="w-10 h-10 rounded-xl bg-polsri text-white grid place-items-center font-extrabold shadow-soft2">
        <?= $isOrmawa ? strtoupper(substr($me['org_name'] ?? 'O', 0, 1)) : 'P' ?>
      </div>
      <div class="leading-tight sidebar-label overflow-hidden">
        <div class="font-semibold text-slate-900 truncate"><?= esc($isOrmawa ? ($me['org_name'] ?? 'Polsri Ormawa') : 'Polsri Admin') ?></div>
        <div class="text-xs text-slate-500 truncate"><?= esc($isOrmawa ? ('Portal ' . ($me['org_type'] ?? 'Ormawa')) : 'Layanan Kemahasiswaan') ?></div>
      </div>

      <!-- Collapse button -->
      <button id="collapseSidebar"
              class="ml-auto w-9 h-9 grid place-items-center rounded-xl hover:bg-slate-100 text-slate-600 shrink-0"
              title="Collapse sidebar">
        «
      </button>
    </div>

    <!-- Menu -->
    <nav class="flex-1 p-3 overflow-y-auto">
      <div class="text-[11px] uppercase text-slate-400 font-semibold px-3 py-2 sidebar-label">
        <?= $isOrmawa ? 'Menu Ormawa' : 'Menu Admin' ?>
      </div>

      <ul class="space-y-1">
        <?php foreach($adminMenus as $m): ?>
        <?php $active = $isActive($m['key']); ?>
        <li>
          <a href="<?= esc($m['url']) ?>"
             class="group flex items-center gap-3 px-3 py-2 rounded-xl transition
                    <?= $active
                      ? 'bg-polsri text-white shadow-soft'
                      : 'text-slate-700 hover:bg-slate-100' ?>">
            <span class="<?= $active ? 'text-white' : 'text-slate-500 group-hover:text-slate-700' ?>">
              <?= $icon($m['icon']) ?>
            </span>
            <span class="font-medium sidebar-label"><?= esc($m['label']) ?></span>

            <?php if (! empty($m['badge'])): ?>
              <span class="ml-auto px-2 py-0.5 rounded-full text-[11px] font-bold sidebar-label <?= $active ? 'bg-white text-slate-900' : 'bg-rose-600 text-white' ?>">
                <?= (int) $m['badge'] ?>
              </span>
            <?php elseif($active): ?>
              <span class="ml-auto w-2 h-2 rounded-full bg-white/90 sidebar-label"></span>
            <?php endif; ?>
          </a>
        </li>
        <?php endforeach; ?>
      </ul>

      <!-- SUBMENU ORGANISASI (DESKTOP - Hanya Super Admin) -->
      <?php if (!$isOrmawa && str_starts_with($activeNav, 'organisasi')): ?>
        <div class="mt-4 border-t border-slate-200 pt-3">
          <div class="text-[11px] uppercase text-slate-400 font-semibold px-3 py-2 sidebar-label">
            Kelola Organisasi
          </div>

          <div class="space-y-1">
            <a href="<?= base_url('admin') ?>/organisasi"
               class="group flex items-center gap-3 px-3 py-2 rounded-xl transition
                      <?= $activeNav === 'organisasi' ? 'bg-slate-900 text-white shadow-soft2' : 'text-slate-700 hover:bg-slate-100' ?>">
              <span class="<?= $activeNav === 'organisasi' ? 'text-white' : 'text-slate-500 group-hover:text-slate-700' ?>">
                <?= $icon('organisasi') ?>
              </span>
              <span class="font-medium sidebar-label">Data Organisasi</span>
            </a>

            <a href="<?= base_url('admin') ?>/organisasi/create"
               class="group flex items-center gap-3 px-3 py-2 rounded-xl transition
                      <?= $activeNav === 'organisasi.create' ? 'bg-slate-900 text-white shadow-soft2' : 'text-slate-700 hover:bg-slate-100' ?>">
              <span class="<?= $activeNav === 'organisasi.create' ? 'text-white' : 'text-slate-500 group-hover:text-slate-700' ?>">
                +
              </span>
              <span class="font-medium sidebar-label">Tambah Organisasi</span>
            </a>

            <?php if (!empty($org) && !empty($org['id'])): ?>
              <a href="<?= base_url('admin') ?>/organisasi/<?= (int)$org['id'] ?>/sections"
                 class="group flex items-center gap-3 px-3 py-2 rounded-xl transition
                        <?= str_starts_with($activeNav, 'organisasi.sections') ? 'bg-polsri text-white shadow-soft' : 'text-slate-700 hover:bg-slate-100' ?>">
                <span class="<?= str_starts_with($activeNav, 'organisasi.sections') ? 'text-white' : 'text-slate-500 group-hover:text-slate-700' ?>">
                  <?= $icon('sections') ?>
                </span>
                <span class="font-medium sidebar-label">Kelola Sections</span>
                <span class="ml-auto text-[11px] sidebar-label bg-white/15 px-2 py-1 rounded-lg">
                  <?= esc($org['name'] ?? 'Org') ?>
                </span>
              </a>

              <a href="<?= base_url('admin') ?>/organisasi/<?= (int)$org['id'] ?>/sections/create"
                 class="group flex items-center gap-3 px-3 py-2 rounded-xl transition
                        <?= $activeNav === 'organisasi.sections.create' ? 'bg-polsri text-white shadow-soft' : 'text-slate-700 hover:bg-slate-100' ?>">
                <span class="<?= $activeNav === 'organisasi.sections.create' ? 'text-white' : 'text-slate-500 group-hover:text-slate-700' ?>">
                  +
                </span>
                <span class="font-medium sidebar-label">Tambah Section</span>
              </a>
            <?php endif; ?>
          </div>
        </div>
      <?php endif; ?>

      <div class="my-4 border-t border-slate-200"></div>

      <!-- Quick stats -->
      <div class="px-3 sidebar-label">
        <div class="text-xs text-slate-500 mb-2">Ringkas</div>
        <div class="grid grid-cols-2 gap-2 text-sm">
          <div class="bg-slate-50 rounded-xl p-3">
            <div class="text-slate-500 text-xs">Total Post</div>
            <div class="font-semibold text-slate-900">
              <?= number_format($stats['totalPosts'] ?? $postCount ?? 0) ?>
            </div>
          </div>
          <div class="bg-slate-50 rounded-xl p-3">
            <div class="text-slate-500 text-xs">Published</div>
            <div class="font-semibold text-slate-900">
              <?= number_format($stats['published'] ?? 0) ?>
            </div>
          </div>
        </div>
      </div>
    </nav>

    <!-- Footer sidebar -->
    <div class="p-3 border-t border-slate-100">
      <?php if ($isOrmawa && !empty($me['org_slug'])): ?>
        <a href="<?= base_url('organisasi/' . esc($me['org_slug'])) ?>" target="_blank"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-950 transition border border-amber-200 shadow-sm">
          <span class="text-amber-700">
            <svg viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/>
            </svg>
          </span>
          <span class="sidebar-label text-xs font-bold leading-tight">Lihat Profil Web (Tab Baru)</span>
        </a>
      <?php else: ?>
        <a href="<?= base_url() ?>" target="_blank"
           class="flex items-center gap-3 px-3 py-2 rounded-xl bg-slate-50 hover:bg-slate-100 text-slate-700 transition">
          <span class="text-slate-500">
            <svg viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2">
              <circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15 15 0 0 1 0 20M12 2a15 15 0 0 0 0 20"/>
            </svg>
          </span>
          <span class="sidebar-label text-sm font-medium">Lihat Situs</span>
        </a>
      <?php endif; ?>
    </div>
  </aside>

  <!-- ===== SIDEBAR MOBILE (drawer) ===== -->
  <aside id="mobileSidebar"
         class="fixed md:hidden inset-y-0 left-0 z-50 w-72 bg-white border-r border-slate-200
                transform -translate-x-full transition duration-200 ease-out">

    <div class="h-16 flex items-center gap-3 px-4 border-b border-slate-100">
      <div class="w-10 h-10 rounded-xl bg-polsri text-white grid place-items-center font-extrabold shadow-soft2">
        <?= $isOrmawa ? strtoupper(substr($me['org_name'] ?? 'O', 0, 1)) : 'P' ?>
      </div>
      <div class="leading-tight overflow-hidden">
        <div class="font-semibold text-slate-900 truncate"><?= esc($isOrmawa ? ($me['org_name'] ?? 'Polsri Ormawa') : 'Polsri Admin') ?></div>
        <div class="text-xs text-slate-500 truncate"><?= esc($isOrmawa ? ('Portal ' . ($me['org_type'] ?? 'Ormawa')) : 'Layanan Kemahasiswaan') ?></div>
      </div>
      <button id="closeMobileSidebar"
              class="ml-auto w-9 h-9 grid place-items-center rounded-xl hover:bg-slate-100 shrink-0 text-slate-600" aria-label="Tutup Menu">
        <svg viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6L6 18M6 6l12 12"/></svg>
      </button>
    </div>

    <nav class="p-3 overflow-y-auto">
      <ul class="space-y-1">
        <?php foreach($adminMenus as $m): ?>
        <?php $active = $isActive($m['key']); ?>
        <li>
          <a href="<?= esc($m['url']) ?>"
             class="flex items-center gap-3 px-3 py-2 rounded-xl transition
                    <?= $active ? 'bg-polsri text-white shadow-soft' : 'text-slate-700 hover:bg-slate-100' ?>">
            <span class="<?= $active ? 'text-white' : 'text-slate-500' ?>">
              <?= $icon($m['icon']) ?>
            </span>
            <span class="font-medium"><?= esc($m['label']) ?></span>
            <?php if (! empty($m['badge'])): ?>
              <span class="ml-auto px-2 py-0.5 rounded-full text-[11px] font-bold <?= $active ? 'bg-white text-slate-900' : 'bg-rose-600 text-white' ?>">
                <?= (int) $m['badge'] ?>
              </span>
            <?php endif; ?>
          </a>
        </li>
        <?php endforeach; ?>
      </ul>

      <!-- SUBMENU ORGANISASI (MOBILE - Hanya Super Admin) -->
      <?php if (!$isOrmawa && str_starts_with($activeNav, 'organisasi')): ?>
        <div class="mt-4 border-t border-slate-200 pt-3">
          <div class="text-[11px] uppercase text-slate-400 font-semibold px-3 py-2">
            Kelola Organisasi
          </div>

          <div class="space-y-1">
            <a href="<?= base_url('admin') ?>/organisasi"
               class="flex items-center gap-3 px-3 py-2 rounded-xl transition
                      <?= $activeNav === 'organisasi' ? 'bg-slate-900 text-white' : 'text-slate-700 hover:bg-slate-100' ?>">
              <span><?= $icon('organisasi') ?></span>
              <span class="font-medium">Data Organisasi</span>
            </a>

            <a href="<?= base_url('admin') ?>/organisasi/create"
               class="flex items-center gap-3 px-3 py-2 rounded-xl transition
                      <?= $activeNav === 'organisasi.create' ? 'bg-slate-900 text-white' : 'text-slate-700 hover:bg-slate-100' ?>">
              <span>+</span>
              <span class="font-medium">Tambah Organisasi</span>
            </a>

            <?php if (!empty($org) && !empty($org['id'])): ?>
              <a href="<?= base_url('admin') ?>/organisasi/<?= (int)$org['id'] ?>/sections"
                 class="flex items-center gap-3 px-3 py-2 rounded-xl transition
                        <?= str_starts_with($activeNav, 'organisasi.sections') ? 'bg-polsri text-white shadow-soft' : 'text-slate-700 hover:bg-slate-100' ?>">
                <span><?= $icon('sections') ?></span>
                <span class="font-medium">Kelola Sections</span>
              </a>

              <a href="<?= base_url('admin') ?>/organisasi/<?= (int)$org['id'] ?>/sections/create"
                 class="flex items-center gap-3 px-3 py-2 rounded-xl transition
                        <?= $activeNav === 'organisasi.sections.create' ? 'bg-polsri text-white shadow-soft' : 'text-slate-700 hover:bg-slate-100' ?>">
                <span>+</span>
                <span class="font-medium">Tambah Section</span>
              </a>
            <?php endif; ?>
          </div>
        </div>
      <?php endif; ?>
    </nav>
  </aside>

  <div id="sidebarOverlay"
       class="fixed md:hidden inset-0 bg-black/40 z-40 hidden"></div>

  <!-- ===== MAIN AREA ===== -->
  <div class="flex-1 min-w-0 w-full">

    <!-- TOPBAR -->
    <header class="sticky top-0 z-30 bg-white/90 backdrop-blur border-b border-slate-200">
      <div class="h-16 px-4 md:px-6 flex items-center justify-between gap-3">

        <!-- left -->
        <div class="flex items-center gap-2 min-w-0">
          <button id="openMobileSidebar"
                  class="md:hidden w-10 h-10 grid place-items-center rounded-xl hover:bg-slate-100 text-slate-700" aria-label="Buka Menu">
            <svg viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
          </button>

          <div class="min-w-0">
            <div class="font-semibold text-slate-900 truncate">
              <?= esc($pageTitle ?? 'Dashboard') ?>
            </div>
            <div class="text-xs text-slate-500 truncate">
              <?= esc($pageSubtitle ?? 'Panel Admin Polsri') ?>
            </div>
          </div>
        </div>

        <!-- right actions -->
        <div class="flex items-center gap-2 shrink-0">
          <a href="<?= base_url('admin') ?>/posts/create"
             class="hidden sm:inline-flex items-center gap-2 px-3 py-2 rounded-xl bg-polsri text-white shadow-soft hover:bg-polsri-700 transition text-sm">
            + Tulis Artikel
          </a>

          <!-- tombol cepat admin -->
          <?php if (!$isOrmawa): ?>
            <a href="<?= base_url('admin') ?>/organisasi/create"
               class="hidden sm:inline-flex items-center gap-2 px-3 py-2 rounded-xl bg-polsri text-white shadow-soft hover:bg-polsri-700 transition text-sm">
              <?= $icon('organisasi') ?> <span>+ Organisasi</span>
            </a>

            <a href="<?= base_url('admin') ?>/downloads/create"
               class="hidden sm:inline-flex items-center gap-2 px-3 py-2 rounded-xl bg-slate-800 text-white shadow-soft hover:bg-slate-900 transition text-sm">
              <?= $icon('downloads') ?> <span>Upload PDF</span>
            </a>
          <?php else: ?>
            <?php if (!empty($me['org_slug'])): ?>
              <a href="<?= base_url('organisasi/' . esc($me['org_slug'])) ?>" target="_blank"
                 class="hidden sm:inline-flex items-center gap-2 px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-200 transition text-sm font-semibold">
                <svg viewBox="0 0 24 24" class="w-4 h-4 text-[#005BAC]" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                <span>Lihat Profil Web</span>
              </a>
            <?php endif; ?>
          <?php endif; ?>

          <!-- Lonceng Notifikasi -->
          <div class="relative" id="adminNotifWrapper">
            <button type="button" id="adminNotifBtn" aria-label="Notifikasi" aria-expanded="false"
                    class="relative w-10 h-10 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 flex items-center justify-center transition">
              <?= $icon('notifikasi') ?>
              <span id="adminNotifBadge"
                    class="<?= $notifUnread > 0 ? '' : 'hidden' ?> absolute -top-1.5 -right-1.5 min-w-[20px] h-5 px-1.5 rounded-full bg-rose-600 text-white text-[10px] font-bold flex items-center justify-center shadow-sm">
                <?= $notifUnread > 99 ? '99+' : $notifUnread ?>
              </span>
            </button>

            <div id="adminNotifDropdown"
                 class="hidden absolute right-0 mt-2 w-80 sm:w-96 bg-white rounded-2xl border border-slate-200 shadow-xl z-50 overflow-hidden">
              <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between gap-2 bg-slate-50">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-700">Notifikasi</span>
                <div class="flex items-center gap-2">
                  <?php if ($notifUnread > 0): ?>
                    <form method="post" action="<?= base_url('admin/notifikasi/read-all') ?>">
                      <?= csrf_field() ?>
                      <button type="submit" class="text-[11px] font-semibold text-[#005BAC] hover:underline">
                        Tandai semua dibaca
                      </button>
                    </form>
                  <?php endif; ?>
                  <a href="<?= base_url('admin/notifikasi') ?>" class="text-[11px] font-semibold text-slate-600 hover:text-slate-900">
                    Semua →
                  </a>
                </div>
              </div>

              <div id="adminNotifList" class="divide-y divide-slate-100 overflow-y-auto" style="max-height: 22rem;">
                <?php if (empty($notifLatest)): ?>
                  <div class="p-6 text-center text-xs text-slate-500">Belum ada notifikasi.</div>
                <?php else: ?>
                  <?php foreach ($notifLatest as $nf): ?>
                    <?php $nfRead = (int) ($nf['is_read'] ?? 0) === 1; ?>
                    <a href="<?= base_url('admin/notifikasi/' . (int) $nf['id'] . '/open') ?>"
                       class="block px-4 py-3 hover:bg-slate-50 transition <?= $nfRead ? 'bg-white' : 'bg-sky-50/50' ?>">
                      <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-bold text-slate-900 flex items-center gap-1.5">
                          <?php if (! $nfRead): ?>
                            <span class="w-2 h-2 rounded-full bg-rose-600 shrink-0"></span>
                          <?php endif; ?>
                          <span><?= esc($nf['title']) ?></span>
                        </span>
                        <span class="text-[10px] text-slate-400 shrink-0">
                          <?= ! empty($nf['created_at']) ? esc(date('d M H:i', strtotime((string) $nf['created_at']))) : '' ?>
                        </span>
                      </div>
                      <p class="text-xs text-slate-600 mt-1 line-clamp-2"><?= esc($nf['message']) ?></p>
                    </a>
                  <?php endforeach; ?>
                <?php endif; ?>
              </div>
            </div>
          </div>

          <a href="<?= base_url('logout') ?>"
             class="inline-flex items-center px-3 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 text-sm">
            Keluar
          </a>
        </div>
      </div>
    </header>

    <!-- CONTENT WRAPPER (FULL WIDTH FLUID) -->
    <main class="w-full px-4 md:px-6 py-5">
      <?= $this->renderSection('content') ?>
    </main>

    <footer class="px-4 md:px-6 py-4 text-xs text-slate-500">
      © <?= date('Y') ?> Polsri Admin Panel
    </footer>

  </div>
</div>

<script>
  // ===== Desktop collapse sidebar =====
  const desktopSidebar = document.getElementById('adminSidebar');
  const collapseBtn    = document.getElementById('collapseSidebar');

  function setCollapsed(collapsed){
    if (!desktopSidebar) return;
    desktopSidebar.dataset.collapsed = collapsed ? '1' : '0';
    desktopSidebar.classList.toggle('w-20', collapsed);
    desktopSidebar.classList.toggle('w-72', !collapsed);

    // hide/show labels
    document.querySelectorAll('.sidebar-label').forEach(el=>{
      el.classList.toggle('hidden', collapsed);
    });

    collapseBtn.textContent = collapsed ? '»' : '«';
    localStorage.setItem('adminSidebarCollapsed', collapsed ? '1' : '0');
  }

  const saved = localStorage.getItem('adminSidebarCollapsed');
  if (saved === '1') setCollapsed(true);

  collapseBtn?.addEventListener('click', ()=>{
    const isCollapsed = desktopSidebar.dataset.collapsed === '1';
    setCollapsed(!isCollapsed);
  });

  // ===== Mobile drawer sidebar =====
  const mobileSidebar = document.getElementById('mobileSidebar');
  const overlay       = document.getElementById('sidebarOverlay');
  const openBtn       = document.getElementById('openMobileSidebar');
  const closeBtn      = document.getElementById('closeMobileSidebar');

  function openMobile(){
    mobileSidebar.classList.remove('-translate-x-full');
    overlay.classList.remove('hidden');
  }
  function closeMobile(){
    mobileSidebar.classList.add('-translate-x-full');
    overlay.classList.add('hidden');
  }

  openBtn?.addEventListener('click', openMobile);
  closeBtn?.addEventListener('click', closeMobile);
  overlay?.addEventListener('click', closeMobile);

  // ===== Dropdown & Live Polling Notifikasi =====
  (function () {
    const wrapper = document.getElementById('adminNotifWrapper');
    const btn     = document.getElementById('adminNotifBtn');
    const drop    = document.getElementById('adminNotifDropdown');
    const badge   = document.getElementById('adminNotifBadge');
    const listEl  = document.getElementById('adminNotifList');
    if (!wrapper || !btn || !drop) return;

    btn.addEventListener('click', (e) => {
      e.stopPropagation();
      const willOpen = drop.classList.contains('hidden');
      drop.classList.toggle('hidden', !willOpen);
      btn.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
    });

    document.addEventListener('click', (e) => {
      if (!wrapper.contains(e.target)) {
        drop.classList.add('hidden');
        btn.setAttribute('aria-expanded', 'false');
      }
    });

    function escHtml(str) {
      return String(str || '').replace(/[&<>"']/g, (m) => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
      }[m]));
    }

    async function pollNotifications() {
      try {
        const res = await fetch('<?= base_url('admin/notifikasi/poll') ?>', { credentials: 'same-origin' });
        if (!res.ok) return;
        const data = await res.json();
        const cnt = Number(data.unreadCount || 0);
        if (badge) {
          badge.textContent = cnt > 99 ? '99+' : String(cnt);
          badge.classList.toggle('hidden', cnt <= 0);
        }
        if (listEl && Array.isArray(data.items)) {
          if (data.items.length === 0) {
            listEl.innerHTML = '<div class="p-6 text-center text-xs text-slate-500">Belum ada notifikasi.</div>';
          } else {
            listEl.innerHTML = data.items.map((nf) => {
              const dot = nf.is_read ? '' : '<span class="w-2 h-2 rounded-full bg-rose-600 shrink-0"></span>';
              const bg  = nf.is_read ? 'bg-white' : 'bg-sky-50/50';
              return '<a href="' + escHtml(nf.open_url) + '" class="block px-4 py-3 hover:bg-slate-50 transition ' + bg + '">'
                + '<div class="flex items-center justify-between gap-2">'
                + '<span class="text-xs font-bold text-slate-900 flex items-center gap-1.5">' + dot + '<span>' + escHtml(nf.title) + '</span></span>'
                + '<span class="text-[10px] text-slate-400 shrink-0">' + escHtml(nf.time_label) + '</span>'
                + '</div>'
                + '<p class="text-xs text-slate-600 mt-1 line-clamp-2">' + escHtml(nf.message) + '</p>'
                + '</a>';
            }).join('');
          }
        }
      } catch (err) {}
    }

    setInterval(pollNotifications, 30000);
  })();
</script>

<!-- Modal Konfirmasi Hapus -->
<style>
  #polsriDeleteModal {
    position: fixed;
    inset: 0;
    z-index: 9990;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 16px;
    background: rgba(15, 23, 42, 0.55);
    backdrop-filter: blur(4px);
    -webkit-backdrop-filter: blur(4px);
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
    transition: opacity 0.2s ease, visibility 0.2s ease;
  }
  #polsriDeleteModal.is-open {
    opacity: 1;
    visibility: visible;
    pointer-events: auto;
  }
  .polsri-modal-box {
    width: 100%;
    max-width: 410px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 20px;
    padding: 24px;
    box-shadow: 0 24px 48px -12px rgba(15, 23, 42, 0.25);
    transform: scale(0.95);
    transition: transform 0.2s ease;
    font-family: system-ui, -apple-system, sans-serif;
  }
  #polsriDeleteModal.is-open .polsri-modal-box {
    transform: scale(1);
  }
  .polsri-modal-icon {
    width: 48px;
    height: 48px;
    margin: 0 auto 14px;
    border-radius: 14px;
    background: #fef2f2;
    border: 1px solid #fecaca;
    color: #dc2626;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .polsri-modal-title {
    margin: 0;
    text-align: center;
    font-size: 17px;
    font-weight: 700;
    color: #0f172a;
  }
  .polsri-modal-msg {
    margin: 8px 0 0;
    text-align: center;
    font-size: 13.5px;
    line-height: 1.5;
    color: #475569;
  }
  .polsri-modal-actions {
    margin-top: 22px;
    display: flex;
    gap: 10px;
    justify-content: flex-end;
  }
  .polsri-btn-cancel {
    flex: 1;
    padding: 10px 16px;
    border-radius: 12px;
    border: 1px solid #cbd5e1;
    background: #ffffff;
    color: #334155;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.15s ease;
  }
  .polsri-btn-cancel:hover {
    background: #f8fafc;
  }
  .polsri-btn-confirm {
    flex: 1;
    padding: 10px 16px;
    border-radius: 12px;
    border: none;
    background: #dc2626;
    color: #ffffff;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.15s ease;
  }
  .polsri-btn-confirm:hover {
    background: #b91c1c;
  }
</style>

<div id="polsriDeleteModal" role="dialog" aria-modal="true" aria-labelledby="polsriDeleteTitle">
  <div class="polsri-modal-box">
    <div class="polsri-modal-icon">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M3 6h18"/>
        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/>
        <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
        <line x1="10" y1="11" x2="10" y2="17"/>
        <line x1="14" y1="11" x2="14" y2="17"/>
      </svg>
    </div>
    <h3 id="polsriDeleteTitle" class="polsri-modal-title">Konfirmasi Penghapusan</h3>
    <p id="polsriDeleteMsg" class="polsri-modal-msg">Apakah Anda yakin ingin menghapus data ini?</p>
    <div class="polsri-modal-actions">
      <button type="button" id="polsriDeleteCancel" class="polsri-btn-cancel">Batal</button>
      <button type="button" id="polsriDeleteConfirm" class="polsri-btn-confirm">Ya, Hapus</button>
    </div>
  </div>
</div>

<script>
  (function () {
    const modal = document.getElementById('polsriDeleteModal');
    const msgEl = document.getElementById('polsriDeleteMsg');
    const cancelBtn = document.getElementById('polsriDeleteCancel');
    const confirmBtn = document.getElementById('polsriDeleteConfirm');
    if (!modal) return;

    let pendingForm = null;

    function openDeleteModal(form, message) {
      pendingForm = form;
      msgEl.textContent = message || 'Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.';
      modal.classList.add('is-open');
      cancelBtn.focus();
    }

    function closeDeleteModal() {
      modal.classList.remove('is-open');
      pendingForm = null;
    }

    document.addEventListener('submit', function (e) {
      const form = e.target;
      if (!form || !form.hasAttribute('data-confirm')) return;
      e.preventDefault();
      e.stopImmediatePropagation();
      openDeleteModal(form, form.getAttribute('data-confirm'));
    }, true);

    confirmBtn.addEventListener('click', function () {
      if (!pendingForm) return;
      const formToSubmit = pendingForm;
      closeDeleteModal();
      if (typeof window.showPolsriLoader === 'function') {
        window.showPolsriLoader('Menghapus data...');
      }
      HTMLFormElement.prototype.submit.call(formToSubmit);
    });

    cancelBtn.addEventListener('click', closeDeleteModal);

    modal.addEventListener('click', function (e) {
      if (e.target === modal) closeDeleteModal();
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && modal.classList.contains('is-open')) {
        closeDeleteModal();
      }
    });
  })();
</script>

<?= $this->renderSection('scripts') ?>
</body>
</html>
