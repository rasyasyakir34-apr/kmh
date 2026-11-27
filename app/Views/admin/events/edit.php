<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>
<h1 class="text-2xl font-semibold mb-4">Edit Event</h1>
<form method="post" action="<?= base_url('admin') ?>/events/<?= (int)$item['id'] ?>/update" class="grid md:grid-cols-2 gap-4 bg-white p-4 rounded-2xl shadow">
  <?= csrf_field() ?>
  <div class="space-y-3">
    <div><label class="text-sm">Judul</label><input name="title" class="w-full border rounded-xl p-2" value="<?= esc($item['title']) ?>" required></div>
    <div><label class="text-sm">Slug</label><input name="slug" class="w-full border rounded-xl p-2" value="<?= esc($item['slug']) ?>"></div>
    <div><label class="text-sm">Lokasi</label><input name="location" class="w-full border rounded-xl p-2" value="<?= esc($item['location']) ?>"></div>
  </div>
  <div class="space-y-3">
    <div><label class="text-sm">Mulai</label>
      <input type="datetime-local" name="starts_at" class="w-full border rounded-xl p-2"
             value="<?= date('Y-m-d\TH:i', strtotime($item['starts_at'])) ?>" required>
    </div>
    <div><label class="text-sm">Selesai</label>
      <input type="datetime-local" name="ends_at" class="w-full border rounded-xl p-2"
             value="<?= !empty($item['ends_at']) ? date('Y-m-d\TH:i', strtotime($item['ends_at'])) : '' ?>">
    </div>
    <div><label class="text-sm">Ringkasan</label><textarea name="summary" rows="4" class="w-full border rounded-xl p-2"><?= esc($item['summary']) ?></textarea></div>
    <div class="flex justify-end"><button class="px-4 py-2 bg-slate-900 text-white rounded-xl">Update</button></div>
  </div>
</form>
<?= $this->endSection() ?>
