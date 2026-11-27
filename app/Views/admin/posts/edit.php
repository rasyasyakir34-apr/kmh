<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>
<h1 class="text-2xl font-semibold mb-4">Edit Post</h1>

<form method="post" action="<?= base_url('admin') ?>/posts/<?= esc($post['id']) ?>/update" enctype="multipart/form-data"
      class="grid md:grid-cols-2 gap-4 bg-white p-4 rounded-2xl shadow">
  <?= csrf_field() ?>

  <div class="space-y-3">
    <div>
      <label class="text-sm">Judul</label>
      <input name="title" class="w-full border rounded-xl p-2" required
             value="<?= esc($post['title']) ?>">
    </div>

    <div>
      <label class="text-sm">Slug</label>
      <input name="slug" class="w-full border rounded-xl p-2"
             value="<?= esc($post['slug']) ?>">
    </div>

    <div>
      <label class="text-sm">Kategori</label>
      <select name="category_id" class="w-full border rounded-xl p-2">
        <option value="">— Pilih —</option>
        <?php foreach($categories as $c): ?>
          <option value="<?= $c['id'] ?>"
            <?= (string)($post['category_id'] ?? '') === (string)$c['id'] ? 'selected' : '' ?>>
            <?= esc($c['name']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div>
      <label class="text-sm">Cover (opsional)</label>
      <input type="file" name="cover_image" accept="image/*" class="w-full">
      <?php if(!empty($post['cover_image'])): ?>
        <img src="/<?= esc($post['cover_image']) ?>" alt="cover" class="mt-2 rounded-xl w-full max-w-sm">
      <?php endif; ?>
    </div>

    <label class="inline-flex items-center gap-2">
      <input type="checkbox" name="is_published" value="1" <?= !empty($post['is_published']) ? 'checked' : '' ?>>
      <span class="text-sm">Publikasikan</span>
    </label>
  </div>

  <div class="space-y-3">
    <div>
      <label class="text-sm">Excerpt</label>
      <textarea name="excerpt" class="w-full border rounded-xl p-2" rows="3"><?= esc($post['excerpt'] ?? '') ?></textarea>
    </div>

    <div>
      <label class="text-sm">Konten (HTML)</label>
      <textarea name="content" class="w-full border rounded-xl p-2 font-mono" rows="12"><?= esc($post['content']) ?></textarea>
    </div>

    <div class="flex justify-end">
      <a href="<?= base_url('admin') ?>/posts" class="px-4 py-2 rounded-xl border mr-2">Batal</a>
      <button class="px-4 py-2 bg-slate-900 text-white rounded-xl">Simpan Perubahan</button>
    </div>
  </div>
</form>
<?= $this->endSection() ?>
