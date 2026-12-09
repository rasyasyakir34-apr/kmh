<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>

<div class="flex items-center justify-between gap-4 mb-6">
  <div>
    <h1 class="text-2xl font-bold text-slate-900">Ajukan Sertifikat Baru</h1>
    <p class="text-sm text-slate-500 mt-1">Tahap 1: Unggah LPJ laporan program kerja untuk diperiksa dan disetujui admin.</p>
  </div>
  <a href="<?= base_url('admin/sertifikat') ?>"
     class="px-4 py-2 rounded-xl border border-slate-200 bg-white text-slate-700 text-sm font-semibold hover:bg-slate-50 transition">
    ← Kembali
  </a>
</div>

<?php if (session('error')): ?>
  <div class="mb-4 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm"><?= esc(session('error')) ?></div>
<?php endif; ?>
<?php if (session('errors')): ?>
  <div class="mb-4 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">
    <ul class="list-disc pl-5 space-y-1">
      <?php foreach ((array) session('errors') as $e): ?>
        <li><?= esc($e) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<form method="post" action="<?= base_url('admin/sertifikat/store') ?>" enctype="multipart/form-data"
      class="max-w-3xl bg-white rounded-2xl border border-slate-200 shadow-sm p-6 md:p-8 space-y-5">
  <?= csrf_field() ?>

  <?php if (empty($isOrmawa) && !empty($orgs)): ?>
    <div>
      <label class="block text-sm font-semibold text-slate-700 mb-1.5">Organisasi Mahasiswa <span class="text-rose-500">*</span></label>
      <select name="organization_id" required
              class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-sm focus:ring-2 focus:ring-blue-500 outline-none">
        <option value="">-- Pilih Ormawa --</option>
        <?php foreach ($orgs as $o): ?>
          <option value="<?= (int) $o['id'] ?>" <?= (string) old('organization_id') === (string) $o['id'] ? 'selected' : '' ?>>
            [<?= esc($o['type']) ?>] <?= esc($o['name']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
  <?php endif; ?>

  <div>
    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Program Kerja / Kegiatan <span class="text-rose-500">*</span></label>
    <input type="text" name="program_name" value="<?= esc(old('program_name')) ?>" required
           placeholder="Contoh: Seminar Nasional Teknologi Vokasi 2026"
           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
  </div>

  <div>
    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Tanggal Pelaksanaan Kegiatan</label>
    <input type="date" name="event_date" value="<?= esc(old('event_date')) ?>"
           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
  </div>

  <div>
    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Ringkasan / Catatan Kegiatan</label>
    <textarea name="description" rows="3" placeholder="Tempat pelaksanaan, jumlah peserta, atau catatan tambahan untuk admin..."
              class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-blue-500 outline-none"><?= esc(old('description')) ?></textarea>
  </div>

  <div>
    <label class="block text-sm font-semibold text-slate-700 mb-1.5">
      Upload LPJ Laporan Program Kerja <span class="text-rose-500">*</span>
    </label>
    <input type="file" name="lpj_file" accept=".pdf,.doc,.docx" required
           class="w-full text-sm text-slate-600 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-slate-900 file:text-white hover:file:bg-slate-800 border border-slate-200 rounded-xl p-1.5">
    <p class="mt-1.5 text-xs text-slate-500">Format didukung: PDF, DOC, atau DOCX (maksimal 10 MB).</p>
  </div>

  <div class="pt-3 flex items-center gap-3">
    <button type="submit"
            class="px-6 py-2.5 rounded-xl bg-polsri text-white text-sm font-semibold hover:opacity-95 transition shadow-sm">
      Kirim Pengajuan &amp; LPJ
    </button>
    <a href="<?= base_url('admin/sertifikat') ?>"
       class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 text-sm font-semibold hover:bg-slate-50 transition">
      Batal
    </a>
  </div>
</form>

<?= $this->endSection() ?>
