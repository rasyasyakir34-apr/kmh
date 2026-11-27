<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<?php
  $title = $title ?? 'Himpunan Mahasiswa';
  $slug  = $slug ?? '';
?>

<section class="py-10 md:py-14">
  <div class="max-w-5xl mx-auto px-4 md:px-8">
    <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 p-6 md:p-8 shadow-sm">
      <p class="text-xs font-semibold tracking-[0.18em] uppercase text-sky-600">
        Himpunan Mahasiswa
      </p>
      <h1 class="mt-1 text-2xl md:text-3xl font-extrabold text-slate-900 dark:text-slate-100">
        <?= esc($title) ?>
      </h1>
      <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">
        Profil HMJ untuk jurusan terkait. Konten dapat dikembangkan dari modul admin.
      </p>

      <div class="mt-5 flex gap-2">
        <a href="<?= base_url('organisasi') ?>"
           class="px-4 py-2 rounded-xl border border-slate-200 dark:border-slate-700 text-sm font-semibold
                  hover:bg-slate-50 dark:hover:bg-slate-800 transition">
          ← Kembali
        </a>
      </div>
    </div>
  </div>
</section>

<?= $this->endSection() ?>
