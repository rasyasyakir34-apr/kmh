<?php
// =============================
// Auto-detect layout (admin/public)
// =============================
$layout = 'layout/main';
$candidates = [
  APPPATH.'Views/admin/layout/main.php' => 'admin/layout/main',
  APPPATH.'Views/layouts/admin.php'     => 'layouts/admin',
  APPPATH.'Views/layout/admin.php'      => 'layout/admin',
  APPPATH.'Views/layout/main.php'       => 'layout/main',
];
foreach ($candidates as $file => $viewName) {
  if (is_file($file)) { $layout = $viewName; break; }
}
?>

<?= $this->extend($layout) ?>
<?= $this->section('content') ?>

<?php
  $title = $title ?? 'Organisasi (Admin)';
  $q     = $q ?? '';
  $rows  = $rows ?? [];
  $success = session()->getFlashdata('success');
  $errors  = session()->getFlashdata('errors');
?>

<section class="py-6">
  <div class="max-w-7xl mx-auto px-4 md:px-8">

    <!-- Header -->
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
      <div>
        <p class="text-xs font-semibold tracking-[0.18em] uppercase text-sky-600">
          Admin Panel
        </p>
        <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900 dark:text-slate-100">
          <?= esc($title) ?>
        </h1>
        <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">
          Kelola data organisasi yang tampil di halaman publik <span class="font-semibold">/organisasi</span>.
        </p>
      </div>

      <div class="flex gap-2">
        <a href="<?= base_url('admin/organisasi/create') ?>"
           class="inline-flex items-center gap-2 rounded-xl bg-sky-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-sky-700 transition">
          + Tambah Organisasi
        </a>
        <a href="<?= base_url('organisasi') ?>" target="_blank"
           class="inline-flex items-center gap-2 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 px-4 py-2 text-sm font-semibold text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800 transition">
          Lihat Publik ↗
        </a>
      </div>
    </div>

    <!-- Flash -->
    <?php if ($success): ?>
      <div class="mt-5 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 dark:border-emerald-900/40 dark:bg-emerald-950/40 dark:text-emerald-200">
        <?= esc($success) ?>
      </div>
    <?php endif; ?>

    <?php if (is_array($errors) && !empty($errors)): ?>
      <div class="mt-5 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800 dark:border-rose-900/40 dark:bg-rose-950/40 dark:text-rose-200">
        <div class="font-semibold mb-1">Terjadi kesalahan:</div>
        <ul class="list-disc pl-5 space-y-0.5">
          <?php foreach ($errors as $e): ?>
            <li><?= esc($e) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <!-- Filter -->
    <div class="mt-6 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-4 shadow-sm">
      <form method="GET" action="<?= base_url('admin/organisasi') ?>" class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex-1">
          <label class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1">
            Cari (nama / tipe / slug)
          </label>
          <input type="text" name="q" value="<?= esc($q) ?>"
                 placeholder="contoh: BEM / UKM / mpm"
                 class="w-full rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 px-3 py-2 text-sm text-slate-900 dark:text-slate-100 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500">
        </div>

        <div class="flex gap-2 sm:pt-6">
          <button type="submit"
                  class="inline-flex items-center gap-2 rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800 dark:bg-slate-100 dark:text-slate-900 dark:hover:bg-white transition">
            Cari
          </button>
          <a href="<?= base_url('admin/organisasi') ?>"
             class="inline-flex items-center gap-2 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 px-4 py-2 text-sm font-semibold text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800 transition">
            Reset
          </a>
        </div>
      </form>
    </div>

    <!-- Table / List -->
    <div class="mt-5 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm overflow-hidden">
      <?php if (empty($rows)): ?>
        <div class="p-6">
          <p class="text-sm text-slate-600 dark:text-slate-300">
            Belum ada data organisasi. Klik <span class="font-semibold">Tambah Organisasi</span> untuk input dari admin.
          </p>
        </div>
      <?php else: ?>

        <div class="overflow-x-auto">
          <table class="min-w-full text-sm">
            <thead class="bg-slate-50 dark:bg-slate-950/40">
              <tr class="text-left text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300">
                <th class="px-4 py-3">Tipe</th>
                <th class="px-4 py-3">Nama</th>
                <th class="px-4 py-3">Slug</th>
                <th class="px-4 py-3">Urut</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3">Aksi</th>
              </tr>
            </thead>

            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
              <?php foreach ($rows as $r): ?>
                <?php
                  $id = (int) ($r['id'] ?? 0);
                  $active = (int) ($r['is_active'] ?? 0) === 1;
                  $type = $r['type'] ?? 'UKM';
                  $slug = $r['slug'] ?? '';
                ?>
                <tr class="hover:bg-slate-50/70 dark:hover:bg-slate-950/30 transition">
                  <td class="px-4 py-3">
                    <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold
                                 <?= esc($active ? 'bg-sky-50 text-sky-700 dark:bg-sky-950/40 dark:text-sky-200' : 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-200') ?>">
                      <?= esc($type) ?>
                    </span>
                  </td>

                  <td class="px-4 py-3">
                    <div class="flex items-center gap-3">
                      <?php if (!empty($r['logo'])): ?>
                        <img src="<?= esc(base_url($r['logo'])) ?>" alt=""
                             class="h-10 w-10 rounded-lg object-contain border border-slate-200 dark:border-slate-800 bg-white p-0.5 shrink-0">
                      <?php endif; ?>
                      <div>
                        <div class="font-semibold text-slate-900 dark:text-slate-100"><?= esc($r['name'] ?? '-') ?></div>
                        <?php if (!empty($r['description'])): ?>
                          <div class="text-xs text-slate-500 dark:text-slate-300 line-clamp-1">
                            <?= esc($r['description']) ?>
                          </div>
                        <?php endif; ?>
                      </div>
                    </div>
                  </td>

                  <td class="px-4 py-3">
                    <code class="text-xs rounded-lg px-2 py-1 bg-slate-100 dark:bg-slate-800 text-slate-800 dark:text-slate-100">
                      <?= esc($slug) ?>
                    </code>
                    <?php if ($slug): ?>
                      <div class="mt-1">
                        <a class="text-xs font-semibold text-sky-600 hover:text-sky-700 dark:text-sky-300 dark:hover:text-sky-200"
                           href="<?= base_url('organisasi/'.$slug) ?>" target="_blank">
                          buka publik ↗
                        </a>
                      </div>
                    <?php endif; ?>
                  </td>

                  <td class="px-4 py-3 text-slate-700 dark:text-slate-200">
                    <?= esc((string)($r['sort_order'] ?? 0)) ?>
                  </td>

                  <td class="px-4 py-3">
                    <?php if ($active): ?>
                      <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-200">
                        Aktif
                      </span>
                    <?php else: ?>
                      <span class="inline-flex items-center rounded-full bg-rose-50 px-2.5 py-1 text-xs font-semibold text-rose-700 dark:bg-rose-950/40 dark:text-rose-200">
                        Nonaktif
                      </span>
                    <?php endif; ?>
                  </td>

                  <td class="px-4 py-3">
                    <div class="flex flex-wrap gap-2">
                      <a href="<?= base_url('admin/organisasi/'.$id.'/sections') ?>"
                         class="inline-flex items-center rounded-lg bg-indigo-50 dark:bg-indigo-900/40 px-3 py-1.5 text-xs font-semibold text-indigo-700 dark:text-indigo-300 hover:bg-indigo-100 dark:hover:bg-indigo-800 transition">
                        Kelola Section
                      </a>

                      <a href="<?= base_url('admin/organisasi/'.$id.'/edit') ?>"
                         class="inline-flex items-center rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 px-3 py-1.5 text-xs font-semibold text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800 transition">
                        Edit
                      </a>

                      <form method="POST" action="<?= base_url('admin/organisasi/'.$id.'/toggle') ?>">
                        <?= csrf_field() ?>
                        <button type="submit"
                          class="inline-flex items-center rounded-lg px-3 py-1.5 text-xs font-semibold text-white transition
                                 <?= $active ? 'bg-slate-700 hover:bg-slate-800' : 'bg-emerald-600 hover:bg-emerald-700' ?>">
                          <?= $active ? 'Nonaktifkan' : 'Aktifkan' ?>
                        </button>
                      </form>

                      <form method="POST" action="<?= base_url('admin/organisasi/'.$id.'/delete') ?>"
                            data-confirm="Hapus organisasi ini? Tindakan tidak bisa dibatalkan.">
                        <?= csrf_field() ?>
                        <button type="submit"
                          class="inline-flex items-center rounded-lg bg-rose-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-rose-700 transition">
                          Hapus
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

      <?php endif; ?>
    </div>

  </div>
</section>

<?= $this->endSection() ?>
