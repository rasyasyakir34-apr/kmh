<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>

<div class="mb-6">
  <div class="flex items-center gap-3">
    <div class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center text-blue-600">
      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
    </div>
    <div>
      <h1 class="text-2xl font-bold text-slate-800">Upload Dokumen Baru</h1>
      <p class="text-sm text-slate-500">Unggah dokumen (PDF, Word, Excel, PowerPoint, atau ZIP) ke pusat arsip dan dokumen.</p>
    </div>
  </div>
</div>

<?php if(session('errors')): ?>
  <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-100 flex gap-3">
    <svg class="w-5 h-5 text-rose-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
    <div class="text-rose-700 text-sm">
      <p class="font-bold mb-1">Terdapat beberapa kesalahan:</p>
      <ul class="list-disc pl-4 space-y-1">
        <?php foreach(session('errors') as $e): ?>
          <li><?= esc($e) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
<?php endif; ?>

<form method="post" action="<?= base_url('admin') ?>/downloads/store" enctype="multipart/form-data" class="max-w-4xl">
  <?= csrf_field() ?>
  
  <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="p-6 md:p-8 space-y-6">
      
      <div class="grid md:grid-cols-2 gap-6">
        <div class="md:col-span-2">
          <label class="block text-sm font-semibold text-slate-700 mb-2">Judul Dokumen <span class="text-rose-500">*</span></label>
          <input name="title" value="<?= old('title') ?>"
                 class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none"
                 placeholder="Contoh: Panduan Akademik 2024" required>
        </div>

        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-2">Kategori / Arsip <span class="text-rose-500">*</span></label>
          <div class="relative">
            <select name="category" class="w-full pl-4 pr-10 py-3 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none appearance-none bg-white">
              <option value="Dokumen Resmi">Dokumen Resmi</option>
              <option value="Arsip">Arsip</option>
              <option value="Panduan">Panduan</option>
              <option value="Formulir">Formulir</option>
              <option value="Laporan">Laporan</option>
              <option value="SOP">SOP</option>
            </select>
            <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
            </div>
          </div>
          <p class="mt-1 text-xs text-slate-500">Pilih kategori untuk pengelompokan di halaman utama.</p>
        </div>

        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-2">File Dokumen <span class="text-rose-500">*</span></label>
          <div class="relative group">
            <input type="file" name="file" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.zip" required
                   class="w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-600 hover:file:bg-blue-100 transition-all border border-slate-200 rounded-xl bg-slate-50">
          </div>
          <p class="mt-1 text-xs text-slate-500">Format: PDF, DOC/DOCX, XLS/XLSX, PPT/PPTX, ZIP. Maksimal 10MB.</p>
        </div>
        
        <div class="md:col-span-2">
          <label class="block text-sm font-semibold text-slate-700 mb-2">Deskripsi Singkat</label>
          <textarea name="description" rows="3"
                    class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none"
                    placeholder="Tuliskan keterangan singkat tentang dokumen ini..."><?= old('description') ?></textarea>
        </div>
      </div>

    </div>
    
    <div class="bg-slate-50 p-6 md:p-8 border-t border-slate-200 flex flex-col md:flex-row items-center justify-between gap-4">
      <label class="flex items-center gap-3 cursor-pointer group">
        <div class="relative">
          <input type="checkbox" name="is_published" value="1" class="peer sr-only" checked>
          <div class="w-11 h-6 bg-slate-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
        </div>
        <span class="text-sm font-medium text-slate-700 group-hover:text-blue-600 transition-colors">Terbitkan Langsung</span>
      </label>

      <div class="flex items-center gap-3 w-full md:w-auto">
        <a href="<?= base_url('admin') ?>/downloads" class="flex-1 md:flex-none px-6 py-2.5 rounded-xl border border-slate-200 text-slate-600 font-medium hover:bg-slate-50 transition-colors text-center">Batal</a>
        <button type="submit" class="flex-1 md:flex-none px-6 py-2.5 rounded-xl bg-blue-600 text-white font-medium hover:bg-blue-700 hover:shadow-lg hover:shadow-blue-600/20 transition-all text-center flex justify-center items-center gap-2">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
          Upload Dokumen
        </button>
      </div>
    </div>
  </div>
</form>

<?= $this->endSection() ?>
