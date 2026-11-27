<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>

<div class="max-w-3xl mx-auto px-4 py-6">

  <!-- Header -->
  <div class="flex items-start justify-between gap-3 mb-5">
    <div>
      <h1 class="text-xl md:text-2xl font-extrabold tracking-tight text-slate-900 dark:text-slate-50">
        <?= esc($title) ?>
      </h1>
      <p class="text-sm text-slate-500 dark:text-slate-400">
        <?= $mode === 'create' ? 'Tambah gambar carousel baru untuk halaman beranda.' : 'Perbarui data gambar carousel.' ?>
      </p>
    </div>

    <a href="<?= base_url('admin/carousel') ?>"
       class="inline-flex items-center gap-2 px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700
              bg-white dark:bg-slate-900 hover:bg-slate-50 dark:hover:bg-slate-800 text-sm font-medium transition">
      ← Kembali
    </a>
  </div>

  <!-- Flash / Error -->
  <?php if(session()->getFlashdata('error')): ?>
    <div class="mb-4 p-3 rounded-xl bg-rose-50 text-rose-700 border border-rose-200">
      <?= session()->getFlashdata('error') ?>
    </div>
  <?php endif; ?>

  <!-- Form Card -->
  <form
    action="<?= $mode==='create'
        ? base_url('admin/carousel/store')
        : base_url('admin/carousel/update/'.$row['id']) ?>"
    method="post"
    enctype="multipart/form-data"
    class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl p-5 md:p-6 shadow-soft space-y-5"
  >
    <?= csrf_field() ?>

    <!-- Judul -->
    <div class="space-y-1.5">
      <label for="title" class="text-sm font-semibold text-slate-800 dark:text-slate-100">
        Judul (opsional)
      </label>
      <input
        id="title"
        type="text"
        name="title"
        value="<?= old('title', $row['title'] ?? '') ?>"
        placeholder="Contoh: Penerimaan Beasiswa 2025"
        class="w-full rounded-xl border border-slate-300 dark:border-slate-700 dark:bg-slate-950
               px-3 py-2.5 text-sm outline-none
               focus:ring-2 focus:ring-polsri/30 focus:border-polsri
               transition"
      >
      <p class="text-xs text-slate-500 dark:text-slate-400">
        Jika diisi, judul akan muncul sebagai teks di atas gambar.
      </p>
    </div>

    <!-- Link -->
    <div class="space-y-1.5">
      <label for="link" class="text-sm font-semibold text-slate-800 dark:text-slate-100">
        Link (opsional)
      </label>
      <input
        id="link"
        type="url"
        name="link"
        value="<?= old('link', $row['link'] ?? '') ?>"
        placeholder="https://polsri.ac.id/..."
        class="w-full rounded-xl border border-slate-300 dark:border-slate-700 dark:bg-slate-950
               px-3 py-2.5 text-sm outline-none
               focus:ring-2 focus:ring-polsri/30 focus:border-polsri
               transition"
      >
      <p class="text-xs text-slate-500 dark:text-slate-400">
        Jika diisi, gambar akan bisa diklik menuju link ini.
      </p>
    </div>

    <!-- Row 2 col -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
      <!-- Urutan -->
      <div class="space-y-1.5">
        <label for="sort_order" class="text-sm font-semibold text-slate-800 dark:text-slate-100">
          Urutan
        </label>
        <input
          id="sort_order"
          type="number"
          min="0"
          name="sort_order"
          value="<?= old('sort_order', $row['sort_order'] ?? 0) ?>"
          class="w-full rounded-xl border border-slate-300 dark:border-slate-700 dark:bg-slate-950
                 px-3 py-2.5 text-sm outline-none
                 focus:ring-2 focus:ring-polsri/30 focus:border-polsri
                 transition"
        >
        <p class="text-xs text-slate-500 dark:text-slate-400">
          Angka kecil tampil lebih dulu.
        </p>
      </div>

      <!-- Status -->
      <div class="space-y-1.5">
        <label for="is_active" class="text-sm font-semibold text-slate-800 dark:text-slate-100">
          Status
        </label>
        <select
          id="is_active"
          name="is_active"
          class="w-full rounded-xl border border-slate-300 dark:border-slate-700 dark:bg-slate-950
                 px-3 py-2.5 text-sm outline-none
                 focus:ring-2 focus:ring-polsri/30 focus:border-polsri
                 transition"
        >
          <option value="1" <?= old('is_active', $row['is_active'] ?? 1)==1?'selected':'' ?>>
            Aktif
          </option>
          <option value="0" <?= old('is_active', $row['is_active'] ?? 1)==0?'selected':'' ?>>
            Nonaktif
          </option>
        </select>
        <p class="text-xs text-slate-500 dark:text-slate-400">
          Nonaktif tidak akan tampil di beranda.
        </p>
      </div>
    </div>

    <!-- Upload -->
    <div class="space-y-2">
      <label for="image" class="text-sm font-semibold text-slate-800 dark:text-slate-100">
        Gambar <?= $mode==='edit'?'(kosongkan jika tidak ganti)':'' ?>
      </label>

      <div class="flex items-center gap-3">
        <input
          id="image"
          type="file"
          name="image"
          accept="image/*"
          class="block w-full text-sm text-slate-600 dark:text-slate-300
                 file:mr-3 file:px-4 file:py-2.5 file:rounded-xl
                 file:border-0 file:bg-slate-900 file:text-white
                 file:font-semibold file:shadow-soft file:cursor-pointer
                 hover:file:bg-slate-800
                 transition"
        />
      </div>

      <p class="text-xs text-slate-500 dark:text-slate-400">
        Rekomendasi ukuran: 1200×500 px (max 2MB).
      </p>

      <!-- Preview old image -->
      <?php if($mode==='edit' && !empty($row['image'])): ?>
        <div class="mt-2 rounded-2xl overflow-hidden border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-950">
          <img
            src="<?= base_url($row['image']) ?>"
            alt="Preview carousel"
            class="w-full h-48 md:h-56 object-cover"
          >
        </div>
      <?php endif; ?>
    </div>

    <!-- Actions -->
    <div class="pt-2 flex flex-col sm:flex-row sm:items-center gap-2">
      <button
        class="inline-flex justify-center items-center gap-2 px-5 py-2.5 rounded-xl
               bg-polsri text-white font-semibold shadow-soft
               hover:bg-polsri/90 active:scale-[.99] transition"
      >
        Simpan
      </button>

      <a
        href="<?= base_url('admin/carousel') ?>"
        class="inline-flex justify-center items-center gap-2 px-5 py-2.5 rounded-xl
               border border-slate-200 dark:border-slate-700
               bg-white dark:bg-slate-900 hover:bg-slate-50 dark:hover:bg-slate-800
               font-medium text-slate-700 dark:text-slate-100 transition"
      >
        Batal
      </a>

      <?php if($mode==='edit'): ?>
        <div class="sm:ml-auto text-xs text-slate-500 dark:text-slate-400">
          Terakhir diubah: <?= esc($row['updated_at'] ?? '—') ?>
        </div>
      <?php endif; ?>
    </div>

  </form>
</div>

<?= $this->endSection() ?>
