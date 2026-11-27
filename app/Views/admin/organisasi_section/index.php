<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>

<div class="mb-6">
  <div class="flex items-center justify-between gap-3">
    <div class="flex items-center gap-3">
      <div class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center text-blue-600">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
      </div>
      <div>
        <h1 class="text-2xl font-bold text-slate-800">Kelola Section: <?= esc($org['name']) ?></h1>
        <p class="text-sm text-slate-500">Atur blok informasi (seperti Visi, Misi, Struktur) untuk organisasi ini.</p>
      </div>
    </div>
    <div class="flex gap-2">
      <a class="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 text-sm font-medium hover:bg-slate-50 transition-colors"
         href="<?= base_url('admin/organisasi') ?>">
        ← Kembali
      </a>
      <a class="px-4 py-2 rounded-xl bg-blue-600 text-white text-sm font-medium hover:bg-blue-700 shadow-soft hover:shadow-blue-600/20 transition-all flex items-center gap-2"
         href="<?= base_url('admin/organisasi/'.$org['id'].'/sections/create') ?>">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        Tambah Section
      </a>
    </div>
  </div>
</div>

<?php if (session()->getFlashdata('success')): ?>
  <div class="mb-6 p-4 rounded-xl bg-green-50 border border-green-100 flex items-center gap-3">
    <svg class="w-5 h-5 text-green-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
    <div class="text-green-800 text-sm font-medium">
      <?= esc(session()->getFlashdata('success')) ?>
    </div>
  </div>
<?php endif; ?>

<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
  <div class="overflow-x-auto">
    <table class="min-w-full text-sm">
      <thead class="bg-slate-50 border-b border-slate-200">
        <tr class="text-slate-600 text-left font-semibold">
          <th class="p-4 whitespace-nowrap">Urut</th>
          <th class="p-4">Judul Section</th>
          <th class="p-4">Kode / Slug</th>
          <th class="p-4">Status</th>
          <th class="p-4 text-right">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-100">
        <?php if (empty($rows)): ?>
          <tr><td colspan="5" class="p-8 text-center text-slate-500">Belum ada section. Silakan klik "Tambah Section" untuk mulai mengisi konten.</td></tr>
        <?php else: ?>
          <?php foreach ($rows as $r): ?>
            <tr class="hover:bg-slate-50/50 transition-colors">
              <td class="p-4">
                <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-slate-100 text-slate-600 font-semibold text-xs">
                  <?= (int)$r['sort_order'] ?>
                </span>
              </td>
              <td class="p-4 font-semibold text-slate-800"><?= esc($r['title']) ?></td>
              <td class="p-4 text-slate-500 font-mono text-xs"><?= esc($r['slug']) ?></td>
              <td class="p-4">
                <span class="px-2.5 py-1 rounded-full text-xs font-semibold <?= ((int)$r['is_active']===1) ? 'bg-green-100 text-green-700 border border-green-200' : 'bg-slate-100 text-slate-600 border border-slate-200' ?>">
                  <?= ((int)$r['is_active']===1) ? 'Aktif' : 'Nonaktif' ?>
                </span>
              </td>
              <td class="p-4">
                <div class="flex items-center justify-end gap-2">
                  <a class="px-3 py-1.5 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 hover:text-blue-600 font-medium transition-colors text-xs flex items-center gap-1.5"
                     href="<?= base_url('admin/organisasi/'.$org['id'].'/sections/'.$r['id'].'/edit') ?>">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                    Edit
                  </a>

                  <form method="POST" action="<?= base_url('admin/organisasi/'.$org['id'].'/sections/'.$r['id'].'/toggle') ?>">
                    <?= csrf_field() ?>
                    <button class="px-3 py-1.5 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 hover:text-amber-600 font-medium transition-colors text-xs flex items-center gap-1.5" type="submit">
                      <?= ((int)$r['is_active']===1) ? 'Sembunyikan' : 'Tampilkan' ?>
                    </button>
                  </form>

                  <form method="POST" action="<?= base_url('admin/organisasi/'.$org['id'].'/sections/'.$r['id'].'/delete') ?>"
                        data-confirm="Hapus section ini secara permanen?">
                    <?= csrf_field() ?>
                    <button class="px-3 py-1.5 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 hover:text-rose-700 border border-rose-100 font-medium transition-colors text-xs flex items-center gap-1.5" type="submit">
                      <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                      Hapus
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?= $this->endSection() ?>
