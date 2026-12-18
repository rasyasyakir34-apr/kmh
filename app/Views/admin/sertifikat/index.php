<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>

<?php
  $items           = $items ?? [];
  $recipientCounts = $recipientCounts ?? [];
  $isOrmawa        = !empty($isOrmawa);
  $activeStatus    = $activeStatus ?? '';
  $sheetLinks      = $sheetLinks ?? [];

  $statusMap = [
    'lpj_pending'     => ['Menunggu Review Proposal/LPJ', 'bg-amber-50 text-amber-800 border-amber-200'],
    'revision_needed' => ['Perlu Revisi', 'bg-rose-50 text-rose-700 border-rose-200'],
    'lpj_approved'    => ['Proposal/LPJ ACC (Upload Excel)', 'bg-sky-50 text-sky-700 border-sky-200'],
    'excel_submitted' => ['Siap Generate Admin', 'bg-indigo-50 text-indigo-700 border-indigo-200'],
    'generated'       => ['Sertifikat Terbit', 'bg-emerald-50 text-emerald-700 border-emerald-200'],
  ];
?>

<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
  <div>
    <h1 class="text-2xl font-bold text-slate-900">
      <?= $isOrmawa ? 'Pengajuan Sertifikat, Proposal & LPJ Ormawa' : 'Verifikasi Proposal, LPJ & Generate Sertifikat' ?>
    </h1>
    <p class="text-sm text-slate-500 mt-1">
      <?= $isOrmawa
        ? 'Ajukan Proposal & LPJ program kerja, pantau revisi & notifikasi admin, unggah hingga 3 Excel daftar nama, dan unduh sertifikat resmi.'
        : 'Tinjau Proposal & LPJ ormawa (ACC atau beri catatan revisi), lalu generate sertifikat otomatis via Dompdf dengan TTD digital & PIN.' ?>
    </p>
  </div>

  <div class="flex flex-wrap items-center gap-2.5">
    <?php if ($isOrmawa): ?>
      <a href="<?= base_url('admin/sertifikat/create') ?>"
         class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-polsri hover:opacity-95 text-white text-sm font-semibold shadow-sm transition">
        + Ajukan Sertifikat (Proposal &amp; LPJ)
      </a>
    <?php else: ?>
      <a href="<?= base_url('admin/sertifikat/settings') ?>"
         class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-800 text-sm font-semibold shadow-sm transition">
        Pengaturan TTD Direktur &amp; PIN
      </a>
    <?php endif; ?>
  </div>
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

<!-- Link 3 Spreadsheet Excel (Google Sheets) - Khusus Akun Ormawa -->
<?php if ($isOrmawa && ! empty($sheetLinks)): ?>
  <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 mb-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-3">
      <div>
        <h2 class="text-sm font-bold text-slate-900">Link Upload &amp; Pengisian 3 Excel Sertifikat (Google Sheets)</h2>
        <p class="text-xs text-slate-500">Buka masing-masing spreadsheet untuk mengisi/mengunggah data Excel, atau unduh sebagai file .xlsx untuk diimpor ke pengajuan sertifikat.</p>
      </div>
      <a href="<?= base_url('admin/sertifikat/template-excel') ?>"
         class="self-start text-xs font-semibold text-sky-700 hover:underline shrink-0">
        ↓ Template Excel Lokal (.xlsx)
      </a>
    </div>

    <div class="grid md:grid-cols-3 gap-3">
      <?php foreach ($sheetLinks as $idx => $sl): ?>
        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 flex flex-col justify-between gap-3">
          <div>
            <div class="text-xs font-bold text-slate-900"><?= esc($sl['label']) ?></div>
            <div class="text-[11px] text-slate-500 mt-0.5"><?= esc($sl['subtitle']) ?></div>
          </div>
          <div class="flex items-center gap-2">
            <a href="<?= esc($sl['edit_url']) ?>" target="_blank" rel="noopener noreferrer"
               class="flex-1 text-center px-3 py-2 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold transition">
              Buka &amp; Upload ↗
            </a>
            <a href="<?= esc($sl['export_xlsx_url']) ?>" target="_blank" rel="noopener noreferrer"
               class="px-3 py-2 rounded-lg bg-white border border-slate-300 hover:bg-slate-100 text-slate-700 text-xs font-semibold transition"
               title="Unduh file .xlsx dari Google Sheets">
              .XLSX
            </a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
<?php endif; ?>

