<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>
<h1 class="text-2xl font-semibold mb-4">Tambah Event</h1>
<form method="post" action="<?= base_url('admin') ?>/events" class="grid md:grid-cols-2 gap-4 bg-white p-4 rounded-2xl shadow">
  <?= csrf_field() ?>
  <div class="space-y-3">
    <div><label class="text-sm">Judul</label><input name="title" class="w-full border rounded-xl p-2" required></div>
    <div><label class="text-sm">Slug</label><input name="slug" class="w-full border rounded-xl p-2" placeholder="otomatis jika kosong"></div>
    <div><label class="text-sm">Lokasi</label><input name="location" class="w-full border rounded-xl p-2"></div>
  </div>
  <div class="space-y-3">
    <div><label class="text-sm">Mulai</label><input type="datetime-local" name="starts_at" class="w-full border rounded-xl p-2" required></div>
    <div><label class="text-sm">Selesai</label><input type="datetime-local" name="ends_at" class="w-full border rounded-xl p-2"></div>
    <div><label class="text-sm">Ringkasan</label><textarea name="summary" rows="4" class="w-full border rounded-xl p-2"></textarea></div>
    <div class="flex justify-end"><button class="px-4 py-2 bg-slate-900 text-white rounded-xl">Simpan</button></div>
  </div>
</form>
<?= $this->endSection() ?>
