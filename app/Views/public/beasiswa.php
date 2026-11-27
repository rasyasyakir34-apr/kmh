<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<?php
  $items = $items ?? [];
?>
<?= view('public/partials/list-page', [
      'heroEyebrow' => 'Layanan Mahasiswa',
      'heroCrumb'   => 'Beasiswa',
      'heroTitle'   => 'Beasiswa',
      'heroAccent'  => ' & Bantuan Pendidikan',
      'heroIntro'   => 'Kumpulan informasi beasiswa internal dan eksternal untuk mahasiswa Politeknik Negeri Sriwijaya — mulai dari KIP Kuliah, beasiswa prestasi, hingga program dari mitra industri. Pantau syarat dan jadwal pendaftarannya di sini.',
      'heroStats'   => [
          ['value' => (string) count($items), 'label' => 'Informasi Beasiswa'],
      ],
      'items'       => $items,
      'cardBadge'   => 'Beasiswa',
      'emptyTitle'  => 'Belum ada informasi beasiswa',
      'emptyText'   => 'Saat ini belum ada informasi beasiswa yang dipublikasikan. Silakan kembali lagi nanti.',
    ]) ?>

<?= $this->endSection() ?>
