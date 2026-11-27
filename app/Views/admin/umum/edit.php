<!-- app/Views/admin/umum/edit.php -->
<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>
<h1 class="text-2xl font-semibold mb-4">Edit Artikel Umum</h1>

<?php if(session()->getFlashdata('errors')): ?>
  <div class="rounded-xl bg-red-50 text-red-700 p-3 mb-3">
    <ul class="list-disc pl-4">
      <?php foreach(session('errors') as $err): ?>
        <li><?= esc($err) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>
<?php if(session()->getFlashdata('success')): ?>
  <div class="rounded-xl bg-green-50 text-green-700 p-3 mb-3"><?= esc(session('success')) ?></div>
<?php endif; ?>

<form method="post" action="<?= base_url('admin') ?>/umum/<?= $item['id'] ?>/update" enctype="multipart/form-data" class="grid md:grid-cols-2 gap-4 bg-white p-4 rounded-2xl shadow">
  <?= csrf_field() ?>
  <div class="space-y-3">
    <div><label class="text-sm">Judul</label><input name="title" class="w-full border rounded-xl p-2" value="<?= esc($item['title']) ?>" required></div>
    <div><label class="text-sm">Slug</label><input name="slug" class="w-full border rounded-xl p-2" value="<?= esc($item['slug']) ?>"></div>
    <div><label class="text-sm">Cover</label><input type="file" name="cover_image" accept="image/*" class="w-full">
      <?php if(!empty($item['cover_image'])): ?>
        <p class="text-xs text-slate-400 mt-1">Current: <?= esc($item['cover_image']) ?></p>
      <?php endif; ?>
    </div>
    <div class="grid grid-cols-2 gap-3">
      <label class="inline-flex items-center gap-2"><input type="checkbox" name="is_published" value="1" <?= $item['is_published']?'checked':'' ?>> <span>Publikasikan</span></label>
      <label class="inline-flex items-center gap-2"><input type="checkbox" name="is_featured" value="1" <?= $item['is_featured']?'checked':'' ?>> <span>Pin/Featured</span></label>
    </div>
    <div><label class="text-sm">Headline order</label><input type="number" name="headline_order" class="w-full border rounded-xl p-2" value="<?= (int)$item['headline_order'] ?>" min="0"></div>
    <div><label class="text-sm">Publish at (jadwal)</label>
      <input type="datetime-local" name="published_at" class="w-full border rounded-xl p-2"
             value="<?= $item['published_at'] ? date('Y-m-d\TH:i', strtotime($item['published_at'])) : '' ?>">
    </div>
  </div>
  <div class="space-y-3">
    <div><label class="text-sm">Excerpt</label><textarea name="excerpt" rows="3" class="w-full border rounded-xl p-2"><?= esc($item['excerpt']) ?></textarea></div>
    <div><label class="text-sm">Konten (HTML)</label><textarea name="content" rows="12" class="w-full border rounded-xl p-2 font-mono"><?= esc($item['content']) ?></textarea></div>
    <div class="flex justify-end"><button class="px-4 py-2 bg-slate-900 text-white rounded-xl">Update</button></div>
  </div>
</form>
<?= $this->endSection() ?>
