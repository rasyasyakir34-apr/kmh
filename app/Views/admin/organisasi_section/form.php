<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>

<div class="mb-6">
  <div class="flex items-center gap-3">
    <div class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center text-blue-600">
      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
    </div>
    <div>
      <h1 class="text-2xl font-bold text-slate-800"><?= esc($title) ?></h1>
      <p class="text-sm text-slate-500">Organisasi: <b class="text-slate-700"><?= esc($org['name']) ?></b></p>
    </div>
  </div>
</div>

<?php if (session()->getFlashdata('errors')): ?>
  <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-100 flex gap-3">
    <svg class="w-5 h-5 text-rose-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
    <div class="text-rose-700 text-sm">
      <p class="font-bold mb-1">Terdapat beberapa kesalahan:</p>
      <ul class="list-disc pl-4 space-y-1">
        <?php foreach ((array)session()->getFlashdata('errors') as $e): ?>
          <li><?= esc($e) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
<?php endif; ?>

<?php
  $isEdit  = ($mode === 'edit');
  $action  = $isEdit
    ? base_url('admin/organisasi/'.$org['id'].'/sections/'.$row['id'].'/update')
    : base_url('admin/organisasi/'.$org['id'].'/sections/store');
  $old     = fn(string $k, $d = '') => old($k, $row[$k] ?? $d);
?>

<form method="POST" action="<?= $action ?>" class="max-w-4xl">
  <?= csrf_field() ?>

  <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="p-6 md:p-8 space-y-6">
      
      <div class="grid md:grid-cols-3 gap-6">
        <!-- Judul -->
        <div class="md:col-span-2">
          <label class="block text-sm font-semibold text-slate-700 mb-2">Judul Section <span class="text-rose-500">*</span></label>
          <input type="text" name="title" value="<?= esc($old('title')) ?>"
                 class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none"
                 placeholder="Contoh: Visi & Misi, Struktur Pengurus, dll." required>
        </div>

        <!-- Sort Order -->
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-2">Urutan (Sort Order)</label>
          <input type="number" name="sort_order" value="<?= (int)($old('sort_order', 0)) ?>"
                 class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none font-mono"
                 min="0" step="1">
          <p class="text-[11px] text-slate-500 mt-1.5 leading-tight">Semakin kecil angkanya, posisinya semakin di atas.</p>
        </div>

        <!-- Konten -->
        <div class="md:col-span-3">
          <label class="block text-sm font-semibold text-slate-700 mb-2">Isi Konten</label>
          <div class="rounded-xl border border-slate-200 overflow-hidden focus-within:border-blue-500 focus-within:ring-4 focus-within:ring-blue-500/10 transition-all">
            <div class="bg-slate-50 border-b border-slate-200 px-3 py-2 flex items-center gap-2">
              <span class="text-xs font-medium text-slate-500 px-2 py-1 bg-white rounded shadow-sm border border-slate-200">Mendukung HTML dasar</span>
              <span class="text-[11px] text-slate-400">Contoh: &lt;b&gt;Tebal&lt;/b&gt;, &lt;ul&gt;&lt;li&gt;List&lt;/li&gt;&lt;/ul&gt;</span>
            </div>
            <textarea name="content" rows="14"
                      class="w-full px-4 py-3 text-sm font-mono bg-white outline-none resize-y"
                      placeholder="Tulis konten section di sini..."><?= esc($old('content')) ?></textarea>
          </div>
        </div>
      </div>

    </div>

    <div class="bg-slate-50 p-6 md:p-8 border-t border-slate-200 flex flex-col md:flex-row items-center justify-between gap-4">
      <label class="flex items-center gap-3 cursor-pointer group">
        <div class="relative">
          <input type="checkbox" name="is_active" value="1" id="is_active" class="peer sr-only" <?= ((int)($old('is_active', 1)) === 1) ? 'checked' : '' ?>>
          <div class="w-11 h-6 bg-slate-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
        </div>
        <span class="text-sm font-medium text-slate-700 group-hover:text-blue-600 transition-colors">Tampilkan di Publik</span>
      </label>

      <div class="flex items-center gap-3 w-full md:w-auto">
        <a href="<?= base_url('admin/organisasi/'.$org['id'].'/sections') ?>" class="flex-1 md:flex-none px-6 py-2.5 rounded-xl border border-slate-200 text-slate-600 font-medium hover:bg-slate-50 transition-colors text-center">Batal</a>
        <button type="submit" class="flex-1 md:flex-none px-6 py-2.5 rounded-xl bg-blue-600 text-white font-medium hover:bg-blue-700 hover:shadow-lg hover:shadow-blue-600/20 transition-all text-center flex justify-center items-center gap-2">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
          <?= $isEdit ? 'Simpan Perubahan' : 'Tambah Section' ?>
        </button>
      </div>
    </div>
  </div>
</form>

<?= $this->endSection() ?>
