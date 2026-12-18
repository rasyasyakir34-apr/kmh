<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<?php
  $entries     = $entries ?? [];
  $excelConfig = $excelConfig ?? [];
  $isAdmin     = ! empty($isAdmin);
  $isDummy     = ! empty($excelConfig['is_dummy']);
  $customUrl   = (string) ($excelConfig['custom_sheet_url'] ?? '');
?>

<section class="bg-slate-50 border-b border-slate-200 py-8">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs font-semibold text-slate-500">
      <a href="<?= base_url('/') ?>" class="hover:text-[#005BAC] transition">Beranda</a>
      <span aria-hidden="true">/</span>
      <a href="<?= base_url('prestasi') ?>" class="hover:text-[#005BAC] transition">Prestasi Mahasiswa</a>
      <span aria-hidden="true">/</span>
      <span class="text-slate-900 font-bold">Spreadsheet Input Prestasi</span>
    </nav>

    <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-5">
      <div class="space-y-2 max-w-3xl">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-800 text-[11px] font-extrabold uppercase tracking-wider">
          <i class="fa-solid fa-file-excel"></i>
          <span>Spreadsheet Pendataan Prestasi <?= $isDummy ? '· Link Dummy Bawaan' : '' ?></span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
          Spreadsheet Input Data Prestasi Mahasiswa Polsri
        </h1>
        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
          Isi formulir baris baru di bawah untuk mencatat prestasi Anda langsung ke dalam tabel spreadsheet. Seluruh data dapat diunduh sebagai file <strong>.xlsx</strong>.
        </p>
      </div>

      <div class="flex flex-wrap items-center gap-2.5 shrink-0">
        <?php if ($customUrl !== ''): ?>
          <a href="<?= esc($customUrl) ?>" target="_blank" rel="noopener noreferrer"
             class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition inline-flex items-center gap-2 shadow-sm">
            <i class="fa-solid fa-arrow-up-right-from-square"></i>
            <span>Buka Google Sheets</span>
          </a>
        <?php endif; ?>
        <a href="<?= base_url('prestasi/excel/export') ?>"
           class="px-4 py-2.5 rounded-xl bg-[#005BAC] hover:bg-[#004D91] text-white text-xs font-bold transition inline-flex items-center gap-2 shadow-sm">
          <i class="fa-solid fa-download"></i>
          <span>Download Excel (.xlsx)</span>
        </a>
        <a href="<?= base_url('prestasi') ?>"
           class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
          ← Kembali ke Prestasi
        </a>
      </div>
    </div>
  </div>
</section>

