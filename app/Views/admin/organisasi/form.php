<?php
// =============================
// Auto-detect layout (admin/public)
// =============================
$layout = 'layout/main';
$candidates = [
  APPPATH.'Views/admin/layout/main.php' => 'admin/layout/main',
  APPPATH.'Views/layouts/admin.php'     => 'layouts/admin',
  APPPATH.'Views/layout/admin.php'      => 'layout/admin',
  APPPATH.'Views/layout/main.php'       => 'layout/main',
];
foreach ($candidates as $file => $viewName) {
  if (is_file($file)) { $layout = $viewName; break; }
}

if (!function_exists('fval_org')) {
  function fval_org(string $key, $fallback = '') {
    $v = old($key);
    return $v !== null ? $v : $fallback;
  }
}
?>

<?= $this->extend($layout) ?>
<?= $this->section('content') ?>

<?php
  $title = $title ?? 'Form Organisasi';
  $row   = $row ?? null;

  $isEdit = is_array($row) && !empty($row['id']);
  $id     = $isEdit ? (int)$row['id'] : 0;

  $errors = session()->getFlashdata('errors');
?>

<section class="py-6">
  <div class="max-w-5xl mx-auto px-4 md:px-8">

    <!-- Header -->
    <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
      <div>
        <p class="text-xs font-semibold tracking-[0.18em] uppercase text-sky-600">
          Admin Panel
        </p>
        <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900 dark:text-slate-100">
          <?= esc($title) ?>
        </h1>
        <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">
          <?= $isEdit ? 'Perbarui data organisasi.' : 'Tambahkan organisasi baru.' ?>
        </p>
      </div>

      <div class="flex gap-2">
        <a href="<?= base_url('admin/organisasi') ?>"
           class="inline-flex items-center gap-2 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 px-4 py-2 text-sm font-semibold text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800 transition">
          ← Kembali
        </a>
      </div>
    </div>

    <!-- Errors -->
    <?php if (is_array($errors) && !empty($errors)): ?>
      <div class="mt-5 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800 dark:border-rose-900/40 dark:bg-rose-950/40 dark:text-rose-200">
        <div class="font-semibold mb-1">Terjadi kesalahan:</div>
        <ul class="list-disc pl-5 space-y-0.5">
          <?php foreach ($errors as $e): ?>
            <li><?= esc($e) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <!-- Form -->
    <div class="mt-6 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5 shadow-sm">
      <form method="POST"
            action="<?= $isEdit ? base_url('admin/organisasi/'.$id.'/update') : base_url('admin/organisasi/store') ?>"
            enctype="multipart/form-data"
            class="space-y-5">
        <?= csrf_field() ?>

        <div class="grid md:grid-cols-2 gap-4">
          <!-- Type -->
          <div>
            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1">
              Tipe / Kategori
            </label>
            <?php $typeVal = fval_org('type', $row['type'] ?? 'UKM'); ?>
            <select name="type"
                    class="w-full rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 px-3 py-2 text-sm text-slate-900 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-sky-500">
              <?php foreach (['MPM','BEM','UKM','HMJ','KOMUNITAS','LAINNYA'] as $opt): ?>
                <option value="<?= esc($opt) ?>" <?= $typeVal === $opt ? 'selected' : '' ?>>
                  <?= esc($opt) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <!-- Status -->
          <div class="flex items-end">
            <?php
              $activeVal = fval_org('is_active', $row['is_active'] ?? 1);
              $checked = ((string)$activeVal === '1' || (int)$activeVal === 1);
            ?>
            <label class="inline-flex items-center gap-3 rounded-xl border border-slate-200 dark:border-slate-800 px-3 py-2 w-full bg-slate-50 dark:bg-slate-950/30">
              <input type="hidden" name="is_active" value="0">
              <input type="checkbox" name="is_active" value="1" <?= $checked ? 'checked' : '' ?>
                     class="h-4 w-4 rounded border-slate-300 text-sky-600 focus:ring-sky-500">
              <div>
                <div class="text-sm font-semibold text-slate-900 dark:text-slate-100">Aktifkan tampil publik</div>
                <div class="text-xs text-slate-600 dark:text-slate-300">Jika nonaktif, tidak muncul di halaman /organisasi</div>
              </div>
            </label>
          </div>

          <!-- Name -->
          <div>
            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1">
              Nama Organisasi
            </label>
            <input type="text" name="name"
                   value="<?= esc(fval_org('name', $row['name'] ?? '')) ?>"
                   placeholder="contoh: BEM POLSRI"
                   class="w-full rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 px-3 py-2 text-sm text-slate-900 dark:text-slate-100 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500">
          </div>

          <!-- Slug -->
          <div>
            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1">
              Slug (URL)
            </label>
            <input type="text" name="slug"
                   value="<?= esc(fval_org('slug', $row['slug'] ?? '')) ?>"
                   placeholder="contoh: bem (boleh kosong, auto dari nama)"
                   class="w-full rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 px-3 py-2 text-sm text-slate-900 dark:text-slate-100 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500">
            <p class="mt-1 text-xs text-slate-500 dark:text-slate-300">
              Contoh URL publik: <code class="px-1 py-0.5 rounded bg-slate-100 dark:bg-slate-800">/organisasi/slug</code>
            </p>
          </div>

          <!-- Sort order -->
          <div>
            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1">
              Urutan (sort_order)
            </label>
            <input type="number" name="sort_order"
                   value="<?= esc((string)fval_org('sort_order', $row['sort_order'] ?? 0)) ?>"
                   class="w-full rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 px-3 py-2 text-sm text-slate-900 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-sky-500">
            <p class="mt-1 text-xs text-slate-500 dark:text-slate-300">
              Semakin kecil, semakin dulu tampil.
            </p>
          </div>

          <!-- Instagram -->
          <div>
            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1">
              Instagram (opsional)
            </label>
            <input type="text" name="instagram"
                   value="<?= esc(fval_org('instagram', $row['instagram'] ?? '')) ?>"
                   placeholder="contoh: bem.polsri"
                   class="w-full rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 px-3 py-2 text-sm text-slate-900 dark:text-slate-100 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500">
          </div>

          <!-- Website -->
          <div class="md:col-span-2">
            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1">
              Website (opsional)
            </label>
            <input type="text" name="website"
                   value="<?= esc(fval_org('website', $row['website'] ?? '')) ?>"
                   placeholder="contoh: https://..."
                   class="w-full rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 px-3 py-2 text-sm text-slate-900 dark:text-slate-100 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500">
          </div>

          <!-- Logo -->
          <div class="md:col-span-2">
            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1">
              Logo Organisasi (opsional)
            </label>
            <div class="flex items-center gap-4">
              <?php if ($isEdit && !empty($row['logo'])): ?>
                <img src="<?= esc(base_url($row['logo'])) ?>" alt="Logo"
                     class="h-16 w-16 rounded-xl object-contain border border-slate-200 dark:border-slate-800 bg-white p-1">
              <?php else: ?>
                <div class="h-16 w-16 rounded-xl border border-dashed border-slate-300 dark:border-slate-700 grid place-items-center text-[10px] text-slate-400">
                  No logo
                </div>
              <?php endif; ?>
              <div class="flex-1">
                <input type="file" name="logo" accept="image/png,image/jpeg,image/webp"
                       class="w-full text-sm text-slate-500 dark:text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-sky-50 file:text-sky-700 hover:file:bg-sky-100 transition-all border border-slate-200 dark:border-slate-800 rounded-xl bg-slate-50 dark:bg-slate-950/30">
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-300">
                  PNG/JPG/WEBP, maksimal 2MB.<?= $isEdit && !empty($row['logo']) ? ' Biarkan kosong jika tidak ingin mengubah logo.' : '' ?>
                </p>
              </div>
            </div>
          </div>
        </div>

        <!-- Description -->
        <div>
          <label class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1">
            Deskripsi Singkat
          </label>
          <textarea name="description" rows="3"
                    class="w-full rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 px-3 py-2 text-sm text-slate-900 dark:text-slate-100 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500"
                    placeholder="Ringkas 1-2 kalimat..."><?= esc(fval_org('description', $row['description'] ?? '')) ?></textarea>
        </div>

        <!-- Vision & Mission -->
        <!-- <div class="grid md:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1">
              Visi (opsional)
            </label>
            <textarea name="vision" rows="4"
                      class="w-full rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 px-3 py-2 text-sm text-slate-900 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-sky-500"><?= esc(fval_org('vision', $row['vision'] ?? '')) ?></textarea>
          </div> -->

          <!-- <div>
            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1">
              Misi (opsional)
            </label>
            <textarea name="mission" rows="4"
                      class="w-full rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 px-3 py-2 text-sm text-slate-900 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-sky-500"><?= esc(fval_org('mission', $row['mission'] ?? '')) ?></textarea>
          </div>
        </div> -->

        <!-- Actions -->
        <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3 pt-2">
          <a href="<?= base_url('admin/organisasi') ?>"
             class="inline-flex justify-center rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 px-4 py-2 text-sm font-semibold text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800 transition">
            Batal
          </a>

          <button type="submit"
                  class="inline-flex justify-center rounded-xl bg-sky-600 px-5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-sky-700 transition">
            <?= $isEdit ? 'Update' : 'Simpan' ?>
          </button>
        </div>

      </form>
    </div>

    <?php if ($isEdit && !empty($row['slug'])): ?>
      <div class="mt-4 text-sm text-slate-600 dark:text-slate-300">
        Link publik: <a class="font-semibold text-sky-600 hover:text-sky-700 dark:text-sky-300 dark:hover:text-sky-200"
                        href="<?= base_url('organisasi/'.$row['slug']) ?>" target="_blank">
          <?= esc('/organisasi/'.$row['slug']) ?> ↗
        </a>
      </div>
    <?php endif; ?>

  </div>
</section>

<?= $this->endSection() ?>
