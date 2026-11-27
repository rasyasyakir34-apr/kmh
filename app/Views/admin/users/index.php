<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>

<div class="flex items-center justify-between mb-5">
  <div>
    <h1 class="text-2xl font-semibold">Manajemen User</h1>
    <p class="text-sm text-slate-500 mt-1">Kelola akun dan hak akses admin, wadir, serta mahasiswa.</p>
  </div>
  <a href="<?= base_url('admin') ?>/users/create"
     class="px-4 py-2 rounded-xl bg-polsri text-white shadow-soft hover:bg-polsri-700 transition text-sm">
    + Tambah User
  </a>
</div>

<?php if (session('success')): ?>
  <div class="mb-4 p-3 rounded-xl bg-emerald-50 text-emerald-700 text-sm border border-emerald-100">
    <?= esc(session('success')) ?>
  </div>
<?php endif; ?>
<?php if (session('error')): ?>
  <div class="mb-4 p-3 rounded-xl bg-rose-50 text-rose-700 text-sm border border-rose-100">
    <?= esc(session('error')) ?>
  </div>
<?php endif; ?>

<div class="bg-white rounded-2xl shadow overflow-x-auto">
  <table class="min-w-full text-sm">
    <thead class="bg-slate-100">
      <tr>
        <th class="text-left p-3">#</th>
        <th class="text-left p-3">Nama</th>
        <th class="text-left p-3">Email</th>
        <th class="text-left p-3">Role</th>
        <th class="text-left p-3">Organisasi (Ormawa)</th>
        <th class="text-left p-3">Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($rows)): ?>
        <tr><td colspan="6" class="p-4 text-slate-500">Belum ada user.</td></tr>
      <?php else: ?>
        <?php
          $badge = [
            'admin'     => 'bg-indigo-50 text-indigo-700',
            'wadir'     => 'bg-sky-50 text-sky-700',
            'mahasiswa' => 'bg-amber-50 text-amber-800 border border-amber-200',
          ];
        ?>
        <?php foreach ($rows as $u): ?>
          <?php $role = $u['role'] ?? 'admin'; ?>
          <tr class="border-t hover:bg-slate-50/70 transition">
            <td class="p-3 text-slate-500"><?= (int) $u['id'] ?></td>
            <td class="p-3 font-medium text-slate-800"><?= esc($u['name']) ?></td>
            <td class="p-3 text-slate-600"><?= esc($u['email']) ?></td>
            <td class="p-3">
              <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold <?= esc($badge[$role] ?? $badge['mahasiswa']) ?>">
                <?= esc($role === 'mahasiswa' ? 'ormawa' : $role) ?>
              </span>
            </td>
            <td class="p-3">
              <?php if (!empty($u['organization_name'])): ?>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-slate-100 text-slate-800 text-xs font-medium">
                  <span class="font-bold text-amber-600"><?= esc($u['organization_type'] ?? 'ORMAWA') ?></span>
                  <span><?= esc($u['organization_name']) ?></span>
                </span>
              <?php else: ?>
                <span class="text-slate-400 text-xs">-</span>
              <?php endif; ?>
            </td>
            <td class="p-3">
              <a class="text-blue-600 hover:underline" href="<?= base_url('admin') ?>/users/<?= (int) $u['id'] ?>/edit">Edit</a>
              <form method="post" action="<?= base_url('admin') ?>/users/<?= (int) $u['id'] ?>/delete" class="inline"
                    data-confirm="Apakah Anda yakin ingin menghapus user ini?">
                <?= csrf_field() ?>
                <button type="submit" class="text-red-600 hover:underline ml-3">Hapus</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?= $this->endSection() ?>
