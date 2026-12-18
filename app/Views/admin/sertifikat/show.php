<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>

<?php
  $row          = $row ?? [];
  $revisions    = $revisions ?? [];
  $recipients   = $recipients ?? [];
  $isOrmawa     = ! empty($isOrmawa);
  $isAdmin      = ! empty($isAdmin);
  $sheetLinks   = $sheetLinks ?? [];
  $director     = $director ?? ['name' => '', 'nip' => '', 'title' => '', 'has_ttd' => false];
  $gdriveConfig = $gdriveConfig ?? ['has_webhook' => false, 'folder_url' => ''];

  $id             = (int) ($row['id'] ?? 0);
  $status         = (string) ($row['status'] ?? 'lpj_pending');
  $gdriveCertUrl  = trim((string) ($row['gdrive_cert_url'] ?? ''));
  $recipientTotal = max(count($recipients), (int) ($row['recipient_total'] ?? 0));

  $stepIdx = match ($status) {
    'lpj_pending', 'revision_needed' => 2,
    'lpj_approved'                   => 3,
    'excel_submitted'                => 4,
    'generated'                      => 5,
    default                          => 1,
  };

  $statusBadge = match ($status) {
    'lpj_pending'     => ['Menunggu Review Proposal & LPJ Admin', 'bg-amber-50 text-amber-800 border-amber-200'],
    'revision_needed' => ['Perlu Revisi Proposal / LPJ', 'bg-rose-50 text-rose-700 border-rose-200'],
    'lpj_approved'    => ['Proposal & LPJ Disetujui — Silakan Upload Excel', 'bg-sky-50 text-sky-700 border-sky-200'],
    'excel_submitted' => ['Daftar Excel Terkirim — Siap Generate Admin', 'bg-indigo-50 text-indigo-700 border-indigo-200'],
    'generated'       => ['Sertifikat Selesai Digenerate & TTD Digital', 'bg-emerald-50 text-emerald-700 border-emerald-200'],
    default           => ['Diproses', 'bg-slate-100 text-slate-700 border-slate-200'],
  };
?>

<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
  <div>
    <div class="flex flex-wrap items-center gap-2 mb-1">
      <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-700">
        <?= esc(($row['org_type'] ?? 'ORMAWA') . ' • ' . ($row['org_name'] ?? '-')) ?>
      </span>
      <span class="px-3 py-0.5 rounded-full text-xs font-semibold border <?= $statusBadge[1] ?>">
        <?= esc($statusBadge[0]) ?>
      </span>
    </div>
    <h1 class="text-2xl font-bold text-slate-900"><?= esc($row['program_name'] ?? 'Detail Pengajuan') ?></h1>
  </div>

  <a href="<?= base_url('admin/sertifikat') ?>"
     class="self-start px-4 py-2 rounded-xl border border-slate-200 bg-white text-slate-700 text-sm font-semibold hover:bg-slate-50 transition">
    ← Kembali ke Daftar
  </a>
</div>

<?php if (session('success')): ?>
  <div class="mb-4 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
    <?= esc(session('success')) ?>
  </div>
<?php endif; ?>
<?php if (session('error')): ?>
  <div class="mb-4 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm font-medium">
    <?= esc(session('error')) ?>
  </div>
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

