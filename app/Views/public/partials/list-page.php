<?php
/**
 * Partial: HALAMAN DAFTAR ARTIKEL (hero + grid kartu + empty state).
 * Dipakai oleh: beasiswa, kreativitas, pengabdian, umum.
 *
 * CATATAN CI4 4.6+: data ke partial dikirim lewat helper view() (bukan
 * $this->include($view, $data) yang argumen datanya sudah tidak dipakai).
 * ---------------------------------------------------------------------------
 * Variabel: lihat partials/page-hero.php + di bawah ini
 *   $items      : array baris post
 *   $cardBadge  : label kategori pada kartu
 *   $cardIcon   : emoji fallback gambar
 *   $emptyTitle, $emptyText, $emptyIcon
 */
$items      = $items ?? [];
$cardBadge  = $cardBadge ?? ($heroTitle ?? 'Artikel');
$emptyTitle = $emptyTitle ?? 'Belum ada konten';
$emptyText  = $emptyText ?? 'Konten untuk kategori ini belum tersedia. Silakan cek kembali nanti.';
?>

<?= view('public/partials/page-hero', [
      'heroEyebrow' => $heroEyebrow ?? 'Polsri · Layanan Kemahasiswaan',
      'heroCrumb'   => $heroCrumb ?? '',
      'heroTitle'   => $heroTitle ?? 'Informasi',
      'heroAccent'  => $heroAccent ?? '',
      'heroIntro'   => $heroIntro ?? '',
      'heroStats'   => $heroStats ?? [],
      'heroActions' => $heroActions ?? [],
    ]) ?>

<section class="py-12 md:py-16 bg-white">
  <div class="max-w-7xl mx-auto px-4 md:px-6">
    <?php if (empty($items)): ?>
      <div class="max-w-xl mx-auto text-center py-16 md:py-20">
        <div class="w-16 h-16 mx-auto mb-6 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center">
          <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
        </div>
        <h2 class="text-2xl font-black text-[#0F172A] mb-3"><?= esc($emptyTitle) ?></h2>
        <p class="text-slate-600 leading-relaxed"><?= esc($emptyText) ?></p>
        <a href="<?= base_url('/') ?>"
           class="inline-flex items-center gap-2 min-h-[44px] mt-8 px-5 py-2.5 rounded-xl bg-[#005BAC] text-white text-sm font-bold shadow-soft hover:bg-[#004D91] transition">
          Kembali ke Beranda
        </a>
      </div>
    <?php else: ?>
      <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
        <?php foreach ($items as $item): ?>
          <?= view('public/partials/article-card', [
                'item'      => $item,
                'cardBadge' => $cardBadge,
              ]) ?>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
