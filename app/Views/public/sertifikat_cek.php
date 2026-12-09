<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<section class="max-w-3xl mx-auto px-4 sm:px-6 py-12">
  <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6 sm:p-8">
    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-800 text-xs font-bold uppercase tracking-wider mb-3">
      Verifikasi Tanda Tangan Digital
    </div>
    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Cek Keaslian Sertifikat Polsri</h1>
    <p class="text-sm text-slate-600 mt-1">Masukkan kode verifikasi QR atau nomor sertifikat untuk memeriksa keabsahan tanda tangan digital Direktur.</p>

    <form method="get" action="<?= base_url('sertifikat/cek') ?>" class="mt-5 flex flex-col sm:flex-row gap-3">
      <input type="text" name="kode" value="<?= esc($codeInput ?? '') ?>"
             placeholder="Contoh: POLSRI-A1B2C3D4E5 atau 001/SRT-KMH/1/2026"
             class="flex-1 px-4 py-3 rounded-xl border border-slate-300 text-sm outline-none focus:ring-2 focus:ring-amber-500">
      <button type="submit"
              class="min-h-[44px] px-6 py-3 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-bold transition">
        Cek Sertifikat
      </button>
    </form>

    <?php if (! empty($codeInput)): ?>
      <?php if (! empty($result) && ! empty($isValid)): ?>
        <?php
          $rec = $result['recipient'];
          $req = $result['request'];
        ?>
        <div class="mt-6 p-5 rounded-2xl bg-emerald-50 border border-emerald-200 space-y-3">
          <div class="flex items-center gap-2 text-emerald-800 font-bold text-base">
            <span>✓ Sertifikat Sah &amp; TTD Digital Direktur Terverifikasi</span>
          </div>
          <div class="grid sm:grid-cols-2 gap-3 text-sm text-slate-800 pt-2 border-t border-emerald-200/80">
            <div><span class="text-xs text-slate-500 block">Nama Penerima</span><strong><?= esc($rec['recipient_name']) ?></strong></div>
            <div><span class="text-xs text-slate-500 block">Peran</span><strong><?= esc($rec['role_label']) ?></strong></div>
            <div><span class="text-xs text-slate-500 block">Kegiatan / Program Kerja</span><strong><?= esc($req['program_name']) ?></strong></div>
            <div><span class="text-xs text-slate-500 block">Penyelenggara (Ormawa)</span><strong><?= esc($req['org_name'] ?? '-') ?></strong></div>
            <div><span class="text-xs text-slate-500 block">Nomor Sertifikat</span><strong><?= esc($rec['certificate_no']) ?></strong></div>
            <div><span class="text-xs text-slate-500 block">Penandatangan</span><strong><?= esc($req['director_name'] ?: '-') ?></strong></div>
          </div>
          <div class="text-[11px] font-mono text-emerald-800 break-all pt-2 border-t border-emerald-200/80">
            Digital Signature HMAC-SHA256: <?= esc($rec['digital_signature']) ?>
          </div>
        </div>
      <?php else: ?>
        <div class="mt-6 p-5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-semibold">
          ✕ Sertifikat dengan kode/nomor <code><?= esc($codeInput) ?></code> tidak ditemukan atau tanda tangan digital tidak valid.
        </div>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</section>

<?= $this->endSection() ?>
