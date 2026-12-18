<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>

<?php
  $excelConfig = $excelConfig ?? [];
  $customUrl   = (string) ($excelConfig['custom_sheet_url'] ?? '');
  $sheetUrl    = (string) ($excelConfig['sheet_url'] ?? '');
  $exportUrl   = (string) ($excelConfig['export_url'] ?? '');
  $isDummy     = ! empty($excelConfig['is_dummy']);
  $sheetTitle  = (string) ($excelConfig['sheet_title'] ?? '');
  $sheetNote   = (string) ($excelConfig['sheet_note'] ?? '');
  $sheetActive = ! array_key_exists('is_active', $excelConfig) || ! empty($excelConfig['is_active']);
?>

<div class="max-w-6xl mx-auto px-4 py-6 space-y-6">
  <div class="flex items-center justify-between">
    <h1 class="text-xl font-bold"><?= esc($title) ?></h1>
    <a href="<?= base_url('admin/prestasi/create') ?>"
       class="px-4 py-2 rounded-xl bg-polsri text-white font-semibold shadow-soft hover:bg-polsri/90">
      + Tambah Prestasi
    </a>
  </div>

  <?php if(session()->getFlashdata('success')): ?>
    <div class="p-3 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200 text-sm">
      <?= session()->getFlashdata('success') ?>
    </div>
  <?php endif; ?>
  <?php if(session()->getFlashdata('error')): ?>
    <div class="p-3 rounded-xl bg-rose-50 text-rose-700 border border-rose-200 text-sm">
      <?= session()->getFlashdata('error') ?>
    </div>
  <?php endif; ?>

  <!-- Pengaturan Link Excel Input Prestasi Mahasiswa -->
  <div id="excel-link-card" class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 space-y-4">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
      <div>
        <h2 class="text-sm font-bold text-slate-900">Link Excel Input Prestasi Mahasiswa (Google Sheets / Spreadsheet)</h2>
        <p class="text-xs text-slate-500 mt-0.5">
          <?php if ($isDummy): ?>
            Saat ini otomatis memakai <strong>link Excel dummy bawaan</strong> (<code class="text-slate-700">/prestasi/excel</code>). Tempel link Google Sheets asli di bawah kapan saja untuk menggantinya.
          <?php else: ?>
            Menggunakan tautan Google Sheets / Excel kustom yang aktif di halaman publik <strong>/prestasi</strong>.
          <?php endif; ?>
        </p>
      </div>
      <div class="flex flex-wrap items-center gap-2 shrink-0">
        <a href="<?= esc($sheetUrl) ?>" target="_blank" rel="noopener noreferrer"
           class="px-3 py-1.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold transition">
          Buka Excel Input ↗
        </a>
        <?php if ($exportUrl !== ''): ?>
          <a href="<?= esc($exportUrl) ?>" target="_blank" rel="noopener noreferrer"
             class="px-3 py-1.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold transition">
            Unduh .XLSX
          </a>
        <?php endif; ?>
        <a href="<?= base_url('prestasi/template-excel') ?>"
           class="px-3 py-1.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-sky-700 text-xs font-semibold transition">
          ↓ Template Kosong (.xlsx)
        </a>
      </div>
    </div>

    <form action="<?= base_url('admin/prestasi/excel-link') ?>" method="post" class="space-y-3">
      <?= csrf_field() ?>
      <div class="grid md:grid-cols-2 gap-3">
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Link Google Sheets / Excel (Kosongkan untuk pakai Excel bawaan/dummy)</label>
          <input type="url" name="sheet_url" value="<?= esc(old('sheet_url', $customUrl)) ?>"
                 placeholder="https://docs.google.com/spreadsheets/d/.../edit (kosong = /prestasi/excel)"
                 class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Judul Kartu / Tombol</label>
          <input type="text" name="sheet_title" value="<?= esc(old('sheet_title', $sheetTitle)) ?>"
                 placeholder="Input Data Prestasi Mahasiswa (Excel / Google Sheets)"
                 class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
        </div>
      </div>

      <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1">Petunjuk Pengisian untuk Mahasiswa</label>
        <textarea name="sheet_note" rows="2"
                  class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-blue-500 outline-none"><?= esc(old('sheet_note', $sheetNote)) ?></textarea>
      </div>

      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-1">
        <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700 cursor-pointer">
          <input type="checkbox" name="is_active" value="1" <?= $sheetActive ? 'checked' : '' ?>>
          <span>Tampilkan bagian Input Excel Mahasiswa di halaman publik Prestasi</span>
        </label>
        <button type="submit"
                class="px-4 py-2 rounded-xl bg-polsri text-white text-xs font-bold shadow-sm hover:opacity-95 transition">
          Simpan Link Excel
        </button>
      </div>
    </form>
  </div>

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
