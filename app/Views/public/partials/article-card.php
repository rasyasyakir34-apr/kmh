<?php
/**
 * Partial: KARTU ARTIKEL (gaya premium).
 * ---------------------------------------------------------------------------
 * Variabel:
 *   $item   : array baris post (title, slug, excerpt, cover_image, published_at, category_name)
 *   $cardBadge : label kategori (opsional; default dari category_name)
 *   $cardIcon  : emoji fallback bila tanpa gambar (opsional)
 *   $cardBase  : prefix URL detail (default 'post')
 */
$item      = $item ?? [];
$cardBadge = $cardBadge ?? ($item['category_name'] ?? 'Artikel');
$cardBase  = $cardBase  ?? 'post';

$slug  = $item['slug'] ?? $item['id'] ?? '';
$href  = $slug !== '' ? base_url($cardBase . '/' . $slug) : '#';
$cover = ! empty($item['cover_image']) ? asset_url($item['cover_image']) : null;
$date  = ! empty($item['published_at']) ? date('d M Y', strtotime($item['published_at'])) : '';
$title = $item['title'] ?? 'Tanpa judul';
?>
<article class="pcard group flex flex-col p-3">
  <a href="<?= esc($href) ?>" class="relative block h-52 md:h-56 overflow-hidden rounded-[22px] bg-slate-100">
    <?php if ($cover): ?>
      <img src="<?= esc($cover) ?>" alt="<?= esc($title) ?>" loading="lazy"
           class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-[1200ms]">
    <?php else: ?>
      <div class="w-full h-full flex flex-col items-center justify-center bg-slate-100 text-slate-400">
        <svg class="w-12 h-12 text-slate-300 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
      </div>
    <?php endif; ?>

    <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-black/5 to-transparent"></div>

    <span class="absolute top-4 left-4 max-w-[80%] truncate px-3.5 py-1.5 rounded-full bg-[#005BAC] text-white text-[10px] font-black uppercase tracking-widest shadow-lg">
      <?= esc($cardBadge) ?>
    </span>
  </a>

  <div class="flex flex-col flex-1 px-3 pb-2 pt-5">
    <div class="flex items-center gap-2 text-[10px] font-black text-slate-400 uppercase tracking-widest">
      <span class="truncate max-w-[9rem] text-[#005BAC] font-bold"><?= esc($cardBadge) ?></span>
      <?php if ($date): ?>
        <span aria-hidden="true">•</span>
        <span><?= esc($date) ?></span>
      <?php endif; ?>
    </div>

    <h2 class="mt-3 text-lg md:text-xl font-black text-[#0F172A] leading-snug line-clamp-2 group-hover:text-[#005BAC] transition-colors">
      <a href="<?= esc($href) ?>"><?= esc($title) ?></a>
    </h2>

    <?php if (! empty($item['excerpt'])): ?>
      <p class="mt-3 text-sm text-slate-500 leading-relaxed line-clamp-3">
        <?= esc($item['excerpt']) ?>
      </p>
    <?php endif; ?>

    <div class="mt-auto pt-5">
      <a href="<?= esc($href) ?>"
         class="inline-flex items-center gap-2 text-[#0F172A] font-black text-xs group/btn hover:text-[#005BAC] transition-colors">
        BACA SELENGKAPNYA
        <svg class="w-4 h-4 text-[#005BAC] transform group-hover/btn:translate-x-1.5 transition-transform"
             fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
        </svg>
      </a>
    </div>
  </div>
</article>
