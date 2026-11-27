<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<?php
  $items = $items ?? [];
?>
<?= view('public/partials/list-page', [
      'heroEyebrow' => 'Layanan Mahasiswa',
      'heroCrumb'   => 'Program Kreativitas Mahasiswa',
      'heroTitle'   => 'Program Kreativitas',
      'heroAccent'  => ' Mahasiswa',
      'heroIntro'   => 'Wadah mahasiswa Politeknik Negeri Sriwijaya untuk mengembangkan ide, riset, dan inovasi melalui Program Kreativitas Mahasiswa (PKM) — dari gagasan kewirausahaan, teknologi tepat guna, hingga karya cipta seni dan pengabdian.',
      'heroStats'   => [
          ['value' => (string) count($items), 'label' => 'Program Terpublikasi'],
      ],
      'items'       => $items,
      'cardBadge'   => 'Kreativitas',
      'emptyTitle'  => 'Belum ada program kreativitas',
      'emptyText'   => 'Saat ini belum ada program kreativitas mahasiswa yang dipublikasikan. Silakan kembali lagi nanti.',
    ]) ?>

<?= $this->endSection() ?>
