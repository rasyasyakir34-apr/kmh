<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>
<h1 class="text-2xl font-semibold mb-1">Menu Builder</h1>
<p class="text-sm text-slate-500 mb-4">Kelola item menu Header dan Footer yang tampil di situs publik.</p>

<?php if (session('success')): ?>
  <div class="mb-4 p-3 rounded-xl bg-emerald-50 text-emerald-700 text-sm border border-emerald-100">
    <?= esc(session('success')) ?>
  </div>
<?php endif; ?>

<?php
/**
 * Render satu cabang menu (rekursif) berikut form edit inline-nya.
 */
$renderTree = function (array $items, int $depth = 0) use (&$renderTree) {
    foreach ($items as $it):
        $hasChildren = ! empty($it['children']);
        ?>
        <div class="border-t border-slate-100 first:border-t-0" style="margin-left: <?= $depth * 20 ?>px">
          <div class="flex items-center justify-between gap-3 py-2">
            <div class="min-w-0">
              <div class="font-medium text-slate-800 truncate"><?= esc($it['title']) ?></div>
              <div class="text-xs text-slate-500 truncate"><?= esc($it['url'] ?: '—') ?></div>
            </div>
            <form method="post" action="<?= base_url('admin') ?>/menus/<?= (int) $it['id'] ?>/delete" class="inline shrink-0" data-confirm="Apakah Anda yakin ingin menghapus menu ini?">
              <?= csrf_field() ?>
              <button type="submit" class="text-red-600 hover:underline text-sm">Hapus</button>
            </form>
          </div>

          <details class="mb-2">
            <summary class="cursor-pointer text-sm text-blue-600 hover:underline select-none">Edit</summary>
            <form method="post" action="<?= base_url('admin') ?>/menus/<?= (int) $it['id'] ?>" class="mt-2 grid md:grid-cols-2 gap-3 bg-slate-50 rounded-xl p-3">
              <?= csrf_field() ?>
              <div><label class="text-xs text-slate-600">Judul</label><input name="title" value="<?= esc($it['title']) ?>" class="w-full border rounded-xl p-2" required></div>
              <div><label class="text-xs text-slate-600">URL</label><input name="url" value="<?= esc($it['url']) ?>" class="w-full border rounded-xl p-2"></div>
              <div><label class="text-xs text-slate-600">Slug</label><input name="slug" value="<?= esc($it['slug'] ?? '') ?>" class="w-full border rounded-xl p-2"></div>
              <div><label class="text-xs text-slate-600">Parent ID</label><input name="parent_id" type="number" value="<?= (int) ($it['parent_id'] ?? 0) ?>" class="w-full border rounded-xl p-2"></div>
              <div><label class="text-xs text-slate-600">Urutan</label><input name="order_no" type="number" value="<?= (int) ($it['order_no'] ?? 0) ?>" class="w-full border rounded-xl p-2"></div>
              <div>
                <label class="text-xs text-slate-600">Lokasi</label>
                <select name="location" class="w-full border rounded-xl p-2">
                  <option value="header" <?= ($it['location'] ?? '') === 'header' ? 'selected' : '' ?>>Header</option>
                  <option value="footer" <?= ($it['location'] ?? '') === 'footer' ? 'selected' : '' ?>>Footer</option>
                </select>
              </div>
              <div class="md:col-span-2 flex justify-end">
                <button class="px-4 py-2 bg-slate-900 text-white rounded-xl text-sm">Simpan Perubahan</button>
              </div>
            </form>
          </details>
        </div>
        <?php
        if ($hasChildren) {
            $renderTree($it['children'], $depth + 1);
        }
    endforeach;
};
?>

<div class="grid md:grid-cols-2 gap-6">
  <section class="bg-white rounded-2xl shadow p-4">
    <h2 class="font-semibold mb-3">Header</h2>
    <?php if (empty($header)): ?>
      <p class="text-sm text-slate-500">Belum ada item menu header.</p>
    <?php else: ?>
      <?php $renderTree($header); ?>
    <?php endif; ?>
  </section>

  <section class="bg-white rounded-2xl shadow p-4">
    <h2 class="font-semibold mb-3">Footer</h2>
    <?php if (empty($footer)): ?>
      <p class="text-sm text-slate-500">Belum ada item menu footer.</p>
    <?php else: ?>
      <?php $renderTree($footer); ?>
    <?php endif; ?>
  </section>
</div>

<section class="bg-white rounded-2xl shadow p-4 mt-6">
  <h2 class="font-semibold mb-3">Tambah Item Baru</h2>
  <form method="post" action="<?= base_url('admin') ?>/menus">
    <?= csrf_field() ?>
    <div class="grid md:grid-cols-2 gap-3">
      <div><label class="text-sm">Judul</label><input name="title" class="w-full border rounded-xl p-2" required></div>
      <div><label class="text-sm">URL</label><input name="url" class="w-full border rounded-xl p-2" placeholder="/halaman"></div>
      <div><label class="text-sm">Slug (opsional)</label><input name="slug" class="w-full border rounded-xl p-2"></div>
      <div><label class="text-sm">Parent ID</label><input name="parent_id" type="number" value="0" class="w-full border rounded-xl p-2"></div>
      <div><label class="text-sm">Urutan</label><input name="order_no" type="number" class="w-full border rounded-xl p-2" value="0"></div>
      <div>
        <label class="text-sm">Lokasi</label>
        <select name="location" class="w-full border rounded-xl p-2">
          <option value="header">Header</option>
          <option value="footer">Footer</option>
        </select>
      </div>
    </div>
    <div class="flex justify-end mt-3">
      <button class="px-4 py-2 bg-slate-900 text-white rounded-xl">Simpan</button>
    </div>
  </form>
</section>
<?= $this->endSection() ?>
