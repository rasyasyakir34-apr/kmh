<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>
<div class="flex items-center justify-between mb-4">
  <h1 class="text-2xl font-semibold">Posts</h1>
  <a href="<?= base_url('admin') ?>/posts/create" class="px-3 py-2 bg-slate-900 text-white rounded-xl">+ Baru</a>
</div>

<div class="bg-white rounded-2xl shadow overflow-x-auto">
  <table class="min-w-full text-sm">
    <thead class="bg-slate-100">
      <tr>
        <th class="text-left p-3">Judul</th>
        <th class="text-left p-3">Kategori</th>
        <th class="text-left p-3">Publikasi</th>
        <th class="text-left p-3">Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach($posts as $p): ?>
        <tr class="border-t">
          <td class="p-3"><?= esc($p['title']) ?></td>
          <td class="p-3"><?= esc($p['category_name'] ?? '-') ?></td>
          <td class="p-3"><?= $p['is_published'] ? 'Ya' : 'Tidak' ?></td>
          <td class="p-3">
            <a class="text-blue-600 hover:underline" href="<?= base_url('admin') ?>/posts/<?= $p['id'] ?>/edit">Edit</a>
            <form method="post" action="<?= base_url('admin') ?>/posts/<?= $p['id'] ?>/delete" class="inline" data-confirm="Apakah Anda yakin ingin menghapus artikel ini?">
              <?= csrf_field() ?>
              <button type="submit" class="text-red-600 hover:underline ml-3">Hapus</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?= $this->endSection() ?>
