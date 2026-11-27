<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<section class="max-w-5xl mx-auto px-4 py-10">
  <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-6 md:p-8">
    <p class="text-xs font-semibold tracking-[0.18em] uppercase text-sky-600">
      PROGRAM
    </p>
    <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900 dark:text-white mt-1">
      <?= esc($title ?? 'Program') ?>
    </h1>

    <p class="text-sm text-slate-600 dark:text-slate-300 mt-3">
      Konten detail program ini belum diisi. Silakan lengkapi melalui modul admin atau buat view khusus untuk slug:
      <span class="font-semibold"><?= esc($slug ?? '-') ?></span>.
    </p>

    <div class="mt-6 flex gap-2">
      <a href="<?= base_url('program') ?>"
         class="px-4 py-2 rounded-lg border border-slate-200 dark:border-slate-700 text-sm font-semibold
                hover:bg-slate-50 dark:hover:bg-slate-800 transition">
        Kembali ke Program
      </a>
      <a href="<?= base_url('/') ?>"
         class="px-4 py-2 rounded-lg bg-sky-600 text-white text-sm font-semibold hover:bg-sky-700 transition">
        Beranda
      </a>
    </div>
  </div>
</section>

<?= $this->endSection() ?>
