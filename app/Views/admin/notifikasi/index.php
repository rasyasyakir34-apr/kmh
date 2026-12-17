<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>

<?php
  $items       = $items ?? [];
  $unreadCount = (int) ($unreadCount ?? 0);
  $filter      = $filter ?? '';

  $typeBadge = [
    'sertifikat_submit'    => ['Pengajuan Baru', 'bg-amber-50 text-amber-800 border-amber-200'],
    'sertifikat_approved'  => ['Proposal/LPJ ACC', 'bg-emerald-50 text-emerald-700 border-emerald-200'],
    'sertifikat_revision'  => ['Perlu Revisi', 'bg-rose-50 text-rose-700 border-rose-200'],
    'sertifikat_reply'     => ['Balasan Revisi', 'bg-sky-50 text-sky-700 border-sky-200'],
    'sertifikat_excel'     => ['Excel Diunggah', 'bg-indigo-50 text-indigo-700 border-indigo-200'],
    'sertifikat_generated' => ['Sertifikat Terbit', 'bg-emerald-50 text-emerald-700 border-emerald-200'],
  ];
?>

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
  <div>
    <h1 class="text-2xl font-bold text-slate-900">Pusat Notifikasi</h1>
    <p class="text-sm text-slate-500 mt-1">
      Pantau pembaruan pengajuan Proposal, LPJ, revisi, upload daftar nama Excel, dan penerbitan sertifikat.
    </p>
  </div>

  <?php if ($unreadCount > 0): ?>
    <form method="post" action="<?= base_url('admin/notifikasi/read-all') ?>">
      <?= csrf_field() ?>
      <button type="submit"
              class="px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold transition shadow-sm">
        ✓ Tandai Semua Dibaca (<?= $unreadCount ?>)
      </button>
    </form>
  <?php endif; ?>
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

<div class="flex flex-wrap gap-2 mb-5">
  <a href="<?= base_url('admin/notifikasi') ?>"
     class="px-3.5 py-2 rounded-xl text-xs font-semibold border transition <?= $filter !== 'unread' ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' ?>">
    Semua Notifikasi
  </a>
  <a href="<?= base_url('admin/notifikasi?filter=unread') ?>"
     class="px-3.5 py-2 rounded-xl text-xs font-semibold border transition <?= $filter === 'unread' ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' ?>">
    Belum Dibaca (<?= $unreadCount ?>)
  </a>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden divide-y divide-slate-100">
  <?php if (empty($items)): ?>
    <div class="p-10 text-center text-slate-500 text-sm">
      <?= $filter === 'unread' ? 'Tidak ada notifikasi yang belum dibaca.' : 'Belum ada notifikasi.' ?>
    </div>
  <?php else: ?>
    <?php foreach ($items as $n): ?>
      <?php
        $isRead = (int) ($n['is_read'] ?? 0) === 1;
        $badge  = $typeBadge[$n['type'] ?? ''] ?? ['Info', 'bg-slate-100 text-slate-700 border-slate-200'];
      ?>
      <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 <?= $isRead ? 'bg-white' : 'bg-sky-50/40' ?>">
        <div class="space-y-1.5 min-w-0">
          <div class="flex flex-wrap items-center gap-2">
            <?php if (! $isRead): ?>
              <span class="w-2 h-2 rounded-full bg-rose-600 shrink-0" title="Belum dibaca"></span>
            <?php endif; ?>
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold border <?= $badge[1] ?>">
              <?= esc($badge[0]) ?>
            </span>
            <span class="text-xs text-slate-400">
              <?= ! empty($n['created_at']) ? esc(date('d M Y H:i', strtotime((string) $n['created_at']))) : '' ?>
            </span>
          </div>

          <h2 class="text-sm sm:text-base font-bold text-slate-900">
            <?= esc($n['title']) ?>
          </h2>
          <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
            <?= esc($n['message']) ?>
          </p>
        </div>

        <div class="flex items-center gap-2 shrink-0">
          <?php if (! empty($n['link'])): ?>
            <a href="<?= base_url('admin/notifikasi/' . (int) $n['id'] . '/open') ?>"
               class="px-3.5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold transition">
              Buka Detail →
            </a>
          <?php endif; ?>
          <?php if (! $isRead): ?>
            <form method="post" action="<?= base_url('admin/notifikasi/' . (int) $n['id'] . '/read') ?>">
              <?= csrf_field() ?>
              <button type="submit"
                      class="px-3 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold transition">
                Tandai Dibaca
              </button>
            </form>
          <?php endif; ?>
        </div>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>

<?= $this->endSection() ?>
