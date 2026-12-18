<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>

<?php
  $sec          = $sec ?? [];
  $ttdDataUri   = $ttdDataUri ?? '';
  $isDefaultPin = !empty($isDefaultPin);
?>

<div class="flex items-center justify-between gap-4 mb-6">
  <div>
    <h1 class="text-2xl font-bold text-slate-900">Pengaturan TTD Digital Direktur &amp; PIN Admin</h1>
    <p class="text-sm text-slate-500 mt-1">Atur data penandatangan resmi dan sandi PIN keamanan sebelum generate sertifikat.</p>
  </div>
  <a href="<?= base_url('admin/sertifikat') ?>"
     class="px-4 py-2 rounded-xl border border-slate-200 bg-white text-slate-700 text-sm font-semibold hover:bg-slate-50 transition">
    ← Kembali
  </a>
</div>

<?php if (session('success')): ?>
  <div class="mb-4 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
    <?= esc(session('success')) ?>
  </div>
<?php endif; ?>
<?php if (session('error')): ?>
  <div class="mb-4 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm font-medium">
    <?= esc(session('error')) ?>
  </div>
<?php endif; ?>
<?php if (session('errors')): ?>
  <div class="mb-4 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">
    <ul class="list-disc pl-5 space-y-1">
      <?php foreach ((array) session('errors') as $e): ?>
        <li><?= esc($e) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<?php if ($isDefaultPin): ?>
  <div class="mb-5 p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-sm">
    <strong>Keamanan PIN:</strong> Saat ini sistem masih menggunakan PIN awal default <code class="px-1.5 py-0.5 rounded bg-amber-100 font-bold">123456</code>. Disarankan mengganti ke PIN pribadi Anda di bawah ini.
  </div>
<?php endif; ?>

<form method="post" action="<?= base_url('admin/sertifikat/settings') ?>" enctype="multipart/form-data"
      class="max-w-3xl space-y-6">
  <?= csrf_field() ?>

  <!-- Data Direktur & TTD Digital -->
  <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-4">
    <h2 class="text-lg font-bold text-slate-900">1. Identitas &amp; Tanda Tangan Digital Direktur</h2>

    <div>
      <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Lengkap &amp; Gelar Direktur <span class="text-rose-500">*</span></label>
      <input type="text" name="director_name" value="<?= esc(old('director_name', $sec['director_name'] ?? '')) ?>" required
             class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
    </div>

    <div class="grid md:grid-cols-2 gap-4">
      <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1">NIP Direktur</label>
        <input type="text" name="director_nip" value="<?= esc(old('director_nip', $sec['director_nip'] ?? '')) ?>"
               placeholder="Contoh: 196801011995031001"
               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
      </div>
      <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1">Jabatan Penandatangan <span class="text-rose-500">*</span></label>
        <input type="text" name="director_title" value="<?= esc(old('director_title', $sec['director_title'] ?? 'Direktur Politeknik Negeri Sriwijaya')) ?>" required
               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
      </div>
    </div>

    <div>
      <label class="block text-sm font-semibold text-slate-700 mb-1">Gambar Tanda Tangan Direktur (PNG transparan disarankan)</label>
      <?php if ($ttdDataUri !== ''): ?>
        <div class="mb-3 p-3 rounded-xl border border-slate-200 bg-slate-50 inline-block">
          <img src="<?= $ttdDataUri ?>" alt="TTD Direktur" class="h-20 object-contain">
        </div>
      <?php endif; ?>
      <input type="file" id="ttdImageInput" name="ttd_image" accept="image/png,image/jpeg,image/webp"
             class="w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-slate-900 file:text-white border border-slate-200 rounded-xl p-1.5">
      <input type="hidden" id="ttdImageJpgB64" name="ttd_image_jpg_b64" value="">
      <p class="mt-1 text-xs text-slate-500">Setiap sertifikat juga otomatis menyertakan segel TTD Digital HMAC-SHA256 dan QR Verifikasi keaslian.</p>
    </div>
  </div>

  <!-- Ubah PIN Keamanan Admin -->
  <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-4">
    <h2 class="text-lg font-bold text-slate-900">2. Sandi PIN Keamanan Tombol Generate</h2>
    <p class="text-xs text-slate-500">Kosongkan kedua kolom di bawah jika tidak ingin mengubah PIN saat ini.</p>

    <div class="grid md:grid-cols-2 gap-4">
      <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1">PIN Lama</label>
        <input type="password" name="old_pin" autocomplete="off" placeholder="Masukkan PIN saat ini"
               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
      </div>
      <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1">PIN Baru (4-16 karakter)</label>
        <input type="password" name="new_pin" minlength="4" maxlength="16" autocomplete="new-password" placeholder="Masukkan PIN baru"
               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
      </div>
    </div>
  </div>

  <!-- Integrasi Google Drive Sertifikat (Anti Penuh Database) -->
  <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-4">
    <div>
      <h2 class="text-lg font-bold text-slate-900">3. Integrasi Google Drive Sertifikat (Anti Penuh Database)</h2>
      <p class="text-xs text-slate-500 mt-1">
        Agar database tidak penuh oleh ribuan sertifikat atau berkas PDF, sertifikat disimpan via <strong>Link Google Drive</strong> atau dikirim otomatis ke folder Google Drive menggunakan Google Apps Script Webhook.
      </p>
    </div>

    <div class="grid md:grid-cols-2 gap-4">
      <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1">Link Folder Google Drive Utama (Opsional)</label>
        <input type="url" name="gdrive_folder_url" value="<?= esc(old('gdrive_folder_url', $sec['gdrive_folder_url'] ?? '')) ?>"
               placeholder="https://drive.google.com/drive/folders/..."
               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
      </div>
      <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1">ID Folder Google Drive Tujuan (Opsional)</label>
        <input type="text" name="gdrive_folder_id" value="<?= esc(old('gdrive_folder_id', $sec['gdrive_folder_id'] ?? '')) ?>"
               placeholder="Contoh: 1AbCdEfGhIjKlMnOpQrStUvWxYz"
               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
      </div>
    </div>

    <div class="grid md:grid-cols-2 gap-4">
      <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1">URL Webhook Google Apps Script (Auto-Upload PDF)</label>
        <input type="url" name="gdrive_webhook_url" value="<?= esc(old('gdrive_webhook_url', $sec['gdrive_webhook_url'] ?? '')) ?>"
               placeholder="https://script.google.com/macros/s/.../exec"
               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
      </div>
      <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1">Secret Token Webhook (Opsional)</label>
        <input type="text" name="gdrive_webhook_secret" value="<?= esc(old('gdrive_webhook_secret', $sec['gdrive_webhook_secret'] ?? '')) ?>"
               placeholder="Token rahasia pencocokan Apps Script"
               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
      </div>
    </div>

    <details class="rounded-xl bg-slate-50 border border-slate-200 p-3.5 text-xs text-slate-600">
      <summary class="font-bold text-slate-800 cursor-pointer">Panduan Skrip Google Apps Script (Jika ingin PDF otomatis masuk ke Google Drive)</summary>
      <p class="mt-2 mb-2">Buka <a href="https://script.google.com" target="_blank" rel="noopener noreferrer" class="underline text-sky-700">script.google.com</a> → New Project → tempel kode di bawah, lalu Deploy sebagai <strong>Web App</strong> (Execute as: Me, Who has access: Anyone) dan tempel URL-nya di atas:</p>
      <pre class="p-3 rounded-lg bg-slate-900 text-slate-100 overflow-x-auto text-[11px] leading-relaxed">function doPost(e) {
  var data = JSON.parse(e.postData.contents);
  var folder = data.folder_id ? DriveApp.getFolderById(data.folder_id) : DriveApp.getRootFolder();
  var bytes = Utilities.base64Decode(data.base64);
  var blob = Utilities.newBlob(bytes, data.mimeType || 'application/pdf', data.filename || 'sertifikat.pdf');
  var file = folder.createFile(blob);
  file.setSharing(DriveApp.Access.ANYONE_WITH_LINK, DriveApp.Permission.VIEW);
  return ContentService.createTextOutput(JSON.stringify({ url: file.getUrl(), fileId: file.getId() }))
    .setMimeType(ContentService.MimeType.JSON);
}</pre>
    </details>
  </div>

  <div>
    <button type="submit" id="saveSettingsBtn"
            class="px-6 py-2.5 rounded-xl bg-polsri text-white text-sm font-semibold hover:opacity-95 transition shadow-sm">
      Simpan Pengaturan Keamanan
    </button>
  </div>
