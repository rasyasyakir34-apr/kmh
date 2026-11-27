<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>
<div class="flex items-center justify-between mb-4">
  <h1 class="text-2xl font-semibold">Galeri</h1>
  <a href="<?= base_url('admin') ?>/galeri/create" class="px-3 py-2 bg-slate-900 text-white rounded-xl">+ Upload</a>
</div>

<?php if(session()->getFlashdata('error')): ?><div class="rounded-xl bg-red-50 text-red-700 p-3 mb-3"><?= esc(session('error')) ?></div><?php endif; ?>
<?php if(session()->getFlashdata('success')): ?><div class="rounded-xl bg-green-50 text-green-700 p-3 mb-3"><?= esc(session('success')) ?></div><?php endif; ?>

<div class="grid md:grid-cols-3 gap-4">
  <?php if(empty($items)): ?>
    <div class="text-slate-500">Belum ada gambar.</div>
  <?php else: foreach($items as $g): ?>
    <div class="bg-white rounded-2xl shadow overflow-hidden">
      <img src="/<?= esc($g['image_path']) ?>" alt="<?= esc($g['title']) ?>" loading="lazy" style="width:100%;display:block">
      <div class="p-3">
        <div class="font-medium"><?= esc($g['title']) ?></div>
        <div class="text-xs text-slate-500 mt-1"><?= esc($g['caption'] ?? '') ?></div>
        <div class="text-xs mt-2"><?= $g['is_published'] ? 'Published' : 'Draft' ?></div>
        <div class="mt-3">
          <a class="text-blue-600 hover:underline" href="<?= base_url('admin') ?>/galeri/<?= (int)$g['id'] ?>/edit">Edit</a>
          <form method="post" action="<?= base_url('admin') ?>/galeri/<?= (int)$g['id'] ?>/delete" class="inline" data-confirm="Apakah Anda yakin ingin menghapus item galeri ini?">
              <?= csrf_field() ?>
              <button type="submit" class="text-red-600 hover:underline ml-3">Hapus</button>
            </form>
        </div>
      </div>
    </div>
  <?php endforeach; endif; ?>
</div>
<?= $this->endSection() ?>
