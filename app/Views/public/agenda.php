<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<?php
  $events = $events ?? [];
?>
<?= view('public/partials/page-hero', [
      'heroEyebrow' => 'Kalender Kampus',
      'heroCrumb'   => 'Agenda & Event',
      'heroTitle'   => 'Agenda &',
      'heroAccent'  => ' Event POLSRI',
      'heroIntro'   => 'Jadwal kegiatan akademik, seminar, perlombaan, dan event kemahasiswaan Politeknik Negeri Sriwijaya. Jangan lewatkan momen pentingnya.',
      'heroStats'   => [
          ['value' => (string) count($events), 'label' => 'Kegiatan'],
      ],
    ]) ?>

<section class="py-12 md:py-16 bg-white">
  <div class="max-w-7xl mx-auto px-4 md:px-6">
    <?php if (! empty($events)): ?>
      <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
        <?php foreach ($events as $event): ?>
          <?php
            $start    = ! empty($event['starts_at']) ? strtotime($event['starts_at']) : null;
            $end      = ! empty($event['ends_at']) ? strtotime($event['ends_at']) : null;
            $sameDay  = $start && $end && date('Y-m-d', $start) === date('Y-m-d', $end);
          ?>
          <article class="pcard group flex flex-col p-3">
            <!-- Kartu tanggal -->
            <div class="relative h-40 overflow-hidden rounded-[22px] bg-gradient-to-br from-[#005BAC] to-[#003D99] text-white flex flex-col items-center justify-center">
              <div class="absolute inset-0 opacity-20">
                <div class="absolute -top-10 -right-10 w-40 h-40 rounded-full bg-white blur-2xl"></div>
              </div>
              <div class="relative text-center">
                <div class="text-5xl font-black leading-none"><?= $start ? date('d', $start) : '—' ?></div>
                <div class="text-xs font-black uppercase tracking-[0.3em] mt-2 text-white/80"><?= $start ? date('M Y', $start) : '' ?></div>
              </div>
            </div>

            <div class="flex flex-col flex-1 px-3 pb-2 pt-5">
              <div class="flex flex-wrap items-center gap-2 text-[10px] font-black uppercase tracking-widest">
                <span class="px-3 py-1 rounded-full bg-polsri-50 text-[#005BAC]"><?= $start ? date('d M Y', $start) : '-' ?></span>
                <?php if (! $sameDay && $end): ?>
                  <span class="text-slate-300">—</span>
                  <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-600"><?= date('d M Y', $end) ?></span>
                <?php endif; ?>
              </div>

              <h2 class="mt-3 text-lg md:text-xl font-black text-[#0F172A] leading-snug line-clamp-2 group-hover:text-[#005BAC] transition-colors">
                <?= esc($event['title'] ?? 'Kegiatan') ?>
              </h2>

              <?php if (! empty($event['location'])): ?>
                <div class="mt-3 flex items-start gap-2 text-sm text-slate-500">
                  <svg class="w-4 h-4 mt-0.5 flex-shrink-0 text-[#005BAC]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                  </svg>
                  <span><?= esc($event['location']) ?></span>
                </div>
              <?php endif; ?>

              <p class="mt-3 text-sm text-slate-500 leading-relaxed line-clamp-3">
                <?= esc($event['summary'] ?? 'Tidak ada deskripsi singkat.') ?>
              </p>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="max-w-xl mx-auto text-center py-16 md:py-20">
        <div class="w-16 h-16 mx-auto mb-6 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center">
          <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6.75 3v2.25M17.25 3v2.253 3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25V6.75a2.25 2.25 0 00-2.25-2.25H6.75A2.25 2.25 0 004.5 6.75v10.5a2.25 2.25 0 002.25 2.25zm.75-12h9v9h-9v-9z"/></svg>
        </div>
        <h3 class="text-2xl font-black text-[#0F172A] mb-3">Belum ada agenda</h3>
        <p class="text-slate-400 leading-relaxed">Saat ini tidak ada kegiatan atau event mendatang yang dijadwalkan. Silakan cek kembali nanti.</p>
      </div>
    <?php endif; ?>
  </div>
</section>

<?= $this->endSection() ?>
