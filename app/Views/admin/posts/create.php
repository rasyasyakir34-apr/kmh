<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>
<h1 class="text-2xl font-semibold mb-4">Tulis Post</h1>
<form method="post" action="<?= base_url('admin') ?>/posts" enctype="multipart/form-data" class="grid md:grid-cols-2 gap-4 bg-white p-4 rounded-2xl shadow">
  <?= csrf_field() ?>
  <div class="space-y-3">
    <div>
      <label class="text-sm">Judul</label>
      <input name="title" class="w-full border rounded-xl p-2" required>
    </div>
    <div>
      <label class="text-sm">Slug</label>
      <input name="slug" class="w-full border rounded-xl p-2" placeholder="otomatis isi sesuai judul">
    </div>
    <div>
      <label class="text-sm">Kategori</label>
      <select name="category_id" class="w-full border rounded-xl p-2">
        <option value="">— Pilih —</option>
        <?php foreach($categories as $c): ?>
          <option value="<?= $c['id'] ?>"><?= esc($c['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div>
      <label class="text-sm">Cover</label>
      <input type="file" name="cover_image" accept="image/*" class="w-full">
    </div>
    <div class="flex items-center gap-2">
      <input type="checkbox" name="is_published" value="1" checked>
      <span class="text-sm">Publikasikan</span>
    </div>
  </div>
  <div class="space-y-3">
    <div>
      <label class="text-sm">Excerpt</label>
      <textarea name="excerpt" class="w-full border rounded-xl p-2" rows="3"></textarea>
    </div>
    <div>
      <label class="text-sm">Konten (HTML)</label>
      <textarea name="content" class="w-full border rounded-xl p-2 font-mono" rows="12" placeholder="<p>..."></textarea>
    </div>
    <div class="flex justify-end">
      <button class="px-4 py-2 bg-slate-900 text-white rounded-xl">Simpan</button>
    </div>
  </div>
</form>
<?= $this->endSection() ?>
