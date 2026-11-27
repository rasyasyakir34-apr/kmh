<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>

<section class="max-w-4xl mx-auto px-4 py-8">

  <div class="flex items-center justify-between mb-6">
    <div>
      <h1 class="text-2xl font-bold">Pengaturan Portal</h1>
      <p class="text-sm text-slate-500 mt-1">Kelola identitas, kontak, dan informasi portal.</p>
    </div>
  </div>

  <?php if (session()->getFlashdata('success')): ?>
    <div class="mb-4 p-3 rounded-xl bg-green-50 text-green-800 text-sm border border-green-200">
      <?= esc(session()->getFlashdata('success')) ?>
    </div>
  <?php endif; ?>

  <?php if (session()->getFlashdata('errors')): ?>
    <div class="mb-4 p-3 rounded-xl bg-red-50 text-red-800 text-sm border border-red-200">
      <?php foreach ((array)session()->getFlashdata('errors') as $e): ?>
        <div>• <?= esc($e) ?></div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <form action="<?= base_url('admin/settings') ?>" method="post" class="space-y-6">
    <?= csrf_field() ?>

    <!-- ── Identitas Portal ─────────────────────────────────── -->
    <div class="bg-white rounded-2xl shadow ring-1 ring-slate-100 p-6">
      <h2 class="text-lg font-semibold mb-4">Identitas Portal</h2>

      <div class="grid md:grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium mb-1">
            Nama Portal <span class="text-red-500">*</span>
          </label>
          <input type="text" name="site_name"
                 value="<?= esc(old('site_name', is_array($siteName) ? implode('', $siteName) : $siteName)) ?>"
                 class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300"
                 placeholder="POLSRI Blog" required>
        </div>

        <div>
          <label class="block text-sm font-medium mb-1">Tagline / Slogan</label>
          <input type="text" name="site_tagline"
                 value="<?= esc(old('site_tagline', is_array($siteTagline) ? implode('', $siteTagline) : $siteTagline)) ?>"
                 class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300"
                 placeholder="Portal Informasi Mahasiswa Polsri">
        </div>

        <div class="md:col-span-2">
          <label class="block text-sm font-medium mb-1">Email Kontak Resmi</label>
          <input type="email" name="contact_email"
                 value="<?= esc(old('contact_email', is_array($contactEmail) ? implode('', $contactEmail) : $contactEmail)) ?>"
                 class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300"
                 placeholder="info@polsri.ac.id">
        </div>
      </div>
    </div>

    <!-- ── Meta SEO ──────────────────────────────────────────── -->
    <div class="bg-white rounded-2xl shadow ring-1 ring-slate-100 p-6">
      <h2 class="text-lg font-semibold mb-4">Meta SEO</h2>

      <div class="space-y-4">
        <div>
          <label class="block text-sm font-medium mb-1">Meta Description</label>
          <textarea name="meta_description" rows="3"
                    class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300"
                    placeholder="Deskripsi singkat portal untuk mesin pencari (max 160 karakter)..."
                    maxlength="300"><?= esc(old('meta_description', $meta['description'] ?? '')) ?></textarea>
        </div>
        <div>
          <label class="block text-sm font-medium mb-1">Meta Keywords</label>
          <input type="text" name="meta_keywords"
                 value="<?= esc(old('meta_keywords', $meta['keywords'] ?? '')) ?>"
                 class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300"
                 placeholder="polsri, mahasiswa, beasiswa, prestasi">
        </div>
      </div>
    </div>

    <!-- ── Social Media ──────────────────────────────────────── -->
    <div class="bg-white rounded-2xl shadow ring-1 ring-slate-100 p-6">
      <h2 class="text-lg font-semibold mb-4">Social Media</h2>

      <div class="grid md:grid-cols-3 gap-4">
        <div>
          <label class="block text-sm font-medium mb-1">Instagram</label>
          <input type="url" name="instagram"
                 value="<?= esc(old('instagram', $socialMedia['instagram'] ?? '')) ?>"
                 class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300"
                 placeholder="https://instagram.com/polsri">
        </div>
        <div>
          <label class="block text-sm font-medium mb-1">YouTube</label>
          <input type="url" name="youtube"
                 value="<?= esc(old('youtube', $socialMedia['youtube'] ?? '')) ?>"
                 class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300"
                 placeholder="https://youtube.com/@polsri">
        </div>
        <div>
          <label class="block text-sm font-medium mb-1">Facebook</label>
          <input type="url" name="facebook"
                 value="<?= esc(old('facebook', $socialMedia['facebook'] ?? '')) ?>"
                 class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300"
                 placeholder="https://facebook.com/polsri">
        </div>
      </div>
    </div>

    <!-- ── Maintenance Mode ──────────────────────────────────── -->
    <div class="bg-white rounded-2xl shadow ring-1 ring-slate-100 p-6">
      <h2 class="text-lg font-semibold mb-4">Mode Pemeliharaan</h2>
      <div class="flex items-center gap-3">
        <input type="checkbox" name="maintenance_mode" value="1" id="maintenance_mode"
               <?= ((int)($maintenance ?? 0) === 1) ? 'checked' : '' ?>>
        <label for="maintenance_mode" class="text-sm cursor-pointer">
          Aktifkan mode pemeliharaan
          <span class="text-slate-400 text-xs ml-1">(frontend tidak bisa diakses umum)</span>
        </label>
      </div>
    </div>

    <!-- Submit ─────────────────────────────────────────────── -->
    <div class="flex justify-end gap-3">
      <a href="<?= base_url('admin') ?>"
         class="px-5 py-2 rounded-xl border text-sm hover:bg-slate-50">Kembali</a>
      <button type="submit"
              class="px-6 py-2 rounded-xl bg-polsri text-white font-semibold text-sm hover:bg-polsri-700 transition">
        Simpan Pengaturan
      </button>
    </div>
  </form>

</section>

<?= $this->endSection() ?>
