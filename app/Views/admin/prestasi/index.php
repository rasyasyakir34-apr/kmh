<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>

<div class="max-w-6xl mx-auto px-4 py-6">
  <div class="flex items-center justify-between mb-4">
    <h1 class="text-xl font-bold"><?= esc($title) ?></h1>
    <a href="<?= base_url('admin/prestasi/create') ?>"
       class="px-4 py-2 rounded-xl bg-polsri text-white font-semibold shadow-soft hover:bg-polsri/90">
      + Tambah Prestasi
    </a>
  </div>

  <?php if(session()->getFlashdata('success')): ?>
    <div class="mb-3 p-3 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200">
      <?= session()->getFlashdata('success') ?>
    </div>
  <?php endif; ?>

  <div class="bg-white rounded-2xl border overflow-x-auto">
    <table class="w-full text-sm">
      <thead class="bg-slate-50 text-slate-600">
        <tr>
          <th class="p-3 text-left">Judul</th>
          <th class="p-3">Kategori</th>
          <th class="p-3">Tanggal</th>
          <th class="p-3">Status</th>
          <th class="p-3 text-right">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($rows as $r): ?>
          <tr class="border-t">
            <td class="p-3 font-medium"><?= esc($r['title']) ?></td>
            <td class="p-3 text-center"><?= esc($r['category'] ?? '-') ?></td>
            <td class="p-3 text-center"><?= esc($r['event_date'] ?? '-') ?></td>
            <td class="p-3 text-center">
              <span class="px-2 py-1 rounded-full text-xs
                <?= $r['is_published'] ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' ?>">
                <?= $r['is_published'] ? 'Published' : 'Draft' ?>
              </span>
            </td>
            <td class="p-3 text-right space-x-1">
              <a href="<?= base_url('admin/prestasi/edit/'.$r['id']) ?>"
                 class="px-3 py-1.5 rounded-lg border hover:bg-slate-50">Edit</a>

              <form action="<?= base_url('admin/prestasi/toggle/'.$r['id']) ?>" method="post" class="inline">
                <?= csrf_field() ?>
                <button class="px-3 py-1.5 rounded-lg border hover:bg-slate-50">
                  <?= $r['is_published'] ? 'Unpublish' : 'Publish' ?>
                </button>
              </form>

              <form action="<?= base_url('admin/prestasi/delete/'.$r['id']) ?>" method="post" class="inline"
                    data-confirm="Apakah Anda yakin ingin menghapus data prestasi ini?">
                <?= csrf_field() ?>
                <button class="px-3 py-1.5 rounded-lg bg-rose-50 text-rose-700 hover:bg-rose-100">
                  Hapus
                </button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if(empty($rows)): ?>
          <tr><td colspan="5" class="p-4 text-center text-slate-500">Belum ada data.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?= $this->endSection() ?>
