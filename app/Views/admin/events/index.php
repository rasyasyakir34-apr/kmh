<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>
<div class="flex items-center justify-between mb-4">
  <h1 class="text-2xl font-semibold">Events</h1>
  <a href="<?= base_url('admin') ?>/events/create" class="px-3 py-2 bg-slate-900 text-white rounded-xl">+ Tambah</a>
</div>
<?php if(session()->getFlashdata('error')): ?><div class="rounded-xl bg-red-50 text-red-700 p-3 mb-3"><?= esc(session('error')) ?></div><?php endif; ?>
<?php if(session()->getFlashdata('success')): ?><div class="rounded-xl bg-green-50 text-green-700 p-3 mb-3"><?= esc(session('success')) ?></div><?php endif; ?>

<div class="bg-white rounded-2xl shadow overflow-x-auto">
  <table class="min-w-full text-sm">
    <thead class="bg-slate-100">
      <tr>
        <th class="text-left p-3">Judul</th>
        <th class="text-left p-3">Waktu</th>
        <th class="text-left p-3">Lokasi</th>
        <th class="text-left p-3">Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($items)): ?>
        <tr><td class="p-4 text-slate-500" colspan="4">Belum ada event.</td></tr>
      <?php else: foreach ($items as $e): ?>
        <tr class="border-t">
          <td class="p-3"><?= esc($e['title']) ?></td>
          <td class="p-3">
            <?= date('d M Y H:i', strtotime($e['starts_at'])) ?>
            <?= !empty($e['ends_at']) ? ' — ' . date('d M Y H:i', strtotime($e['ends_at'])) : '' ?>
          </td>
          <td class="p-3"><?= esc($e['location'] ?? '-') ?></td>
          <td class="p-3">
            <a class="text-blue-600 hover:underline" href="<?= base_url('admin') ?>/events/<?= (int)$e['id'] ?>/edit">Edit</a>
            <form method="post" action="<?= base_url('admin') ?>/events/<?= (int)$e['id'] ?>/delete" class="inline" data-confirm="Apakah Anda yakin ingin menghapus event ini?">
              <?= csrf_field() ?>
              <button type="submit" class="text-red-600 hover:underline ml-3">Hapus</button>
            </form>
          </td>
        </tr>
      <?php endforeach; endif; ?>
    </tbody>
  </table>
</div>
<?= $this->endSection() ?>
