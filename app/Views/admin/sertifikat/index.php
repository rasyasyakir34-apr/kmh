<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>

<?php
  $items           = $items ?? [];
  $recipientCounts = $recipientCounts ?? [];
  $isOrmawa        = !empty($isOrmawa);
  $activeStatus    = $activeStatus ?? '';

  $statusMap = [
    'lpj_pending'     => ['Menunggu Review LPJ', 'bg-amber-50 text-amber-800 border-amber-200'],
    'revision_needed' => ['Perlu Revisi LPJ', 'bg-rose-50 text-rose-700 border-rose-200'],
    'lpj_approved'    => ['LPJ ACC (Upload Excel)', 'bg-sky-50 text-sky-700 border-sky-200'],
    'excel_submitted' => ['Siap Generate Admin', 'bg-indigo-50 text-indigo-700 border-indigo-200'],
    'generated'       => ['Sertifikat Terbit', 'bg-emerald-50 text-emerald-700 border-emerald-200'],
  ];
?>

<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
  <div>
    <h1 class="text-2xl font-bold text-slate-900">
      <?= $isOrmawa ? 'Pengajuan Sertifikat Ormawa' : 'Verifikasi LPJ & Generate Sertifikat' ?>
    </h1>
    <p class="text-sm text-slate-500 mt-1">
      <?= $isOrmawa
        ? 'Ajukan LPJ laporan program kerja, pantau revisi admin, unggah Excel daftar nama, dan unduh sertifikat resmi.'
        : 'Tinjau LPJ ormawa (ACC atau beri catatan revisi), lalu generate sertifikat otomatis via Dompdf dengan TTD digital & PIN.' ?>
    </p>
  </div>

  <div class="flex flex-wrap items-center gap-2.5">
    <?php if ($isOrmawa): ?>
      <a href="<?= base_url('admin/sertifikat/create') ?>"
         class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-polsri hover:opacity-95 text-white text-sm font-semibold shadow-sm transition">
        + Ajukan Sertifikat (Upload LPJ)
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

<!-- Filter Tabs -->
<div class="flex flex-wrap gap-2 mb-5">
  <?php
    $tabs = [
      ''                => 'Semua',
      'lpj_pending'     => 'Menunggu Review LPJ',
      'revision_needed' => 'Perlu Revisi',
      'lpj_approved'    => 'LPJ Disetujui',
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
          <th class="px-5 py-3.5">Kegiatan / Program Kerja</th>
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
                Belum ada pengajuan sertifikat. Klik tombol <strong>+ Ajukan Sertifikat (Upload LPJ)</strong> untuk memulai.
              <?php else: ?>
                Belum ada pengajuan sertifikat &amp; LPJ yang masuk dari Ormawa.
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
                <?= $count > 0 ? $count . ' orang' : '-' ?>
              </td>
              <td class="px-5 py-4 text-xs text-slate-500">
                <?= !empty($it['created_at']) ? esc(date('d M Y H:i', strtotime($it['created_at']))) : '-' ?>
              </td>
              <td class="px-5 py-4 text-right">
                <a href="<?= base_url('admin/sertifikat/' . (int) $it['id']) ?>"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold transition">
                  <?= $it['status'] === 'generated' ? 'Lihat & Unduh' : 'Detail / Proses' ?>
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?= $this->endSection() ?>
