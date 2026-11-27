<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>

<div class="flex items-center justify-between mb-5">
  <h1 class="text-2xl font-semibold">Download / Dokumen</h1>
  <a href="<?= base_url('admin') ?>/downloads/create"
     class="px-4 py-2 rounded-xl bg-polsri text-white shadow-soft hover:bg-polsri-700 transition text-sm">
    + Upload Dokumen
  </a>
</div>

<?php if(session('success')): ?>
  <div class="mb-4 p-3 rounded-xl bg-green-50 text-green-700 text-sm">
    <?= session('success') ?>
  </div>
<?php endif; ?>

<div class="bg-white rounded-2xl shadow-soft ring-1 ring-slate-100 overflow-hidden">
  <div class="overflow-x-auto">
    <table class="min-w-full text-sm">
      <thead class="bg-slate-100 text-slate-600">
        <tr>
          <th class="p-3 text-left">Judul</th>
          <th class="p-3 text-left">Status</th>
          <th class="p-3 text-left">Ukuran</th>
          <th class="p-3 text-left">Tanggal</th>
          <th class="p-3 text-right">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if($rows): foreach($rows as $r): ?>
        <tr class="border-t hover:bg-slate-50">
          <td class="p-3">
            <div class="font-medium"><?= esc($r['title']) ?></div>
            <div class="text-xs text-slate-500">/download/<?= esc($r['slug']) ?></div>
          </td>
          <td class="p-3">
            <?php if($r['is_published']): ?>
              <span class="px-2 py-1 text-xs bg-green-50 text-green-700 rounded-full">Published</span>
            <?php else: ?>
              <span class="px-2 py-1 text-xs bg-slate-100 text-slate-600 rounded-full">Hidden</span>
            <?php endif; ?>
          </td>
          <td class="p-3 text-slate-600"><?= number_format(($r['size']??0)/1024,1) ?> KB</td>
          <td class="p-3 text-slate-500"><?= date('d M Y', strtotime($r['created_at'])) ?></td>
          <td class="p-3 text-right space-x-2">
            <a class="text-blue-600 hover:underline" href="<?= base_url('admin') ?>/downloads/<?= $r['id'] ?>/edit">Edit</a>

            <form class="inline" method="post" action="<?= base_url('admin') ?>/downloads/<?= $r['id'] ?>/toggle">
              <?= csrf_field() ?>
              <button class="text-amber-700 hover:underline" type="submit">
                <?= $r['is_published'] ? 'Hide' : 'Publish' ?>
              </button>
            </form>

            <form class="inline" method="post" action="<?= base_url('admin') ?>/downloads/<?= $r['id'] ?>/delete"
                  data-confirm="Apakah Anda yakin ingin menghapus dokumen ini?">
              <?= csrf_field() ?>
              <button class="text-rose-700 hover:underline" type="submit">Hapus</button>
            </form>
          </td>
        </tr>
        <?php endforeach; else: ?>
          <tr><td colspan="5" class="p-5 text-center text-slate-500">Belum ada dokumen.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?= $this->endSection() ?>
