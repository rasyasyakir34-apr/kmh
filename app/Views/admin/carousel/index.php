<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>

<div class="max-w-6xl mx-auto px-4 py-6">
  <div class="flex items-center justify-between mb-4">
    <h1 class="text-xl font-bold">Kelola Carousel</h1>
    <a href="<?= base_url('admin/carousel/create') ?>"
       class="px-4 py-2 rounded-lg bg-polsri text-white font-semibold shadow-soft hover:bg-polsri/90">
      + Tambah Gambar
    </a>
  </div>

  <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl overflow-hidden">
    <table class="w-full text-sm">
      <thead class="bg-slate-50 dark:bg-slate-800">
        <tr>
          <th class="p-3 text-left">Preview</th>
          <th class="p-3 text-left">Judul</th>
          <th class="p-3 text-left">Link</th>
          <th class="p-3 text-left">Urutan</th>
          <th class="p-3 text-left">Status</th>
          <th class="p-3 text-right">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if(!$rows): ?>
          <tr><td colspan="6" class="p-4 text-center text-slate-500">Belum ada data.</td></tr>
        <?php endif; ?>

        <?php foreach($rows as $r): ?>
          <tr class="border-t border-slate-100 dark:border-slate-800">
            <td class="p-3">
              <img src="<?= base_url($r['image']) ?>" class="h-16 w-28 object-cover rounded-lg border">
            </td>
            <td class="p-3"><?= esc($r['title'] ?: '—') ?></td>
            <td class="p-3">
              <?php if($r['link']): ?>
                <a href="<?= esc($r['link']) ?>" target="_blank" class="text-polsri underline">Buka</a>
              <?php else: ?> — <?php endif; ?>
            </td>
            <td class="p-3"><?= (int)$r['sort_order'] ?></td>
            <td class="p-3">
              <span class="px-2 py-1 rounded-full text-xs
                <?= $r['is_active'] ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' ?>">
                <?= $r['is_active'] ? 'Aktif' : 'Nonaktif' ?>
              </span>
            </td>
            <td class="p-3 text-right space-x-1">
              <a href="<?= base_url('admin/carousel/edit/'.$r['id']) ?>"
                 class="px-3 py-1.5 rounded-lg border hover:bg-slate-50 dark:hover:bg-slate-800">Edit</a>

              <form action="<?= base_url('admin/carousel/toggle/'.$r['id']) ?>" method="post" class="inline">
                <?= csrf_field() ?>
                <button class="px-3 py-1.5 rounded-lg border hover:bg-slate-50 dark:hover:bg-slate-800">
                  <?= $r['is_active'] ? 'Nonaktifkan' : 'Aktifkan' ?>
                </button>
              </form>

              <form action="<?= base_url('admin/carousel/delete/'.$r['id']) ?>" method="post"
                    class="inline" data-confirm="Apakah Anda yakin ingin menghapus gambar carousel ini?">
                <?= csrf_field() ?>
                <button class="px-3 py-1.5 rounded-lg border text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-900/20">
                  Hapus
                </button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?= $this->endSection() ?>
