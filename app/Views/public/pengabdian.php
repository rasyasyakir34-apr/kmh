<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<?php
  $items = $items ?? [];
?>
<?= view('public/partials/list-page', [
      'heroEyebrow' => 'Layanan Mahasiswa',
      'heroCrumb'   => 'Pengabdian Masyarakat',
      'heroTitle'   => 'Pengabdian',
      'heroAccent'  => ' Masyarakat',
      'heroIntro'   => 'Wujud nyata kontribusi mahasiswa dan dosen Politeknik Negeri Sriwijaya bagi masyarakat — mulai dari penyuluhan, pelatihan keterampilan, pendampingan UMKM, hingga pembinaan desa binaan.',
      'heroStats'   => [
          ['value' => (string) count($items), 'label' => 'Kegiatan Terpublikasi'],
      ],
      'items'       => $items,
      'cardBadge'   => 'Pengabdian',
      'emptyTitle'  => 'Belum ada kegiatan pengabdian',
      'emptyText'   => 'Saat ini belum ada kegiatan pengabdian masyarakat yang dipublikasikan. Silakan kembali lagi nanti.',
    ]) ?>

<?= $this->endSection() ?>
