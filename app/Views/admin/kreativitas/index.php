<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>

<div class="flex items-center justify-between mb-4">
  <h1 class="text-2xl font-semibold">Kreativitas</h1>
  <a href="<?= base_url('admin') ?>/kreativitas/create" class="px-3 py-2 bg-slate-900 text-white rounded-xl">+ Tambah</a>
</div>

<?php if(session()->getFlashdata('error')): ?>
  <div class="rounded-xl bg-red-50 text-red-700 p-3 mb-3"><?= esc(session('error')) ?></div>
<?php endif; ?>
<?php if(session()->getFlashdata('success')): ?>
  <div class="rounded-xl bg-green-50 text-green-700 p-3 mb-3"><?= esc(session('success')) ?></div>
<?php endif; ?>

<div class="bg-white rounded-2xl shadow overflow-x-auto">
  <table class="min-w-full text-sm">
    <thead class="bg-slate-100">
      <tr>
        <th class="text-left p-3">Judul</th>
        <th class="text-left p-3">Tanggal</th>
        <th class="text-left p-3">Status</th>
        <th class="text-left p-3">Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($items)): ?>
        <tr><td class="p-4 text-slate-500" colspan="4">Belum ada data kreativitas.</td></tr>
      <?php else: ?>
        <?php foreach (($items ?? []) as $p): ?>
          <tr class="border-t">
            <td class="p-3">
              <a class="hover:underline" href="<?= base_url('post') ?>/<?= esc($p['slug']) ?>"><?= esc($p['title']) ?></a>
            </td>
            <td class="p-3">
              <?= !empty($p['published_at']) ? date('d M Y H:i', strtotime($p['published_at'])) : '—' ?>
            </td>
            <td class="p-3">
              <?= !empty($p['is_published']) ? 'Published' : 'Draft' ?>
              <?php if(!empty($p['is_featured'])): ?>
                <span class="ml-2 inline-block text-xs px-2 py-0.5 rounded-full bg-amber-100 text-amber-800">Featured</span>
              <?php endif; ?>
            </td>
            <td class="p-3">
              <a class="text-blue-600 hover:underline" href="<?= base_url('admin') ?>/kreativitas/<?= (int)$p['id'] ?>/edit">Edit</a>
              <form method="post" action="<?= base_url('admin') ?>/kreativitas/<?= (int)$p['id'] ?>/delete" class="inline" data-confirm="Apakah Anda yakin ingin menghapus data program kreativitas ini?">
              <?= csrf_field() ?>
              <button type="submit" class="text-red-600 hover:underline ml-3">Hapus</button>
            </form>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?= $this->endSection() ?>
