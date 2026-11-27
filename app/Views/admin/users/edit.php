<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>

<div class="mb-6">
  <h1 class="text-2xl font-bold text-slate-800">Edit User</h1>
  <p class="text-sm text-slate-500">Perbarui data akun dan hak aksesnya.</p>
</div>

<?php if (session('errors')): ?>
  <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-100 text-rose-700 text-sm">
    <p class="font-bold mb-1">Terdapat beberapa kesalahan:</p>
    <ul class="list-disc pl-4 space-y-1">
      <?php foreach (session('errors') as $e): ?>
        <li><?= esc($e) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<form method="post" action="<?= base_url('admin') ?>/users/<?= (int) $row['id'] ?>/update" class="max-w-2xl">
  <?= csrf_field() ?>

  <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 md:p-8 space-y-6">
    <div>
      <label class="block text-sm font-semibold text-slate-700 mb-2">Nama <span class="text-rose-500">*</span></label>
      <input name="name" value="<?= esc(old('name', $row['name'])) ?>" required
             class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none"
             placeholder="Nama pengguna">
    </div>

    <div>
      <label class="block text-sm font-semibold text-slate-700 mb-2">Email <span class="text-rose-500">*</span></label>
      <input type="email" name="email" value="<?= esc(old('email', $row['email'])) ?>" required
             class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none"
             placeholder="nama@mail.id">
    </div>

    <div class="grid md:grid-cols-2 gap-6">
      <div>
        <label class="block text-sm font-semibold text-slate-700 mb-2">Password Baru <span class="text-slate-400 font-normal">(opsional)</span></label>
        <input type="password" name="password" minlength="6"
               class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none"
               placeholder="Kosongkan jika tidak diubah">
        <p class="mt-1 text-xs text-slate-500">Minimal 6 karakter.</p>
      </div>

      <div>
        <label class="block text-sm font-semibold text-slate-700 mb-2">Role <span class="text-rose-500">*</span></label>
        <select name="role" id="roleSelect"
                class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none appearance-none bg-white">
          <?php foreach (($roles ?? ['admin','wadir','mahasiswa']) as $r): ?>
            <option value="<?= esc($r) ?>" <?= old('role', $row['role']) === $r ? 'selected' : '' ?>>
              <?= esc($r === 'mahasiswa' ? 'mahasiswa (Ormawa)' : $r) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <!-- Pilihan Organisasi khusus akun Ormawa (mahasiswa) -->
    <div id="orgSelectWrapper">
      <label class="block text-sm font-semibold text-slate-700 mb-2">Tautkan ke Organisasi Mahasiswa (Ormawa)</label>
      <select name="organization_id" id="organizationSelect"
              class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none appearance-none bg-white">
        <option value="">-- Tidak Ditautkan / Bukan Ormawa --</option>
        <?php foreach (($organizations ?? []) as $org): ?>
          <option value="<?= (int) $org['id'] ?>" <?= (string)old('organization_id', $row['organization_id'] ?? '') === (string)$org['id'] ? 'selected' : '' ?>>
            [<?= esc($org['type']) ?>] <?= esc($org['name']) ?>
          </option>
        <?php endforeach; ?>
      </select>
      <p class="mt-1 text-xs text-slate-500">Pilih UKM, HMJ, atau BEM yang dinaungi oleh akun ini.</p>
    </div>
  </div>

  <div class="mt-5 flex items-center gap-3">
    <a href="<?= base_url('admin') ?>/users" class="px-6 py-2.5 rounded-xl border border-slate-200 text-slate-600 font-medium hover:bg-slate-50 transition-colors">Batal</a>
    <button type="submit" class="px-6 py-2.5 rounded-xl bg-blue-600 text-white font-medium hover:bg-blue-700 transition-colors">Simpan Perubahan</button>
  </div>
</form>

<script>
  (function() {
    const roleSelect = document.getElementById('roleSelect');
    const orgWrapper = document.getElementById('orgSelectWrapper');
    function toggleOrg() {
      if (roleSelect && orgWrapper) {
        if (roleSelect.value === 'mahasiswa') {
          orgWrapper.style.display = 'block';
        } else {
          orgWrapper.style.display = 'none';
        }
      }
    }
    if (roleSelect) {
      roleSelect.addEventListener('change', toggleOrg);
      toggleOrg();
    }
  })();
</script>

<?= $this->endSection() ?>
