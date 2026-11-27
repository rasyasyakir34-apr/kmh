<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>

<h1 class="text-2xl font-semibold mb-4">Tambah Kategori</h1>

<form method="post" action="<?= base_url('admin') ?>/categories" class="bg-white p-4 rounded-2xl shadow max-w-xl">
  <?= csrf_field() ?>
  <div class="space-y-3">
    <div>
      <label class="text-sm">Nama</label>
      <input name="name" class="w-full border rounded-xl p-2" required>
    </div>
    <div>
      <label class="text-sm">Slug</label>
      <input name="slug" class="w-full border rounded-xl p-2" placeholder="contoh: teknologi" required>
    </div>
    <div class="flex justify-end">
      <a href="<?= base_url('admin') ?>/categories" class="px-4 py-2 rounded-xl border mr-2">Batal</a>
      <button class="px-4 py-2 bg-slate-900 text-white rounded-xl">Simpan</button>
    </div>
  </div>
</form>

<?= $this->endSection() ?>
