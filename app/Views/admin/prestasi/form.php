<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>

<?php
  $isEdit = ($mode ?? 'create') === 'edit';
  $row    = $row ?? [];
?>

<div class="max-w-4xl mx-auto px-2 py-5 space-y-5">

  <!-- ====== Header ====== -->
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <div>
      <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">
        <?= esc($title) ?>
      </h1>
      <p class="text-sm text-slate-500 mt-1">
        <?= $isEdit ? 'Perbarui data prestasi yang sudah ada.' : 'Tambah prestasi baru untuk ditampilkan di publik.' ?>
      </p>
    </div>

    <a href="<?= base_url('admin') ?>/prestasi"
       class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl border border-slate-200 bg-white
              text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
      <span class="text-base">←</span> Kembali
    </a>
  </div>

  <!-- ====== Flash Error ====== -->
  <?php if(session()->getFlashdata('error')): ?>
    <div class="p-3.5 rounded-2xl bg-rose-50 text-rose-700 border border-rose-200 text-sm">
      <?= session()->getFlashdata('error') ?>
    </div>
  <?php endif; ?>

  <!-- ====== Form ====== -->
  <form
    action="<?= $isEdit ? '/admin/prestasi/update/'.$row['id'] : '/admin/prestasi/store' ?>"
    method="post"
    enctype="multipart/form-data"
    class="bg-white border border-slate-200 rounded-3xl shadow-soft overflow-hidden"
  >
    <?= csrf_field() ?>

    <!-- ====== Body ====== -->
    <div class="p-5 md:p-7 space-y-6">

      <!-- Section: Info Utama -->
      <div class="space-y-4">
        <div class="flex items-center gap-2">
          <div class="w-8 h-8 rounded-xl bg-polsri/10 text-polsri grid place-items-center font-bold">1</div>
          <h2 class="font-semibold text-slate-900">Informasi Utama</h2>
        </div>

        <!-- Judul -->
        <div class="space-y-1.5">
          <label for="title" class="text-sm font-semibold text-slate-800">
            Judul Prestasi <span class="text-rose-600">*</span>
          </label>
          <input
            id="title"
            type="text"
            name="title"
            required
            value="<?= old('title', $row['title'] ?? '') ?>"
            placeholder="Contoh: Juara 1 PKM Nasional 2025"
            class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm outline-none
                   focus:ring-2 focus:ring-polsri/30 focus:border-polsri transition"
          >
          <p class="text-xs text-slate-500">
            Judul akan menjadi heading utama di halaman publik.
          </p>
        </div>

        <!-- Kategori -->
        <div class="space-y-1.5">
          <label for="category" class="text-sm font-semibold text-slate-800">
            Kategori / Tingkat <span class="text-rose-600">*</span>
          </label>
          <input
            id="category"
            type="text"
            name="category"
            required
            value="<?= old('category', $row['category'] ?? '') ?>"
            placeholder="Contoh: Nasional, Internasional, atau Akademik"
            class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm outline-none
                   focus:ring-2 focus:ring-polsri/30 focus:border-polsri transition"
          >
          <p class="text-xs text-slate-500">
            Digunakan untuk badge kategori di halaman prestasi.
          </p>
        </div>

        <!-- Ringkasan -->
        <div class="space-y-1.5">
          <label for="excerpt" class="text-sm font-semibold text-slate-800">
            Ringkasan (opsional)
          </label>
          <textarea
            id="excerpt"
            name="excerpt"
            rows="3"
            placeholder="Singkatkan isi prestasi (maks 2–3 kalimat)."
            class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm outline-none
                   focus:ring-2 focus:ring-polsri/30 focus:border-polsri transition"
          ><?= old('excerpt', $row['excerpt'] ?? '') ?></textarea>
          <p class="text-xs text-slate-500">
            Ditampilkan sebagai preview di list prestasi.
          </p>
        </div>

        <!-- Deskripsi -->
        <div class="space-y-1.5">
          <label for="content" class="text-sm font-semibold text-slate-800">
            Deskripsi Lengkap
          </label>
          <textarea
            id="content"
            name="content"
            rows="7"
            placeholder="Tuliskan detail prestasi di sini..."
            class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm outline-none
                   focus:ring-2 focus:ring-polsri/30 focus:border-polsri transition"
          ><?= old('content', $row['content'] ?? '') ?></textarea>
          <p class="text-xs text-slate-500">
            Kamu bisa menulis kronologi, tim, penghargaan, dll.
          </p>
        </div>
      </div>

      <div class="h-px bg-slate-100"></div>

      <!-- Section: Pengaturan -->
      <div class="space-y-4">
        <div class="flex items-center gap-2">
          <div class="w-8 h-8 rounded-xl bg-polsri/10 text-polsri grid place-items-center font-bold">2</div>
          <h2 class="font-semibold text-slate-900">Pengaturan Tampil</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <!-- Publish -->
          <div class="space-y-1.5 md:col-span-2">
            <label for="event_date" class="text-sm font-semibold text-slate-800">
              Tanggal Kegiatan / Prestasi <span class="text-rose-600">*</span>
            </label>
            <input
              id="event_date"
              type="date"
              name="event_date"
              required
              value="<?= old(
                'event_date',
                !empty($row['event_date'])
                  ? date('Y-m-d', strtotime($row['event_date']))
                  : ''
              ) ?>"
              class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm outline-none
                     focus:ring-2 focus:ring-polsri/30 focus:border-polsri transition"
            >
            <p class="text-xs text-slate-500">
              Tanggal saat prestasi diraih atau kegiatan berlangsung.
            </p>
          </div>

          <!-- Urutan -->
          <div class="space-y-1.5">
            <label for="sort_order" class="text-sm font-semibold text-slate-800">
              Urutan
            </label>
            <input
              id="sort_order"
              type="number"
              name="sort_order"
              min="0"
              value="<?= old('sort_order', $row['sort_order'] ?? 0) ?>"
              class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm outline-none
                     focus:ring-2 focus:ring-polsri/30 focus:border-polsri transition"
            >
            <p class="text-xs text-slate-500">
              Angka kecil tampil lebih dulu.
            </p>
          </div>

          <!-- Status -->
          <div class="space-y-1.5 md:col-span-3">
            <label for="is_published" class="text-sm font-semibold text-slate-800">
              Status Publikasi
            </label>
            <select
              id="is_published"
              name="is_published"
              class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm outline-none
                     focus:ring-2 focus:ring-polsri/30 focus:border-polsri transition"
            >
              <option value="1" <?= old('is_published', $row['is_published'] ?? 1)==1?'selected':'' ?>>Publikasikan</option>
              <option value="0" <?= old('is_published', $row['is_published'] ?? 1)==0?'selected':'' ?>>Draft (Sembunyikan)</option>
            </select>
            <p class="text-xs text-slate-500">
              Jika Draft, prestasi tidak akan muncul di halaman publik.
            </p>
          </div>
        </div>
      </div>

      <div class="h-px bg-slate-100"></div>

      <!-- Section: Cover -->
      <div class="space-y-4">
        <div class="flex items-center gap-2">
          <div class="w-8 h-8 rounded-xl bg-polsri/10 text-polsri grid place-items-center font-bold">3</div>
          <h2 class="font-semibold text-slate-900">Cover Prestasi</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-5 gap-4 items-start">
          <!-- Upload -->
          <div class="md:col-span-3 space-y-2">
            <label for="cover_image" class="text-sm font-semibold text-slate-800">
              Upload Cover (opsional)
              <?= $isEdit ? '<span class="text-xs font-medium text-slate-500">(kosongkan jika tidak ganti)</span>' : '' ?>
            </label>

            <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-4">
              <input
                id="cover_image"
                type="file"
                name="cover_image"
                accept="image/*"
                class="block w-full text-sm text-slate-700
                       file:mr-3 file:px-4 file:py-2.5 file:rounded-xl
                       file:border-0 file:bg-slate-900 file:text-white
                       file:font-semibold file:shadow-soft file:cursor-pointer
                       hover:file:bg-slate-800 transition"
              >
              <p class="text-xs text-slate-500 mt-2">
                Rekomendasi ukuran 1200×630 px, max 2MB.
              </p>
            </div>
          </div>

          <!-- Preview -->
          <div class="md:col-span-2">
            <?php if($isEdit && !empty($row['cover_image'])): ?>
              <div class="rounded-2xl overflow-hidden border border-slate-200 bg-white">
                <img
                  src="<?= base_url($row['cover_image']) ?>"
                  alt="Preview cover"
                  class="w-full h-44 object-cover"
                >
              </div>
              <p class="text-[11px] text-slate-500 mt-2">
                Cover saat ini
              </p>
            <?php else: ?>
              <div class="rounded-2xl border border-slate-200 bg-slate-50 h-44 grid place-items-center text-xs text-slate-400">
                Belum ada cover
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>

    </div>

    <!-- ====== Footer Actions ====== -->
    <div class="px-5 md:px-7 py-4 bg-slate-50 border-t border-slate-100 flex flex-col sm:flex-row gap-2 sm:items-center">
      <button
        class="inline-flex justify-center items-center gap-2 px-5 py-2.5 rounded-xl
               bg-polsri text-white font-semibold shadow-soft hover:bg-polsri-700
               active:scale-[.99] transition"
      >
        Simpan Prestasi
      </button>

      <a
        href="<?= base_url('admin') ?>/prestasi"
        class="inline-flex justify-center items-center gap-2 px-5 py-2.5 rounded-xl
               border border-slate-200 bg-white font-semibold text-slate-700
               hover:bg-slate-100 transition"
      >
        Batal
      </a>

      <?php if($isEdit): ?>
        <div class="sm:ml-auto text-xs text-slate-500">
          Terakhir diubah: <?= esc($row['updated_at'] ?? '—') ?>
        </div>
      <?php endif; ?>
    </div>

  </form>

</div>

<?= $this->endSection() ?>
