<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<?php
  $items = $items ?? [];
?>
<?= view('public/partials/list-page', [
      'heroEyebrow' => 'Informasi Kampus',
      'heroCrumb'   => 'Artikel Umum',
      'heroTitle'   => 'Berita &',
      'heroAccent'  => ' Artikel Umum',
      'heroIntro'   => 'Kabar terbaru, pengumuman, dan tulisan seputar kehidupan kampus Politeknik Negeri Sriwijaya — kegiatan mahasiswa, prestasi, hingga informasi layanan kemahasiswaan.',
      'heroStats'   => [
          ['value' => (string) count($items), 'label' => 'Artikel'],
      ],
      'items'       => $items,
      'cardBadge'   => 'Umum',
      'emptyTitle'  => 'Belum ada artikel',
      'emptyText'   => 'Saat ini belum ada artikel umum yang dipublikasikan. Silakan kembali lagi nanti.',
    ]) ?>

<?= $this->endSection() ?>
