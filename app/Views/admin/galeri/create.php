<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>
<h1 class="text-2xl font-semibold mb-4">Upload Gambar</h1>
<form method="post" action="<?= base_url('admin') ?>/galeri" enctype="multipart/form-data" class="grid md:grid-cols-2 gap-4 bg-white p-4 rounded-2xl shadow">
  <?= csrf_field() ?>
  <div class="space-y-3">
    <div><label class="text-sm">Judul</label><input name="title" class="w-full border rounded-xl p-2" required></div>
    <div><label class="text-sm">Slug</label><input name="slug" class="w-full border rounded-xl p-2" placeholder="otomatis jika kosong"></div>
    <div><label class="text-sm">Gambar</label><input type="file" name="image" accept="image/*" class="w-full" required></div>
  </div>
  <div class="space-y-3">
    <div><label class="text-sm">Caption</label><textarea name="caption" rows="6" class="w-full border rounded-xl p-2"></textarea></div>
    <div class="flex items-center gap-2"><input type="checkbox" name="is_published" value="1" checked> <span>Publikasikan</span></div>
    <div class="flex justify-end"><button class="px-4 py-2 bg-slate-900 text-white rounded-xl">Simpan</button></div>
  </div>
</form>
<?= $this->endSection() ?>
