<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<?php $ext = strtolower(pathinfo((string)($row['file_path'] ?? ''), PATHINFO_EXTENSION)); ?>

<div class="max-w-5xl mx-auto px-4 py-8 sm:py-12 space-y-6">
  <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-slate-500">
    <a href="<?= base_url('/') ?>" class="hover:text-[#005BAC] transition">Beranda</a>
    <span aria-hidden="true">/</span>
    <a href="<?= base_url('download') ?>" class="hover:text-[#005BAC] transition">Arsip &amp; Unduhan</a>
    <span aria-hidden="true">/</span>
    <span class="text-slate-900 truncate"><?= esc($row['title']) ?></span>
  </nav>

  <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div class="space-y-1">
      <h1 class="text-2xl font-black text-[#0F172A]"><?= esc($row['title']) ?></h1>
      <?php if (! empty($row['description'])): ?>
        <p class="text-sm text-slate-600"><?= esc($row['description']) ?></p>
      <?php endif; ?>
    </div>

    <a href="<?= base_url('download/file/' . esc($row['slug'])) ?>" target="_blank" rel="noopener noreferrer"
       class="shrink-0 px-5 py-2.5 rounded-xl bg-[#005BAC] text-white shadow-sm hover:bg-[#004D91] transition text-xs font-bold inline-flex items-center gap-2">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
      <span>Download / Buka<?= $ext ? ' ' . esc(strtoupper($ext)) : '' ?></span>
    </a>
  </div>

  <?php if ($ext === 'pdf'): ?>
    <!-- Preview PDF -->
    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
      <iframe
        src="<?= base_url('download/file/' . esc($row['slug'])) ?>"
        class="w-full h-[80vh]"
        title="Preview PDF"></iframe>
    </div>
  <?php else: ?>
    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-6">
      <p class="text-sm text-slate-600">
        Dokumen berformat <span class="font-semibold">.<?= esc($ext ?: 'dokumen') ?></span> tidak dapat dipratinjau
        di peramban. Silakan klik tombol <span class="font-semibold">Download / Buka</span> di atas.
      </p>
    </div>
  <?php endif; ?>
</div>

<?= $this->endSection() ?>
