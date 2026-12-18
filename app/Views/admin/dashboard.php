<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>

<!-- Palet Warna Polsri -->
<style>
  :root {
    --polsri:#005BAC;
    --polsri-600:#0a4f90;
    --polsri-700:#083e70;
  }
  .bg-polsri{background:var(--polsri)!important;color:#fff;}
  .hover\:bg-polsri-700:hover{background:var(--polsri-700)!important;color:#fff;}
  .text-polsri{color:var(--polsri)!important;}
  .shadow-soft{box-shadow:0 10px 20px -10px rgba(2,6,23,.12), 0 6px 12px -8px rgba(2,6,23,.08);}
</style>

<?php if (!empty($isOrmawa)): ?>
  <!-- ========================================== -->
  <!-- DASHBOARD KHUSUS ORMAWA (MAHASISWA)        -->
  <!-- ========================================== -->

  <!-- Welcome Banner Ormawa -->
  <div class="bg-slate-900 border border-slate-800 rounded-3xl p-6 md:p-8 text-white shadow-xl mb-8 relative overflow-hidden">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 relative z-10">
      <div class="flex items-center gap-5">
        <div class="w-20 h-20 rounded-2xl bg-white/10 p-2 border border-white/20 backdrop-blur-sm flex items-center justify-center flex-shrink-0">
          <?php if (!empty($org['logo'])): ?>
            <img src="<?= esc(base_url($org['logo'])) ?>" alt="<?= esc($org['name']) ?>" class="w-full h-full object-contain">
          <?php else: ?>
            <span class="text-3xl font-black text-white"><?= strtoupper(substr($org['name'] ?? 'O', 0, 1)) ?></span>
          <?php endif; ?>
        </div>
        <div>
          <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 text-slate-200 text-xs font-bold uppercase tracking-wider mb-2 border border-white/20">
            <span>Portal Akun Resmi</span>
            <span>•</span>
            <span><?= esc($org['type'] ?? 'ORMAWA') ?></span>
          </div>
          <h1 class="text-2xl md:text-3xl font-extrabold text-white tracking-tight">
            <?= esc($org['name'] ?? session('user.name')) ?>
          </h1>
          <p class="text-sm text-slate-300 mt-1 max-w-xl">
            Kelola profil resmi organisasi, susunan divisi/kepengurusan, dan publikasi berita/artikel kegiatan organisasi Anda di portal kemahasiswaan.
          </p>
        </div>
      </div>

      <!-- Quick Action Buttons -->
      <div class="flex flex-wrap items-center gap-3">
        <a href="<?= base_url('admin/posts/create') ?>"
           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#005BAC] hover:bg-[#004D91] text-white font-bold text-sm shadow-md transition-all">
          <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
          <span>Tulis Artikel Baru</span>
        </a>

        <?php if (!empty($org['slug'])): ?>
          <a href="<?= base_url('organisasi/' . esc($org['slug'])) ?>" target="_blank"
             class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white font-semibold text-sm border border-white/20 transition-all">
            <span>Lihat Profil Web (Tab Baru)</span>
            <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
          </a>
        <?php endif; ?>
      </div>
    </div>

    <!-- Quick Shortcuts Pill Bar -->
    <div class="mt-6 pt-5 border-t border-white/10 flex flex-wrap items-center gap-3 text-xs">
      <span class="text-slate-400 font-medium">Akses Cepat:</span>
      <?php if (!empty($org['id'])): ?>
        <a href="<?= base_url('admin/organisasi/' . (int)$org['id'] . '/edit') ?>" class="px-3 py-1.5 rounded-lg bg-white/10 hover:bg-white/20 text-slate-200 transition">
          Edit Profil &amp; Sosmed
        </a>
        <a href="<?= base_url('admin/organisasi/' . (int)$org['id'] . '/sections') ?>" class="px-3 py-1.5 rounded-lg bg-white/10 hover:bg-white/20 text-slate-200 transition">
          Struktur &amp; Divisi
        </a>
      <?php endif; ?>
      <a href="<?= base_url('admin/posts') ?>" class="px-3 py-1.5 rounded-lg bg-white/10 hover:bg-white/20 text-slate-200 transition">
        Semua Artikel Kegiatan
      </a>
      <a href="<?= base_url('prestasi#input-prestasi-excel') ?>" target="_blank" rel="noopener noreferrer" class="px-3 py-1.5 rounded-lg bg-amber-500/20 hover:bg-amber-500/30 text-amber-200 border border-amber-400/30 transition">
        Input Data Prestasi (Excel) ↗
      </a>
    </div>
  </div>

  <!-- Statistik Utama Ormawa -->
  <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
    <div class="bg-white rounded-2xl p-5 shadow-soft ring-1 ring-slate-100">
      <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Artikel Saya</div>
      <div class="text-3xl font-extrabold text-slate-900 mt-1"><?= number_format($stats['totalPosts'] ?? 0) ?></div>
      <div class="text-[11px] text-slate-500 mt-1">Dibuat oleh akun ini</div>
    </div>

    <div class="bg-white rounded-2xl p-5 shadow-soft ring-1 ring-slate-100">
      <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Pembaca (Views)</div>
      <div class="text-3xl font-extrabold text-slate-900 mt-1"><?= number_format($stats['totalViews'] ?? 0) ?></div>
      <div class="text-[11px] text-slate-500 mt-1">Akumulasi klik pembaca</div>
    </div>

    <div class="bg-white rounded-2xl p-5 shadow-soft ring-1 ring-slate-100">
      <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Status Published</div>
      <div class="text-3xl font-extrabold text-emerald-600 mt-1"><?= number_format($stats['published'] ?? 0) ?></div>
      <div class="text-[11px] text-slate-500 mt-1">Tampil di web depan</div>
    </div>

    <div class="bg-white rounded-2xl p-5 shadow-soft ring-1 ring-slate-100">
      <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Status Draft</div>
      <div class="text-3xl font-extrabold text-slate-500 mt-1"><?= number_format($stats['draft'] ?? 0) ?></div>
      <div class="text-[11px] text-slate-500 mt-1">Belum dipublikasikan</div>
    </div>
  </div>

  <!-- Artikel Kegiatan Ormawa Terbaru -->
  <section class="mb-10">
    <div class="flex items-center justify-between mb-4">
      <div>
        <h2 class="text-lg font-bold text-slate-900 flex items-center gap-2">
          <span>Artikel &amp; Kegiatan Organisasi Terbaru</span>
        </h2>
        <p class="text-xs text-slate-500">Artikel yang Anda unggah otomatis tampil di portal depan dan profil organisasi Anda.</p>
      </div>
      <a href="<?= base_url('admin/posts') ?>" class="text-xs font-bold text-[#005BAC] hover:text-slate-900 transition">
        Lihat Semua Artikel &rarr;
      </a>
    </div>

    <div class="bg-white rounded-2xl shadow-soft ring-1 ring-slate-100 overflow-hidden">
      <table class="min-w-full text-sm">
        <thead class="bg-slate-50 text-slate-600 text-xs font-semibold uppercase">
          <tr>
            <th class="text-left p-3.5">Judul Kegiatan</th>
            <th class="text-left p-3.5">Kategori</th>
            <th class="text-left p-3.5">Status</th>
            <th class="text-left p-3.5">Tanggal Terbit</th>
            <th class="text-right p-3.5">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          <?php if (!empty($latestPosts)): ?>
            <?php foreach ($latestPosts as $p): ?>
              <tr class="hover:bg-slate-50/70 transition">
                <td class="p-3.5 font-medium text-slate-900">
                  <a href="<?= base_url('admin/posts/' . (int)$p['id'] . '/edit') ?>" class="hover:text-amber-600 transition">
                    <?= esc($p['title']) ?>
                  </a>
                </td>
                <td class="p-3.5 text-slate-600">
                  <span class="px-2.5 py-1 rounded-full text-xs bg-slate-100 font-medium">
                    <?= esc($p['category_name'] ?? 'Kegiatan') ?>
                  </span>
                </td>
                <td class="p-3.5">
                  <?php if (!empty($p['is_published'])): ?>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-semibold bg-emerald-50 text-emerald-700 rounded-full border border-emerald-100">
                      <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Published
                    </span>
                  <?php else: ?>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-semibold bg-slate-100 text-slate-600 rounded-full">
                      <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span> Draft
                    </span>
                  <?php endif; ?>
                </td>
                <td class="p-3.5 text-slate-500 text-xs">
                  <?= !empty($p['published_at']) ? date('d M Y, H:i', strtotime($p['published_at'])) : '-' ?>
                </td>
                <td class="p-3.5 text-right">
                  <a href="<?= base_url('admin/posts/' . (int)$p['id'] . '/edit') ?>"
                     class="px-3 py-1.5 text-xs font-semibold rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 transition">
                    Edit
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="5" class="p-8 text-center">
                <div class="text-slate-400 mb-2">
                  <svg viewBox="0 0 24 24" class="w-10 h-10 mx-auto" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M19 20H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v1m2 13a2 2 0 0 1-2-2V9a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2z"/></svg>
                </div>
                <div class="font-bold text-slate-700 text-sm">Belum ada artikel kegiatan yang diunggah</div>
                <p class="text-xs text-slate-400 mt-1">Mulai publikasikan dokumentasi atau berita kegiatan organisasi Anda sekarang.</p>
                <a href="<?= base_url('admin/posts/create') ?>" class="inline-block mt-3 px-4 py-2 rounded-xl bg-[#005BAC] hover:bg-[#004D91] text-white font-bold text-xs shadow-sm transition">
                  + Tulis Artikel Pertama
                </a>
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>

<?php else: ?>
  <!-- ========================================== -->
  <!-- DASHBOARD SUPER ADMIN & WADIR              -->
  <!-- ========================================== -->

  <h1 class="text-2xl font-semibold mb-6 flex items-center gap-2">
    <span>Dashboard Admin</span>
  </h1>

  <!-- Statistik Utama -->
  <div class="grid md:grid-cols-5 gap-4 mb-8">
    <?php 
      $cards = [
        ['label'=>'Total Post','value'=>$stats['totalPosts']??$postCount??0,'color'=>'text-polsri'],
        ['label'=>'Total Kategori','value'=>$stats['totalCategories']??$catCount??0,'color'=>'text-polsri'],
        ['label'=>'Total Views','value'=>$stats['totalViews']??0,'color'=>'text-polsri'],
        ['label'=>'Sudah Terbit','value'=>$stats['published']??0,'color'=>'text-green-600'],
        ['label'=>'Terjadwal','value'=>$stats['scheduled']??0,'color'=>'text-blue-600'],
      ];
    ?>
    <?php foreach($cards as $c): ?>
    <div class="bg-white rounded-2xl p-4 shadow-soft ring-1 ring-slate-100">
      <div class="text-sm text-slate-500"><?= esc($c['label']) ?></div>
      <div class="text-3xl font-bold <?= $c['color'] ?>"><?= number_format($c['value']) ?></div>
    </div>
    <?php endforeach; ?>
  </div>

  <!-- Artikel Terbaru -->
  <section>
    <h2 class="text-xl font-semibold mb-3">Artikel Terbaru</h2>
    <div class="bg-white rounded-2xl shadow-soft ring-1 ring-slate-100 overflow-hidden">
      <table class="min-w-full text-sm">
        <thead class="bg-slate-100 text-slate-600">
          <tr>
            <th class="text-left p-3">Judul</th>
            <th class="text-left p-3">Kategori</th>
            <th class="text-left p-3">Status</th>
            <th class="text-left p-3">Tanggal</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($latestPosts)): ?>
            <?php foreach ($latestPosts as $p): ?>
              <tr class="border-t hover:bg-slate-50 transition">
                <td class="p-3">
                  <a href="<?= base_url('admin') ?>/posts/<?= $p['id'] ?>/edit" class="font-medium text-slate-900 hover:text-polsri">
                    <?= esc($p['title']) ?>
                  </a>
                </td>
                <td class="p-3"><?= esc($p['category_name'] ?? '-') ?></td>
                <td class="p-3">
                  <?php if ($p['is_published']): ?>
                    <span class="px-2 py-1 text-xs bg-green-50 text-green-700 rounded-full">Published</span>
                  <?php else: ?>
                    <span class="px-2 py-1 text-xs bg-red-50 text-red-700 rounded-full">Draft</span>
                  <?php endif; ?>
                </td>
                <td class="p-3 text-slate-500">
                  <?= !empty($p['published_at']) ? date('d M Y', strtotime($p['published_at'])) : '-' ?>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr><td colspan="4" class="p-4 text-center text-slate-500">Belum ada artikel.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>
<?php endif; ?>

<!-- Statistik / Grafik -->
<section class="mt-10">
  <h2 class="text-xl font-semibold mb-3">Tren Artikel Bulanan</h2>
  <div class="bg-white rounded-2xl shadow-soft ring-1 ring-slate-100 p-4">
    <canvas id="postChart" height="90"></canvas>
  </div>
</section>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener("DOMContentLoaded", () => {
  const ctx = document.getElementById("postChart");
  if (!ctx) return;
  const data = <?= safe_json($chartData ?? [
    'labels' => ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'],
    'values' => [3,4,5,8,10,12,15,11,9,8,7,5]
  ]) ?>;
  new Chart(ctx, {
    type: 'line',
    data: {
      labels: data.labels,
      datasets: [{
        label: 'Artikel Diterbitkan',
        data: data.values,
        borderColor: '#005BAC',
        backgroundColor: 'rgba(0,91,172,0.2)',
        fill: true,
        tension: 0.3,
        pointRadius: 4,
        pointBackgroundColor: '#005BAC'
      }]
    },
    options: {
      responsive: true,
      scales: { y: { beginAtZero: true, ticks: { stepSize: 2 } } },
      plugins: { legend: { display: false } }
    }
  });
});
</script>

<?= $this->endSection() ?>
