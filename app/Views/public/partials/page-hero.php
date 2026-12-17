<?php
/**
 * Partial: HERO halaman publik (gaya "premium" — senada dengan /prestasi).
 * ---------------------------------------------------------------------------
 * Variabel (semua opsional, punya nilai default):
 *   $heroEyebrow  : label kecil di atas judul (uppercase)
 *   $heroCrumb    : teks breadcrumb halaman aktif (mis. "Pengabdian Masyarakat")
 *   $heroTitle    : judul utama (hitam tebal)
 *   $heroAccent   : lanjutan judul yang diberi warna biru Polsri
 *   $heroIntro    : paragraf pengantar
 *   $heroIcon     : emoji/karakter di kartu dekor kanan (opsional)
 *   $heroStats    : array [ ['value'=>'12','label'=>'Program'], ... ] (opsional)
 *   $heroActions  : array [ ['label'=>'...','url'=>'...','style'=>'primary|ghost'], ... ]
 */
$heroEyebrow = $heroEyebrow ?? 'Polsri · Layanan Kemahasiswaan';
$heroCrumb   = $heroCrumb   ?? '';
$heroTitle   = $heroTitle   ?? 'Informasi';
$heroAccent  = $heroAccent  ?? '';
$heroIntro   = $heroIntro   ?? '';
$heroIcon    = $heroIcon    ?? '';
$heroStats   = $heroStats   ?? [];
$heroActions = $heroActions ?? [];
?>
<section class="relative overflow-hidden bg-[#F8FAFC] border-b border-slate-100">
  <!-- Dekor latar -->
  <div class="hero-blob pointer-events-none absolute w-[560px] h-[560px] rounded-full blur-3xl bg-blue-100/60 -top-40 -right-32" aria-hidden="true"></div>
  <div class="hero-blob pointer-events-none absolute w-[420px] h-[420px] rounded-full blur-3xl bg-indigo-50/70 -bottom-40 -left-32" aria-hidden="true"></div>

  <div class="relative max-w-7xl mx-auto px-4 md:px-6 pt-8 md:pt-12 pb-12 md:pb-16">
    <!-- Breadcrumb -->
    <nav class="mb-8 flex items-center gap-2 text-[10px] font-black uppercase tracking-[0.3em] text-slate-500 overflow-x-auto no-scrollbar whitespace-nowrap"
         aria-label="Breadcrumb">
      <a href="<?= base_url('/') ?>" class="hover:text-[#005BAC] transition">Beranda</a>
      <span aria-hidden="true">/</span>
      <span class="text-[#0F172A]"><?= esc($heroCrumb ?: $heroTitle) ?></span>
    </nav>

    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-10">
      <div class="max-w-3xl space-y-5">
        <?php if ($heroEyebrow): ?>
          <div data-lux-hero style="--lux-delay: 40ms;" class="inline-flex items-center gap-3 px-4 py-2 rounded-full bg-white border border-blue-100 text-[#005BAC] text-[10px] font-black uppercase tracking-[0.3em] shadow-sm">
            <span class="w-1.5 h-1.5 rounded-full bg-[#005BAC] animate-pulse"></span>
            <?= esc($heroEyebrow) ?>
          </div>
        <?php endif; ?>

        <h1 data-lux-hero style="--lux-delay: 120ms;" class="text-3xl sm:text-4xl md:text-5xl font-black text-[#0F172A] leading-[1.05] tracking-tight">
          <?= esc($heroTitle) ?><?php if ($heroAccent !== ''): ?>
            <span class="text-[#005BAC]"><?= esc($heroAccent) ?></span>
          <?php endif; ?>
        </h1>

        <?php if ($heroIntro): ?>
          <p data-lux-hero style="--lux-delay: 200ms;" class="text-base md:text-lg text-slate-600 leading-relaxed max-w-2xl font-medium">
            <?= esc($heroIntro) ?>
          </p>
        <?php endif; ?>

        <?php if (! empty($heroStats)): ?>
          <div data-lux-hero style="--lux-delay: 280ms;" class="flex flex-wrap items-center gap-x-8 gap-y-4 pt-2">
            <?php foreach ($heroStats as $i => $s): ?>
              <?php if ($i > 0): ?><div class="hidden sm:block w-px h-10 bg-slate-200"></div><?php endif; ?>
              <div class="space-y-1">
                <div class="text-2xl md:text-3xl font-black text-[#0F172A]"><?= esc($s['value'] ?? '') ?></div>
                <div class="text-[10px] font-black text-slate-500 uppercase tracking-widest"><?= esc($s['label'] ?? '') ?></div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <?php if (! empty($heroActions)): ?>
          <div class="flex flex-wrap gap-3 pt-2">
            <?php foreach ($heroActions as $a): ?>
              <?php $primary = ($a['style'] ?? 'primary') === 'primary'; ?>
              <a href="<?= esc($a['url'] ?? '#') ?>"
                 class="px-5 py-2.5 rounded-xl text-sm font-bold shadow-soft transition
                        <?= $primary
                            ? 'bg-[#005BAC] text-white hover:bg-[#004D91]'
                            : 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-50' ?>">
                <?= esc($a['label'] ?? '') ?>
              </a>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>