<section class="py-10 bg-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

    <?php if (session('success')): ?>
      <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold">
        <?= esc(session('success')) ?>
      </div>
    <?php endif; ?>
    <?php if (session('error')): ?>
      <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-sm font-semibold">
        <?= esc(session('error')) ?>
      </div>
    <?php endif; ?>
    <?php if (session('errors')): ?>
      <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">
        <ul class="list-disc pl-5 space-y-1">
          <?php foreach ((array) session('errors') as $e): ?>
            <li><?= esc($e) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <!-- Form Tambah Baris ke Spreadsheet -->
    <div class="rounded-3xl border border-slate-200 bg-slate-50/70 p-6 sm:p-8 shadow-sm">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-5">
        <div>
          <h2 class="text-lg font-extrabold text-slate-900">Input Baris Prestasi Baru</h2>
          <p class="text-xs text-slate-500 mt-0.5">Data yang dikirim akan langsung masuk sebagai baris baru pada tabel spreadsheet di bawah.</p>
        </div>
        <span class="px-3 py-1 rounded-full bg-white border border-slate-200 text-xs font-bold text-slate-600 self-start">
          Total Tercatat: <?= count($entries) ?> Baris
        </span>
      </div>

      <form action="<?= base_url('prestasi/excel/store') ?>" method="post" class="space-y-4">
        <?= csrf_field() ?>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Nama Mahasiswa <span class="text-rose-500">*</span></label>
            <input type="text" name="student_name" value="<?= esc(old('student_name')) ?>" required
                   placeholder="Nama lengkap mahasiswa"
                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-sm focus:ring-2 focus:ring-[#005BAC]/20 focus:border-[#005BAC] outline-none">
          </div>

          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">NPM <span class="text-rose-500">*</span></label>
            <input type="text" name="npm" value="<?= esc(old('npm')) ?>" required
                   placeholder="Contoh: 062330901001"
                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-sm focus:ring-2 focus:ring-[#005BAC]/20 focus:border-[#005BAC] outline-none">
          </div>

          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Jurusan / Program Studi <span class="text-rose-500">*</span></label>
            <input type="text" name="department" value="<?= esc(old('department')) ?>" required
                   placeholder="Contoh: Manajemen Informatika"
                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-sm focus:ring-2 focus:ring-[#005BAC]/20 focus:border-[#005BAC] outline-none">
          </div>

          <div class="sm:col-span-2 lg:col-span-1">
            <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lomba / Prestasi <span class="text-rose-500">*</span></label>
            <input type="text" name="achievement_title" value="<?= esc(old('achievement_title')) ?>" required
                   placeholder="Contoh: Lomba Desain UI/UX Nasional"
                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-sm focus:ring-2 focus:ring-[#005BAC]/20 focus:border-[#005BAC] outline-none">
          </div>

          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Tingkat <span class="text-rose-500">*</span></label>
            <select name="level" required
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-sm focus:ring-2 focus:ring-[#005BAC]/20 focus:border-[#005BAC] outline-none">
              <?php $selLevel = old('level', 'Nasional'); ?>
              <?php foreach (['Internasional', 'Nasional', 'Provinsi / Regional', 'Lokal / Kampus'] as $lvl): ?>
                <option value="<?= esc($lvl) ?>" <?= $selLevel === $lvl ? 'selected' : '' ?>><?= esc($lvl) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Peringkat / Juara <span class="text-rose-500">*</span></label>
            <input type="text" name="rank_title" value="<?= esc(old('rank_title')) ?>" required
                   placeholder="Contoh: Juara 1 / Medali Emas / Finalis"
                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-sm focus:ring-2 focus:ring-[#005BAC]/20 focus:border-[#005BAC] outline-none">
          </div>

          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Tahun <span class="text-rose-500">*</span></label>
            <input type="text" name="event_year" value="<?= esc(old('event_year', date('Y'))) ?>" required pattern="\d{4}"
                   placeholder="2026"
                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-sm focus:ring-2 focus:ring-[#005BAC]/20 focus:border-[#005BAC] outline-none">
          </div>

          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Penyelenggara</label>
            <input type="text" name="organizer" value="<?= esc(old('organizer')) ?>"
                   placeholder="Contoh: Puspresnas / Kemendiktisaintek"
                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-sm focus:ring-2 focus:ring-[#005BAC]/20 focus:border-[#005BAC] outline-none">
          </div>

          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Link Bukti Sertifikat (Opsional)</label>
            <input type="url" name="evidence_url" value="<?= esc(old('evidence_url')) ?>"
                   placeholder="https://drive.google.com/..."
                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-sm focus:ring-2 focus:ring-[#005BAC]/20 focus:border-[#005BAC] outline-none">
          </div>
        </div>

        <div class="pt-2 flex justify-end">
          <button type="submit"
                  class="px-6 py-3 rounded-xl bg-[#005BAC] hover:bg-[#004D91] text-white text-xs sm:text-sm font-extrabold shadow-sm transition inline-flex items-center gap-2">
            <i class="fa-solid fa-plus"></i>
            <span>Tambahkan ke Spreadsheet</span>
          </button>
        </div>
      </form>
    </div>

    <!-- Tampilan Tabel ala Excel -->
    <div id="tabel-excel" class="rounded-2xl border border-slate-300 overflow-hidden shadow-sm bg-white">
      <div class="px-4 py-3 bg-emerald-700 text-white flex flex-wrap items-center justify-between gap-2 text-xs font-bold">
        <div class="flex items-center gap-2">
          <i class="fa-solid fa-table-cells"></i>
          <span>Sheet1 · Data Prestasi Mahasiswa Polsri</span>
        </div>
        <span class="text-emerald-100"><?= count($entries) ?> baris</span>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full text-xs text-left border-collapse">
          <thead>
            <tr class="bg-slate-200 text-slate-600 text-[11px] font-bold text-center border-b border-slate-300">
              <th class="px-2.5 py-1.5 border-r border-slate-300 w-10"></th>
              <th class="px-3 py-1.5 border-r border-slate-300">A</th>
              <th class="px-3 py-1.5 border-r border-slate-300">B</th>
              <th class="px-3 py-1.5 border-r border-slate-300">C</th>
              <th class="px-3 py-1.5 border-r border-slate-300">D</th>
              <th class="px-3 py-1.5 border-r border-slate-300">E</th>
              <th class="px-3 py-1.5 border-r border-slate-300">F</th>
              <th class="px-3 py-1.5 border-r border-slate-300">G</th>
              <th class="px-3 py-1.5 border-r border-slate-300">H</th>
              <th class="px-3 py-1.5 border-r border-slate-300">I</th>
              <?php if ($isAdmin): ?>
                <th class="px-3 py-1.5">Aksi</th>
              <?php endif; ?>
            </tr>
            <tr class="bg-slate-100 text-slate-800 font-extrabold border-b border-slate-300">
              <th class="px-2.5 py-2.5 border-r border-slate-300 text-center bg-slate-200">1</th>
              <th class="px-3 py-2.5 border-r border-slate-300">Nama Mahasiswa</th>
              <th class="px-3 py-2.5 border-r border-slate-300">NPM</th>
              <th class="px-3 py-2.5 border-r border-slate-300">Jurusan / Prodi</th>
              <th class="px-3 py-2.5 border-r border-slate-300">Nama Lomba / Prestasi</th>
              <th class="px-3 py-2.5 border-r border-slate-300">Tingkat</th>
              <th class="px-3 py-2.5 border-r border-slate-300">Peringkat / Juara</th>
              <th class="px-3 py-2.5 border-r border-slate-300 text-center">Tahun</th>
              <th class="px-3 py-2.5 border-r border-slate-300">Penyelenggara</th>
              <th class="px-3 py-2.5 border-r border-slate-300">Link Bukti</th>
              <?php if ($isAdmin): ?>
                <th class="px-3 py-2.5 text-center">Hapus</th>
              <?php endif; ?>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-200">
            <?php if (empty($entries)): ?>
              <tr>
                <td colspan="<?= $isAdmin ? 11 : 10 ?>" class="px-4 py-10 text-center text-slate-500">
                  Belum ada data prestasi yang diinputkan. Gunakan form di atas untuk mengisi baris pertama.
                </td>
              </tr>
            <?php else: ?>
              <?php foreach ($entries as $idx => $e): ?>
                <tr class="hover:bg-emerald-50/40 transition">
                  <td class="px-2.5 py-2.5 border-r border-slate-200 bg-slate-100 text-center font-bold text-slate-500">
                    <?= $idx + 2 ?>
                  </td>
                  <td class="px-3 py-2.5 border-r border-slate-200 font-semibold text-slate-900 whitespace-nowrap"><?= esc($e['student_name']) ?></td>
                  <td class="px-3 py-2.5 border-r border-slate-200 font-mono text-slate-700 whitespace-nowrap"><?= esc($e['npm']) ?></td>
                  <td class="px-3 py-2.5 border-r border-slate-200 text-slate-700"><?= esc($e['department']) ?></td>
                  <td class="px-3 py-2.5 border-r border-slate-200 font-semibold text-slate-900"><?= esc($e['achievement_title']) ?></td>
                  <td class="px-3 py-2.5 border-r border-slate-200 whitespace-nowrap">
                    <span class="px-2 py-0.5 rounded bg-blue-50 text-[#005BAC] font-bold"><?= esc($e['level']) ?></span>
                  </td>
                  <td class="px-3 py-2.5 border-r border-slate-200 font-semibold text-emerald-700 whitespace-nowrap"><?= esc($e['rank_title']) ?></td>
                  <td class="px-3 py-2.5 border-r border-slate-200 text-center font-medium text-slate-700"><?= esc($e['event_year']) ?></td>
                  <td class="px-3 py-2.5 border-r border-slate-200 text-slate-600"><?= esc($e['organizer'] ?: '-') ?></td>
                  <td class="px-3 py-2.5 border-r border-slate-200 whitespace-nowrap">
                    <?php if (! empty($e['evidence_url'])): ?>
                      <a href="<?= esc($e['evidence_url']) ?>" target="_blank" rel="noopener noreferrer"
                         class="text-[#005BAC] hover:underline font-semibold">
                        Lihat Bukti ↗
                      </a>
                    <?php else: ?>
                      <span class="text-slate-400">-</span>
                    <?php endif; ?>
                  </td>
                  <?php if ($isAdmin): ?>
                    <td class="px-3 py-2.5 text-center">
                      <form action="<?= base_url('prestasi/excel/' . (int) $e['id'] . '/delete') ?>" method="post"
                            onsubmit="return confirm('Hapus baris prestasi ini?')">
                        <?= csrf_field() ?>
                        <button type="submit" class="px-2 py-1 rounded bg-rose-50 hover:bg-rose-100 text-rose-700 font-semibold">
                          Hapus
                        </button>
                      </form>
                    </td>
                  <?php endif; ?>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

  </div>
</section>

<?= $this->endSection() ?>