<!-- Filter Tabs -->
<div class="flex flex-wrap gap-2 mb-5">
  <?php
    $tabs = [
      ''                => 'Semua',
      'lpj_pending'     => 'Menunggu Review',
      'revision_needed' => 'Perlu Revisi',
      'lpj_approved'    => 'Proposal/LPJ ACC',
      'excel_submitted' => 'Siap Generate',
      'generated'       => 'Selesai / Terbit',
    ];
  ?>
  <?php foreach ($tabs as $key => $label): ?>
    <a href="<?= base_url('admin/sertifikat') . ($key !== '' ? '?status=' . urlencode($key) : '') ?>"
       class="px-3.5 py-2 rounded-xl text-xs font-semibold border transition
              <?= $activeStatus === $key ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' ?>">
      <?= esc($label) ?>
    </a>
  <?php endforeach; ?>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
  <div class="overflow-x-auto">
    <table class="w-full text-sm text-left">
      <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-b border-slate-200">
        <tr>
          <th class="px-5 py-3.5">Kegiatan / Berkas</th>
          <th class="px-5 py-3.5">Ormawa</th>
          <th class="px-5 py-3.5">Status</th>
          <th class="px-5 py-3.5">Peserta Excel</th>
          <th class="px-5 py-3.5">Tanggal Pengajuan</th>
          <th class="px-5 py-3.5 text-right">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-100">
        <?php if (empty($items)): ?>
          <tr>
            <td colspan="6" class="px-5 py-10 text-center text-slate-500">
              <?php if ($isOrmawa): ?>
                Belum ada pengajuan sertifikat. Klik tombol <strong>+ Ajukan Sertifikat (Proposal &amp; LPJ)</strong> untuk memulai.
              <?php else: ?>
                Belum ada pengajuan sertifikat, Proposal &amp; LPJ yang masuk dari Ormawa.
              <?php endif; ?>
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($items as $it): ?>
            <?php
              $st    = $statusMap[$it['status']] ?? ['Diproses', 'bg-slate-100 text-slate-700 border-slate-200'];
              $count = $recipientCounts[(int) $it['id']] ?? 0;
            ?>
            <tr class="hover:bg-slate-50/70 transition">
              <td class="px-5 py-4">
                <div class="font-semibold text-slate-900"><?= esc($it['program_name']) ?></div>
                <?php if (!empty($it['event_date'])): ?>
                  <div class="text-xs text-slate-500 mt-0.5">Tanggal Acara: <?= esc(date('d M Y', strtotime($it['event_date']))) ?></div>
                <?php endif; ?>
                <div class="flex flex-wrap gap-1.5 mt-1.5">
                  <?php if (!empty($it['proposal_file_path']) || !empty($it['proposal_gdrive_url'])): ?>
                    <span class="px-2 py-0.5 rounded-md bg-sky-50 border border-sky-200 text-sky-800 text-[10px] font-bold">Proposal</span>
                  <?php endif; ?>
                  <?php if (!empty($it['lpj_file_path']) || !empty($it['lpj_gdrive_url'])): ?>
                    <span class="px-2 py-0.5 rounded-md bg-emerald-50 border border-emerald-200 text-emerald-800 text-[10px] font-bold">LPJ</span>
                  <?php endif; ?>
                  <?php if (!empty($it['excel_gdrive_url']) || !empty($it['excel_original_name']) || !empty($it['excel_2_original_name']) || !empty($it['excel_3_original_name'])): ?>
                    <span class="px-2 py-0.5 rounded-md bg-indigo-50 border border-indigo-200 text-indigo-800 text-[10px] font-bold">Excel</span>
                  <?php endif; ?>
                  <?php if (!empty($it['gdrive_cert_url'])): ?>
                    <span class="px-2 py-0.5 rounded-md bg-emerald-600 text-white text-[10px] font-bold">GDrive Sertifikat</span>
                  <?php endif; ?>
                </div>
                <?php if ($it['status'] === 'revision_needed' && !empty($it['revision_section'])): ?>
                  <div class="text-xs text-rose-600 font-medium mt-1">Revisi: <?= esc($it['revision_section']) ?></div>
                <?php endif; ?>
              </td>
              <td class="px-5 py-4">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-700">
                  <?= esc($it['org_type'] ?: 'ORMAWA') ?>
                </span>
                <div class="text-xs font-medium text-slate-700 mt-1"><?= esc($it['org_name'] ?? '-') ?></div>
              </td>
              <td class="px-5 py-4">
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold border <?= $st[1] ?>">
                  <?= esc($st[0]) ?>
                </span>
              </td>
              <td class="px-5 py-4 text-slate-700 font-medium">
                <?= $count > 0 ? number_format($count) . ' orang' : '-' ?>
              </td>
              <td class="px-5 py-4 text-xs text-slate-500">
                <?= !empty($it['created_at']) ? esc(date('d M Y H:i', strtotime($it['created_at']))) : '-' ?>
              </td>
              <td class="px-5 py-4 text-right">
                <div class="inline-flex items-center gap-1.5 justify-end">
                  <?php if (!empty($it['gdrive_cert_url'])): ?>
                    <a href="<?= esc($it['gdrive_cert_url']) ?>" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-1 px-3 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition">
                      GDrive ↗
                    </a>
                  <?php endif; ?>
                  <a href="<?= base_url('admin/sertifikat/' . (int) $it['id']) ?>"
                     class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold transition">
                    <?= $it['status'] === 'generated' ? 'Lihat & Unduh' : 'Detail / Proses' ?>
                  </a>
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
