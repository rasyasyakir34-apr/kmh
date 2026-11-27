<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>
<h1 class="text-2xl font-semibold mb-4">Widget Manager</h1>
<form method="post" action="<?= base_url('admin') ?>/widgets/save" class="bg-white rounded-2xl shadow p-4 space-y-4">
  <?= csrf_field() ?>
  <div>
    <label class="block font-medium mb-1">Urutan (drag secara visual? sederhana pakai input)</label>
    <input name="order" class="w-full border rounded-xl p-2" value="<?= esc(implode(',', $settings['order'])) ?>">
    <p class="text-xs text-slate-500 mt-1">Contoh: search,recent,category,tag,archive</p>
  </div>
  <div class="grid md:grid-cols-5 gap-3">
    <?php foreach(['search','recent','category','tag','archive'] as $k): ?>
      <label class="inline-flex items-center gap-2 bg-slate-50 rounded-xl p-2">
        <input type="checkbox" name="active[<?= $k ?>]" value="1" <?= !empty($settings['active'][$k])?'checked':'' ?>>
        <span><?= ucfirst($k) ?></span>
      </label>
    <?php endforeach; ?>
  </div>
  <div class="flex justify-end">
    <button class="px-4 py-2 bg-slate-900 text-white rounded-xl">Simpan</button>
  </div>
</form>
<?= $this->endSection() ?>
