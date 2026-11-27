<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<?php
  $rows = $rows ?? [];
?>
<?= view('public/partials/page-hero', [
      'heroEyebrow' => 'Arsip',
      'heroCrumb'   => 'Arsip Dokumen',
      'heroTitle'   => 'Arsip &',
      'heroAccent'  => ' Unduhan',
      'heroIntro'   => 'Kumpulan dokumen, formulir, panduan, dan berkas resmi layanan kemahasiswaan Politeknik Negeri Sriwijaya yang dapat diunduh secara bebas.',
      'heroStats'   => [
          ['value' => (string) count($rows), 'label' => 'Dokumen'],
      ],
    ]) ?>

<section class="py-12 md:py-16 bg-white">
  <div class="max-w-5xl mx-auto px-4 md:px-6">
    <?php if ($rows): ?>
      <div class="space-y-4">
        <?php foreach ($rows as $r): ?>
          <?php
            $ext   = strtoupper(pathinfo((string) ($r['file_path'] ?? ''), PATHINFO_EXTENSION) ?: 'FILE');
            $size  = number_format(($r['size'] ?? 0) / 1024, 1);
            $date  = ! empty($r['created_at']) ? date('d M Y', strtotime($r['created_at'])) : '';
          ?>
          <a href="<?= base_url('download/' . esc($r['slug'])) ?>"
             class="pcard group flex items-center gap-4 md:gap-5 p-4 md:p-5">
            <div class="shrink-0 w-12 h-12 md:w-14 md:h-14 rounded-2xl bg-polsri-50 text-[#005BAC] flex items-center justify-center text-[11px] md:text-xs font-black">
              <?= esc($ext) ?>
            </div>

            <div class="min-w-0 flex-1">
              <h2 class="font-black text-[#0F172A] leading-snug line-clamp-1 group-hover:text-[#005BAC] transition-colors">
                <?= esc($r['title']) ?>
              </h2>
              <?php if (! empty($r['description'])): ?>
                <p class="mt-1 text-sm text-slate-500 line-clamp-1"><?= esc($r['description']) ?></p>
              <?php endif; ?>
              <div class="mt-1.5 flex items-center gap-2 text-[11px] text-slate-400">
                <span class="inline-flex items-center gap-1"><span class="font-bold text-slate-500"><?= esc($ext) ?></span></span>
                <span aria-hidden="true">•</span>
                <span><?= $size ?> KB</span>
                <?php if ($date): ?>
                  <span aria-hidden="true">•</span>
                  <span><?= esc($date) ?></span>
                <?php endif; ?>
              </div>
            </div>

            <div class="shrink-0 text-[#005BAC]">
              <svg class="w-5 h-5 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
              </svg>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="max-w-xl mx-auto text-center py-16 md:py-20">
        <div class="w-16 h-16 mx-auto mb-6 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center">
          <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
        </div>
        <h3 class="text-2xl font-black text-[#0F172A] mb-3">Belum ada dokumen</h3>
        <p class="text-slate-400 leading-relaxed">Arsip dokumen belum tersedia. Silakan kembali lagi nanti.</p>
      </div>
    <?php endif; ?>
  </div>
</section>

<?= $this->endSection() ?>