<!-- Stepper Alur Pengajuan -->
<div class="bg-white rounded-2xl border border-slate-200 p-5 mb-6 shadow-sm">
  <div class="grid grid-cols-2 md:grid-cols-4 gap-3 text-xs">
    <?php
      $steps = [
        1 => '1. Upload Proposal & LPJ',
        2 => '2. Review / Revisi Admin',
        3 => '3. Upload Excel Nama',
        4 => '4. Generate + TTD Digital',
      ];
    ?>
    <?php foreach ($steps as $n => $label): ?>
      <?php
        $done    = $stepIdx > $n;
        $current = $stepIdx === $n;
      ?>
      <div class="p-3 rounded-xl border flex items-center gap-2.5
                  <?= $done ? 'bg-emerald-50 border-emerald-200 text-emerald-800 font-semibold'
                     : ($current ? 'bg-amber-50 border-amber-300 text-amber-900 font-bold' : 'bg-slate-50 border-slate-200 text-slate-500') ?>">
        <span class="w-6 h-6 rounded-full flex items-center justify-center text-[11px] font-bold shrink-0
                     <?= $done ? 'bg-emerald-600 text-white' : ($current ? 'bg-amber-500 text-white' : 'bg-slate-200 text-slate-600') ?>">
          <?= $done ? '✓' : $n ?>
        </span>
        <span><?= esc($label) ?></span>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<div class="grid lg:grid-cols-3 gap-6">
  <!-- Kolom Kiri: Info & Aksi Utama -->
  <div class="lg:col-span-2 space-y-6">

    <!-- Ringkasan Berkas Proposal, LPJ & Excel -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
      <h2 class="text-lg font-bold text-slate-900">Informasi Kegiatan &amp; Dokumen</h2>
      <div class="grid sm:grid-cols-2 gap-4 text-sm">
        <div>
          <div class="text-xs text-slate-500">Tanggal Pelaksanaan</div>
          <div class="font-semibold text-slate-800 mt-0.5">
            <?= ! empty($row['event_date']) ? esc(date('d M Y', strtotime($row['event_date']))) : '-' ?>
          </div>
        </div>
        <div>
          <div class="text-xs text-slate-500">Pengaju</div>
          <div class="font-semibold text-slate-800 mt-0.5"><?= esc($row['submitter_name'] ?? '-') ?></div>
        </div>
      </div>

      <?php if (! empty($row['description'])): ?>
        <div class="text-sm text-slate-600 bg-slate-50 p-3.5 rounded-xl border border-slate-100">
          <?= nl2br(esc($row['description'])) ?>
        </div>
      <?php endif; ?>

      <div class="flex flex-wrap gap-3 pt-1">
        <?php if (! empty($row['proposal_gdrive_url'])): ?>
          <a href="<?= esc($row['proposal_gdrive_url']) ?>" target="_blank" rel="noopener noreferrer"
             class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-polsri hover:opacity-95 text-white text-xs font-semibold transition">
            Buka Proposal (Google Drive) ↗
          </a>
        <?php endif; ?>

        <?php if (! empty($row['proposal_file_path'])): ?>
          <a href="<?= base_url("admin/sertifikat/{$id}/file/proposal") ?>"
             class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-polsri hover:opacity-95 text-white text-xs font-semibold transition">
            Download Proposal (<?= esc($row['proposal_original_name'] ?: 'Proposal') ?>)
          </a>
        <?php endif; ?>

        <?php if (! empty($row['lpj_gdrive_url'])): ?>
          <a href="<?= esc($row['lpj_gdrive_url']) ?>" target="_blank" rel="noopener noreferrer"
             class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold transition">
            Buka LPJ (Google Drive) ↗
          </a>
        <?php endif; ?>

        <?php if (! empty($row['lpj_file_path'])): ?>
          <a href="<?= base_url("admin/sertifikat/{$id}/file/lpj") ?>"
             class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold transition">
            Download LPJ (<?= esc($row['lpj_original_name'] ?: 'LPJ') ?>)
          </a>
        <?php endif; ?>

        <?php if (! empty($row['excel_gdrive_url'])): ?>
          <a href="<?= esc($row['excel_gdrive_url']) ?>" target="_blank" rel="noopener noreferrer"
             class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition">
            Buka Daftar Nama Excel (Google Sheets/Drive) ↗
          </a>
        <?php endif; ?>

        <?php if (! empty($row['excel_file_path'])): ?>
          <a href="<?= base_url("admin/sertifikat/{$id}/file/excel") ?>"
             class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-800 text-xs font-semibold transition">
            Download Excel 1 (<?= esc($row['excel_original_name'] ?: 'Excel 1') ?>)
          </a>
        <?php endif; ?>

        <?php if (! empty($row['excel_2_file_path'])): ?>
          <a href="<?= base_url("admin/sertifikat/{$id}/file/excel2") ?>"
             class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-800 text-xs font-semibold transition">
            Download Excel 2 (<?= esc($row['excel_2_original_name'] ?: 'Excel 2') ?>)
          </a>
        <?php endif; ?>

        <?php if (! empty($row['excel_3_file_path'])): ?>
          <a href="<?= base_url("admin/sertifikat/{$id}/file/excel3") ?>"
             class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-800 text-xs font-semibold transition">
            Download Excel 3 (<?= esc($row['excel_3_original_name'] ?: 'Excel 3') ?>)
          </a>
        <?php endif; ?>
      </div>

      <?php if ($gdriveCertUrl !== ''): ?>
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
          <div>
            <div class="text-xs font-bold uppercase tracking-wider text-emerald-800">Arsip Sertifikat Google Drive</div>
            <p class="text-xs text-emerald-700 mt-0.5">
              Sertifikat<?= $recipientTotal > 0 ? ' (' . number_format($recipientTotal) . ' penerima)' : '' ?> tersedia di Google Drive tanpa membebani kapasitas database.
            </p>
          </div>
          <a href="<?= esc($gdriveCertUrl) ?>" target="_blank" rel="noopener noreferrer"
             class="shrink-0 inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm transition">
            Buka Sertifikat di Google Drive ↗
          </a>
        </div>
      <?php endif; ?>
    </div>

    <!-- AKSI ADMIN: Review Proposal & LPJ (ACC Langsung / Revisi Per Bagian) -->
    <?php if ($isAdmin && in_array($status, ['lpj_pending', 'revision_needed'], true)): ?>
      <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-5">
        <h2 class="text-lg font-bold text-slate-900">Tindakan Verifikasi Admin</h2>

        <div class="grid md:grid-cols-2 gap-5">
          <!-- Form ACC Langsung -->
          <form method="post" action="<?= base_url("admin/sertifikat/{$id}/approve") ?>"
                class="p-4 rounded-xl bg-emerald-50/70 border border-emerald-200 space-y-3">
            <?= csrf_field() ?>
            <div class="font-bold text-emerald-900 text-sm">ACC Proposal &amp; LPJ</div>
            <p class="text-xs text-emerald-800">Setujui Proposal/LPJ agar Ormawa dapat lanjut mengirim daftar nama Excel sertifikat.</p>
            <textarea name="admin_notes" rows="2" placeholder="Catatan persetujuan (opsional)..."
                      class="w-full px-3 py-2 rounded-xl border border-emerald-200 bg-white text-xs outline-none focus:ring-2 focus:ring-emerald-500"></textarea>
            <button type="submit"
                    class="w-full py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition">
              ✓ ACC Proposal &amp; LPJ
            </button>
          </form>

          <!-- Form Kirim Revisi -->
          <form method="post" action="<?= base_url("admin/sertifikat/{$id}/revision") ?>"
                class="p-4 rounded-xl bg-rose-50/70 border border-rose-200 space-y-3">
            <?= csrf_field() ?>
            <div class="font-bold text-rose-900 text-sm">Minta Revisi Proposal / LPJ</div>
            <div>
              <label class="block text-[11px] font-semibold text-rose-900 mb-1">Bagian yang Direvisi <span class="text-rose-600">*</span></label>
              <input type="text" name="revision_section" required placeholder="Contoh: Proposal BAB II / LPJ Anggaran"
                     value="<?= esc(old('revision_section')) ?>"
                     class="w-full px-3 py-2 rounded-xl border border-rose-200 bg-white text-xs outline-none focus:ring-2 focus:ring-rose-500">
            </div>
            <div>
              <label class="block text-[11px] font-semibold text-rose-900 mb-1">Catatan Revisi Detail <span class="text-rose-600">*</span></label>
              <textarea name="admin_notes" rows="2" required placeholder="Jelaskan bagian mana saja yang perlu diperbaiki..."
                        class="w-full px-3 py-2 rounded-xl border border-rose-200 bg-white text-xs outline-none focus:ring-2 focus:ring-rose-500"><?= esc(old('admin_notes')) ?></textarea>
            </div>
            <button type="submit"
                    class="w-full py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold transition">
              Kirim Catatan Revisi ke Ormawa
            </button>
          </form>
        </div>
      </div>
    <?php endif; ?>

    <!-- INFO ORMAWA SAAT MENUNGGU REVIEW (+ Opsi Lengkapi Proposal/LPJ) -->
    <?php if ($isOrmawa && $status === 'lpj_pending'): ?>
      <div class="bg-amber-50 rounded-2xl border border-amber-200 p-5 space-y-4">
        <div class="text-sm text-amber-900">
          <strong>Menunggu Verifikasi Admin:</strong> Berkas Proposal/LPJ program kerja Anda sedang ditinjau admin. Setelah di-ACC admin, form upload Excel daftar nama sertifikat akan terbuka otomatis.
        </div>

        <form method="post" action="<?= base_url("admin/sertifikat/{$id}/reply") ?>" enctype="multipart/form-data"
              class="bg-white rounded-xl border border-amber-200 p-4 space-y-3">
          <?= csrf_field() ?>
          <div class="text-xs font-bold text-slate-900">Perbarui / Lengkapi Berkas Proposal &amp; LPJ</div>
          <input type="hidden" name="reply_message" value="Melengkapi atau memperbarui berkas Proposal/LPJ.">
          <div class="grid sm:grid-cols-2 gap-3">
            <div>
              <label class="block text-[11px] font-semibold text-slate-700 mb-1">Link Google Drive Proposal</label>
              <input type="url" name="proposal_gdrive_url" value="<?= esc(old('proposal_gdrive_url', $row['proposal_gdrive_url'] ?? '')) ?>"
                     placeholder="https://drive.google.com/..."
                     class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs outline-none focus:ring-2 focus:ring-blue-500 mb-2">
              <label class="block text-[11px] font-semibold text-slate-700 mb-1">Atau Upload Proposal (PDF/DOC/DOCX)</label>
              <input type="file" name="proposal_file" accept=".pdf,.doc,.docx"
                     class="w-full text-xs text-slate-600 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-slate-900 file:text-white border border-slate-200 rounded-xl p-1">
            </div>
            <div>
              <label class="block text-[11px] font-semibold text-slate-700 mb-1">Link Google Drive LPJ</label>
              <input type="url" name="lpj_gdrive_url" value="<?= esc(old('lpj_gdrive_url', $row['lpj_gdrive_url'] ?? '')) ?>"
                     placeholder="https://drive.google.com/..."
                     class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs outline-none focus:ring-2 focus:ring-blue-500 mb-2">
              <label class="block text-[11px] font-semibold text-slate-700 mb-1">Atau Upload LPJ (PDF/DOC/DOCX)</label>
              <input type="file" name="lpj_file" accept=".pdf,.doc,.docx"
                     class="w-full text-xs text-slate-600 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-slate-900 file:text-white border border-slate-200 rounded-xl p-1">
            </div>
          </div>
          <button type="submit"
                  class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition">
            Simpan Perubahan Berkas
          </button>
        </form>
      </div>
    <?php endif; ?>

    <!-- AKSI ORMAWA: Balas Revisi & Upload Ulang Proposal / LPJ -->
    <?php if ($isOrmawa && $status === 'revision_needed'): ?>
      <div class="bg-rose-50 rounded-2xl border border-rose-200 p-6 shadow-sm space-y-4">
        <div>
          <div class="text-xs font-bold uppercase tracking-wider text-rose-700">Catatan Revisi dari Admin</div>
          <?php if (! empty($row['revision_section'])): ?>
            <div class="text-sm font-bold text-rose-900 mt-1">Bagian: <?= esc($row['revision_section']) ?></div>
          <?php endif; ?>
          <p class="text-sm text-rose-800 mt-1"><?= nl2br(esc($row['admin_notes'] ?? '')) ?></p>
        </div>

        <form method="post" action="<?= base_url("admin/sertifikat/{$id}/reply") ?>" enctype="multipart/form-data"
              class="bg-white rounded-xl border border-rose-200 p-4 space-y-3">
          <?= csrf_field() ?>
          <div class="font-bold text-slate-900 text-sm">Balas Revisi &amp; Kirim Perbaikan Proposal / LPJ</div>
          <textarea name="reply_message" rows="3" required placeholder="Jelaskan bagian yang sudah Anda perbaiki..."
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:ring-2 focus:ring-blue-500"><?= esc(old('reply_message')) ?></textarea>
          <div class="grid sm:grid-cols-2 gap-3">
            <div>
              <label class="block text-xs font-semibold text-slate-700 mb-1">Link Google Drive Proposal Revisi</label>
              <input type="url" name="proposal_gdrive_url" value="<?= esc(old('proposal_gdrive_url', $row['proposal_gdrive_url'] ?? '')) ?>"
                     placeholder="https://drive.google.com/..."
                     class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs outline-none focus:ring-2 focus:ring-blue-500 mb-2">
              <label class="block text-xs font-semibold text-slate-700 mb-1">Atau Upload Proposal Revisi (PDF/DOC/DOCX)</label>
              <input type="file" name="proposal_file" accept=".pdf,.doc,.docx"
                     class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-slate-900 file:text-white border border-slate-200 rounded-xl p-1">
            </div>
            <div>
              <label class="block text-xs font-semibold text-slate-700 mb-1">Link Google Drive LPJ Revisi</label>
              <input type="url" name="lpj_gdrive_url" value="<?= esc(old('lpj_gdrive_url', $row['lpj_gdrive_url'] ?? '')) ?>"
                     placeholder="https://drive.google.com/..."
                     class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs outline-none focus:ring-2 focus:ring-blue-500 mb-2">
              <label class="block text-xs font-semibold text-slate-700 mb-1">Atau Upload LPJ Revisi (PDF/DOC/DOCX)</label>
              <input type="file" name="lpj_file" accept=".pdf,.doc,.docx"
                     class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-slate-900 file:text-white border border-slate-200 rounded-xl p-1">
            </div>
          </div>
          <button type="submit"
                  class="px-5 py-2.5 rounded-xl bg-polsri text-white text-xs font-bold hover:opacity-95 transition">
            Kirim Balasan Revisi ke Admin
          </button>
        </form>
      </div>
    <?php endif; ?>

    <!-- LINK 3 SPREADSHEET GOOGLE SHEETS (Khusus Akun Ormawa) -->
    <?php if ($isOrmawa && ! empty($sheetLinks)): ?>
      <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm space-y-3">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
          <div>
            <h2 class="text-sm font-bold text-slate-900">Link Upload 3 Spreadsheet Excel (Google Sheets)</h2>
            <p class="text-xs text-slate-500">Isi atau unduh file Excel dari 3 tautan resmi berikut sebelum mengunggah berkas ke sistem:</p>
          </div>
          <a href="<?= base_url('admin/sertifikat/template-excel') ?>"
             class="self-start text-xs font-semibold text-sky-700 hover:underline shrink-0">
            ↓ Template Lokal (.xlsx)
          </a>
        </div>
        <div class="grid sm:grid-cols-3 gap-2.5">
          <?php foreach ($sheetLinks as $sl): ?>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
              <div class="text-xs font-bold text-slate-900"><?= esc($sl['label']) ?></div>
              <div class="flex items-center gap-1.5">
                <a href="<?= esc($sl['edit_url']) ?>" target="_blank" rel="noopener noreferrer"
                   class="flex-1 text-center px-2.5 py-1.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-[11px] font-semibold transition">
                  Buka Sheet ↗
                </a>
                <a href="<?= esc($sl['export_xlsx_url']) ?>" target="_blank" rel="noopener noreferrer"
                   class="px-2.5 py-1.5 rounded-lg bg-white border border-slate-300 hover:bg-slate-100 text-slate-700 text-[11px] font-semibold transition">
                  .XLSX
                </a>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>

    <!-- AKSI ORMAWA: Upload Hingga 3 File Excel Daftar Nama Sertifikat setelah Proposal & LPJ ACC -->
    <?php if ($isOrmawa && in_array($status, ['lpj_approved', 'excel_submitted'], true)): ?>
      <div class="bg-sky-50/70 rounded-2xl border border-sky-200 p-6 shadow-sm space-y-4">
        <div>
          <h2 class="text-lg font-bold text-slate-900">Ajukan Daftar Nama Sertifikat (Google Drive / Excel)</h2>
          <p class="text-xs text-slate-600 mt-0.5">
            Proposal/LPJ sudah disetujui! Untuk jumlah ribuan sertifikat, sangat disarankan mengirim <strong>Link Google Sheets / Google Drive</strong> daftar nama agar database tidak penuh, atau unggah 1–3 file <strong>.xlsx/.csv</strong>.
          </p>
        </div>

        <form method="post" action="<?= base_url("admin/sertifikat/{$id}/upload-excel") ?>" enctype="multipart/form-data"
              class="bg-white rounded-xl border border-sky-200 p-4 space-y-3">
          <?= csrf_field() ?>
          <div class="grid sm:grid-cols-3 gap-3">
            <div class="sm:col-span-2">
              <label class="block text-xs font-bold text-slate-700 mb-1">Link Google Sheets / Google Drive Daftar Nama (Disarankan)</label>
              <input type="url" name="excel_gdrive_url" value="<?= esc(old('excel_gdrive_url', $row['excel_gdrive_url'] ?? '')) ?>"
                     placeholder="https://docs.google.com/spreadsheets/d/... atau https://drive.google.com/..."
                     class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs outline-none focus:ring-2 focus:ring-sky-500">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Perkiraan Jumlah Peserta</label>
              <input type="number" name="recipient_total" min="0" max="100000" value="<?= esc(old('recipient_total', (string) ($row['recipient_total'] ?? ''))) ?>"
                     placeholder="Mis. 1500"
                     class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs outline-none focus:ring-2 focus:ring-sky-500">
            </div>
          </div>

          <div class="pt-1 border-t border-slate-100">
            <label class="block text-xs font-bold text-slate-700 mb-1">Atau Upload File Excel 1 (.xlsx/.csv)</label>
            <input type="file" name="excel_file" accept=".xlsx,.csv"
                   class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-sky-700 file:text-white border border-slate-200 rounded-xl p-1.5">
          </div>
          <div class="grid sm:grid-cols-2 gap-3">
            <div>
              <label class="block text-xs font-semibold text-slate-700 mb-1">File Excel 2 (Opsional)</label>
              <input type="file" name="excel_file_2" accept=".xlsx,.csv"
                     class="w-full text-xs text-slate-600 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-slate-800 file:text-white border border-slate-200 rounded-xl p-1">
            </div>
            <div>
              <label class="block text-xs font-semibold text-slate-700 mb-1">File Excel 3 (Opsional)</label>
              <input type="file" name="excel_file_3" accept=".xlsx,.csv"
                     class="w-full text-xs text-slate-600 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-slate-800 file:text-white border border-slate-200 rounded-xl p-1">
            </div>
          </div>
          <button type="submit"
                  class="px-5 py-2.5 rounded-xl bg-sky-700 hover:bg-sky-800 text-white text-xs font-bold transition">
            <?= $status === 'excel_submitted' ? 'Perbarui Daftar Nama Sertifikat' : 'Ajukan Daftar Nama ke Admin' ?>
          </button>
        </form>
      </div>
    <?php endif; ?>

    <!-- INFO ADMIN SAAT MENUNGGU EXCEL ORMAWA -->
    <?php if ($isAdmin && $status === 'lpj_approved'): ?>
      <div class="bg-sky-50 rounded-2xl border border-sky-200 p-5 text-sm text-sky-900">
        <strong>Proposal &amp; LPJ Sudah Di-ACC:</strong> Menunggu pihak Ormawa mengunggah file Excel daftar nama penerima sertifikat.
      </div>
    <?php endif; ?>

    <!-- INFO ORMAWA SAAT EXCEL SUDAH DIKIRIM & MENUNGGU GENERATE ADMIN -->
    <?php if ($isOrmawa && $status === 'excel_submitted'): ?>
      <div class="bg-indigo-50 rounded-2xl border border-indigo-200 p-5 text-sm text-indigo-900">
        <strong>Menunggu Generate Admin:</strong> Daftar nama Excel sudah terkirim. Tombol generate sertifikat + TTD Digital Direktur akan diproses oleh Admin.
      </div>
    <?php endif; ?>

    <!-- AKSI ADMIN: Terbitkan via Link Google Drive (Hemat DB) & Generate PDF -->
    <?php if ($isAdmin && in_array($status, ['lpj_approved', 'excel_submitted', 'generated'], true)): ?>
      <div class="bg-emerald-50/70 rounded-2xl border border-emerald-200 p-6 shadow-sm space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-2">
          <div>
            <h2 class="text-lg font-bold text-slate-900">Terbitkan Sertifikat via Link Google Drive (Anti Penuh Database)</h2>
            <p class="text-xs text-slate-600 mt-1">
              Untuk ribuan sertifikat Ormawa, simpan file PDF/ZIP sertifikat di Google Drive lalu tempel link folder/file Google Drive di bawah ini agar database tetap ringan.
            </p>
          </div>
          <?php if (! empty($gdriveConfig['folder_url'])): ?>
            <a href="<?= esc($gdriveConfig['folder_url']) ?>" target="_blank" rel="noopener noreferrer"
               class="shrink-0 px-3 py-1.5 rounded-xl bg-white border border-emerald-300 text-emerald-800 text-xs font-bold hover:bg-emerald-100 transition">
              Buka Folder GDrive Utama ↗
            </a>
          <?php endif; ?>
        </div>

        <form method="post" action="<?= base_url("admin/sertifikat/{$id}/gdrive") ?>"
              class="bg-white rounded-xl border border-emerald-200 p-4 space-y-3">
          <?= csrf_field() ?>
          <div class="grid sm:grid-cols-3 gap-3">
            <div class="sm:col-span-2">
              <label class="block text-xs font-bold text-slate-700 mb-1">Link Folder / File Google Drive Sertifikat <span class="text-rose-500">*</span></label>
              <input type="url" name="gdrive_cert_url" required
                     value="<?= esc(old('gdrive_cert_url', $gdriveCertUrl)) ?>"
                     placeholder="https://drive.google.com/drive/folders/..."
                     class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:ring-2 focus:ring-emerald-500">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Jumlah Sertifikat</label>
              <input type="number" name="recipient_total" min="0" max="100000"
                     value="<?= esc(old('recipient_total', $recipientTotal > 0 ? (string) $recipientTotal : '')) ?>"
                     placeholder="Mis. 1500"
                     class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:ring-2 focus:ring-emerald-500">
            </div>
          </div>

          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-1">
            <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700 cursor-pointer">
              <input type="checkbox" name="purge_db" value="1" checked>
              <span>Bersihkan baris penerima &amp; file lampiran di database setelah link disimpan (hemat ruang DB)</span>
            </label>
            <button type="submit"
                    class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm font-bold shadow-sm transition shrink-0">
              <?= $gdriveCertUrl !== '' ? 'Perbarui Link Google Drive' : 'Terbitkan Link Google Drive' ?>
            </button>
          </div>
        </form>

        <?php if ($gdriveCertUrl !== '' && ! empty($recipients)): ?>
          <form method="post" action="<?= base_url("admin/sertifikat/{$id}/purge-db") ?>"
                onsubmit="return confirm('Hapus baris penerima di DB? Link Google Drive tetap tersimpan.')"
                class="flex items-center justify-between gap-3 bg-white/80 rounded-xl border border-emerald-200 px-4 py-3">
            <span class="text-xs text-slate-700">Masih terdapat <strong><?= count($recipients) ?></strong> baris penerima di database. Bersihkan sekarang agar DB tetap hemat?</span>
            <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold shrink-0">
              Bersihkan Data DB
            </button>
          </form>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <!-- AKSI ADMIN: Tombol Generate Sertifikat + Validasi PIN Keamanan -->
    <?php if ($isAdmin && in_array($status, ['excel_submitted', 'generated'], true) && ! empty($recipients)): ?>
      <div class="bg-indigo-50/80 rounded-2xl border border-indigo-200 p-6 shadow-sm space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
          <div>
            <h2 class="text-lg font-bold text-slate-900">Generate Sertifikat Otomatis (Dompdf + TTD Digital)</h2>
            <p class="text-xs text-slate-600 mt-1">
              Masukkan <strong>Sandi PIN Keamanan Admin</strong> untuk menandatangani secara digital atas nama
              <strong><?= esc($director['name']) ?></strong><?= ! empty($director['nip']) ? ' (NIP ' . esc($director['nip']) . ')' : '' ?>
              <?= ! empty($director['has_ttd']) ? '— gambar TTD tersedia.' : '— <a href="' . base_url('admin/sertifikat/settings') . '" class="underline text-indigo-700">unggah gambar TTD di Pengaturan</a>.' ?>
              <?= ! empty($gdriveConfig['has_webhook']) ? ' <strong class="text-emerald-700">(Auto-kirim ke Google Drive aktif)</strong>' : '' ?>
            </p>
          </div>
        </div>

        <form method="post" action="<?= base_url("admin/sertifikat/{$id}/generate") ?>"
              class="bg-white rounded-xl border border-indigo-200 p-4 space-y-3">
          <?= csrf_field() ?>
          <div class="flex flex-col sm:flex-row items-stretch sm:items-end gap-3">
            <div class="flex-1">
              <label class="block text-xs font-bold text-slate-700 mb-1">Sandi PIN Keamanan Admin <span class="text-rose-500">*</span></label>
              <input type="password" name="security_pin" required autocomplete="off"
                     placeholder="Masukkan PIN keamanan admin"
                     class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <button type="submit"
                    class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold shadow-sm transition shrink-0">
              <?= $status === 'generated' ? 'Generate Ulang Sertifikat' : 'Generate Sertifikat Sekarang' ?>
            </button>
          </div>
          <?php if (! empty($gdriveConfig['has_webhook'])): ?>
            <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700 cursor-pointer">
              <input type="checkbox" name="purge_after_gdrive" value="1" checked>
              <span>Setelah PDF berhasil masuk Google Drive, otomatis bersihkan baris penerima di database</span>
            </label>
          <?php endif; ?>
        </form>
      </div>
    <?php endif; ?>

    <!-- DAFTAR PENERIMA & DOWNLOAD SERTIFIKAT PDF -->
    <?php if (! empty($recipients)): ?>
      <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
          <div>
            <h2 class="text-lg font-bold text-slate-900">Daftar Penerima Sertifikat (<?= count($recipients) ?> Orang)</h2>
            <?php if ($status === 'generated'): ?>
              <p class="text-xs text-emerald-700 mt-0.5">Ditandatangani digital oleh <?= esc($row['director_name'] ?: $director['name']) ?> pada <?= esc(date('d M Y H:i', strtotime((string) $row['signed_at']))) ?></p>
            <?php endif; ?>
          </div>

          <?php if ($status === 'generated'): ?>
            <div class="flex flex-wrap gap-2">
              <a href="<?= base_url("admin/sertifikat/{$id}/download-all") ?>"
                 class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition">
                Download Semua (1 PDF)
              </a>
              <a href="<?= base_url("admin/sertifikat/{$id}/download-zip") ?>"
                 class="px-3.5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition">
                Download Semua (.ZIP)
              </a>
            </div>
          <?php endif; ?>
        </div>

        <div class="overflow-x-auto">
          <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-b border-slate-200">
              <tr>
                <th class="px-4 py-3">No</th>
                <th class="px-4 py-3">Nama Penerima</th>
                <th class="px-4 py-3">Sebagai / Peran</th>
                <th class="px-4 py-3">No. Sertifikat &amp; Kode QR</th>
                <th class="px-4 py-3 text-right">PDF</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
              <?php foreach ($recipients as $idx => $rec): ?>
                <tr>
                  <td class="px-4 py-3 text-slate-500"><?= $idx + 1 ?></td>
                  <td class="px-4 py-3">
                    <div class="font-semibold text-slate-900"><?= esc($rec['recipient_name']) ?></div>
                    <?php if (! empty($rec['identifier_no'])): ?>
                      <div class="text-xs text-slate-500"><?= esc($rec['identifier_no']) ?></div>
                    <?php endif; ?>
                  </td>
                  <td class="px-4 py-3 text-slate-700"><?= esc($rec['role_label']) ?></td>
                  <td class="px-4 py-3">
                    <?php if ($status === 'generated'): ?>
                      <div class="text-xs font-semibold text-slate-800"><?= esc($rec['certificate_no']) ?></div>
                      <a href="<?= base_url('sertifikat/cek/' . esc($rec['verification_code'])) ?>" target="_blank"
                         class="text-[11px] text-sky-700 hover:underline font-mono">
                        <?= esc($rec['verification_code']) ?> ↗
                      </a>
                    <?php else: ?>
                      <span class="text-xs text-slate-400">Menunggu generate admin</span>
                    <?php endif; ?>
                  </td>
                  <td class="px-4 py-3 text-right">
                    <?php if ($status === 'generated'): ?>
                      <a href="<?= base_url("admin/sertifikat/{$id}/download/" . (int) $rec['id']) ?>"
                         class="inline-flex items-center px-3 py-1.5 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold transition">
                        PDF
                      </a>
                    <?php else: ?>
                      <span class="text-xs text-slate-400">-</span>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    <?php endif; ?>
  </div>

  <!-- Kolom Kanan: Riwayat Revisi & Balasan -->
  <div class="space-y-6">
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
      <h2 class="text-base font-bold text-slate-900 mb-4">Riwayat Review &amp; Balasan Revisi</h2>

      <?php if (empty($revisions)): ?>
        <p class="text-xs text-slate-500">Belum ada aktivitas tercatat.</p>
      <?php else: ?>
        <div class="space-y-4">
          <?php foreach ($revisions as $rev): ?>
            <?php
              $isAdminMsg = in_array($rev['sender_role'], ['admin', 'wadir'], true);
            ?>
            <div class="p-3.5 rounded-xl border <?= $isAdminMsg ? 'bg-slate-50 border-slate-200' : 'bg-amber-50/50 border-amber-200' ?>">
              <div class="flex items-center justify-between gap-2 text-[11px] mb-1">
                <span class="font-bold <?= $isAdminMsg ? 'text-slate-900' : 'text-amber-900' ?>">
                  <?= esc($rev['sender_name'] ?: ($isAdminMsg ? 'Admin' : 'Ormawa')) ?>
                  (<?= esc($isAdminMsg ? 'Admin' : 'Ormawa') ?>)
                </span>
                <span class="text-slate-400"><?= ! empty($rev['created_at']) ? esc(date('d/m H:i', strtotime($rev['created_at']))) : '' ?></span>
              </div>
              <?php if (! empty($rev['section_note'])): ?>
                <div class="text-xs font-semibold text-slate-700 mb-1">Bagian: <?= esc($rev['section_note']) ?></div>
              <?php endif; ?>
              <?php if (! empty($rev['message'])): ?>
                <p class="text-xs text-slate-600 leading-relaxed"><?= nl2br(esc($rev['message'])) ?></p>
              <?php endif; ?>
              <?php if (! empty($rev['attachment_path'])): ?>
                <a href="<?= base_url("admin/sertifikat/{$id}/file/rev?rev_id=" . (int) $rev['id']) ?>"
                   class="inline-block mt-2 text-[11px] font-semibold text-sky-700 hover:underline">
                  ↓ <?= esc($rev['attachment_name'] ?: 'Lampiran') ?>
                </a>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