</form>

<script>
// Konversi PNG/WEBP TTD ke JPEG berlatar putih di browser agar kompatibel di server tanpa ext-gd (Vercel)
document.getElementById('ttdImageInput')?.addEventListener('change', function(e) {
  const file = e.target.files?.[0];
  const hiddenB64 = document.getElementById('ttdImageJpgB64');
  const btn = document.getElementById('saveSettingsBtn');
  if (!file) {
    if (hiddenB64) hiddenB64.value = '';
    return;
  }
  if (file.type === 'image/jpeg') {
    if (hiddenB64) hiddenB64.value = '';
    return;
  }
  if (btn) btn.disabled = true;
  const img = new Image();
  const url = URL.createObjectURL(file);
  img.onload = function() {
    const canvas = document.createElement('canvas');
    canvas.width = img.width;
    canvas.height = img.height;
    const ctx = canvas.getContext('2d');
    ctx.fillStyle = '#ffffff';
    ctx.fillRect(0, 0, canvas.width, canvas.height);
    ctx.drawImage(img, 0, 0);
    if (hiddenB64) {
      hiddenB64.value = canvas.toDataURL('image/jpeg', 0.92);
    }
    canvas.toBlob(function(blob) {
      if (blob && typeof DataTransfer !== 'undefined') {
        const dt = new DataTransfer();
        dt.items.add(new File([blob], 'ttd_direktur.jpg', { type: 'image/jpeg' }));
        e.target.files = dt.files;
      }
      URL.revokeObjectURL(url);
      if (btn) btn.disabled = false;
    }, 'image/jpeg', 0.92);
  };
  img.onerror = function() {
    URL.revokeObjectURL(url);
    if (btn) btn.disabled = false;
  };
  img.src = url;
});
</script>

<?= $this->endSection() ?>
