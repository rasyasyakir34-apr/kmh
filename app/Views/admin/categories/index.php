<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>

<div class="flex items-center justify-between mb-4">
  <h1 class="text-2xl font-semibold">Kategori</h1>
  <a href="<?= base_url('admin') ?>/categories/create" class="px-3 py-2 bg-slate-900 text-white rounded-xl hover:bg-slate-700 transition">+ Tambah</a>
</div>

<div class="bg-white rounded-2xl shadow overflow-x-auto">
  <table class="min-w-full text-sm">
    <thead class="bg-slate-100 text-slate-700 uppercase tracking-wide text-xs">
      <tr>
        <th class="text-left p-3 w-16">#</th>
        <th class="text-left p-3">Nama Kategori</th>
        <th class="text-left p-3">Slug</th>
        <th class="text-center p-3 w-32">Jumlah Artikel</th>
        <th class="text-left p-3 w-40">Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!empty($items)): $i=1; foreach($items as $c): ?>
        <tr class="border-t hover:bg-slate-50 transition">
          <td class="p-3 text-slate-500"><?= $i++ ?></td>
          <td class="p-3 font-medium"><?= esc($c['name']) ?></td>
          <td class="p-3 text-slate-500"><?= esc($c['slug']) ?></td>
          <td class="p-3 text-center">
            <span class="px-2 py-1 text-xs rounded-full bg-slate-100 text-slate-700">
              <?= isset($c['total_posts']) ? $c['total_posts'] : 0 ?>
            </span>
          </td>
          <td class="p-3">
            <a class="text-blue-600 hover:underline" href="<?= base_url('admin') ?>/categories/<?= $c['id'] ?>/edit">Edit</a>
            <form method="post" action="<?= base_url('admin') ?>/categories/<?= $c['id'] ?>/delete" class="inline" data-confirm="Hapus kategori &ldquo;<?= esc($c['name'], 'attr') ?>&rdquo;?">
              <?= csrf_field() ?>
              <button type="submit" class="text-red-600 hover:underline ml-3">Hapus</button>
            </form>
          </td>
        </tr>
      <?php endforeach; else: ?>
        <tr>
          <td colspan="5" class="p-4 text-center text-slate-500">Belum ada kategori.</td>
        </tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?= $this->endSection() ?>
