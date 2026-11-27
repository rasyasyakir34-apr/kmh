<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<?php $ext = strtolower(pathinfo((string)($row['file_path'] ?? ''), PATHINFO_EXTENSION)); ?>

<div class="max-w-5xl mx-auto px-4 py-8 space-y-4">
  <div class="flex items-center justify-between gap-3 flex-wrap">
    <div>
      <h1 class="text-2xl font-semibold"><?= esc($row['title']) ?></h1>
      <?php if($row['description']): ?>
        <p class="text-slate-600 mt-1"><?= esc($row['description']) ?></p>
      <?php endif; ?>
    </div>

    <a href="<?= base_url('download/file/' . esc($row['slug'])) ?>" target="_blank"
       class="px-4 py-2 rounded-xl bg-polsri text-white shadow-soft hover:bg-polsri-700 transition text-sm inline-flex items-center gap-2">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
      <span>Download / Buka<?= $ext ? ' ' . esc(strtoupper($ext)) : '' ?></span>
    </a>
  </div>

  <?php if ($ext === 'pdf'): ?>
    <!-- Preview PDF -->
    <div class="bg-white rounded-2xl shadow-soft ring-1 ring-slate-100 overflow-hidden">
      <iframe
        src="<?= base_url('download/file/' . esc($row['slug'])) ?>"
        class="w-full h-[80vh]"
        title="Preview PDF"></iframe>
    </div>
  <?php else: ?>
    <div class="bg-white rounded-2xl shadow-soft ring-1 ring-slate-100 p-6">
      <p class="text-sm text-slate-600">
        Dokumen berformat <span class="font-semibold">.<?= esc($ext ?: 'dokumen') ?></span> tidak dapat dipratinjau
        di peramban. Silakan klik tombol <span class="font-semibold">Download / Buka</span> di atas.
      </p>
    </div>
  <?php endif; ?>
</div>

<?= $this->endSection() ?>
