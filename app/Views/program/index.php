<?= $this->extend('layout/main') ?>

<?= $this->section('head') ?>
<!-- Material Symbols Outlined -->
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
<style>
  .material-symbols-outlined {
    font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
    vertical-align: middle;
  }
  .service-card {
    transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
  }
  .service-card:hover {
    transform: translateY(-4px);
  }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="relative w-full overflow-hidden bg-slate-50/70 text-slate-900 min-h-[calc(100vh-80px)]">
  <!-- Main Container Content -->
  <div class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-12 flex flex-col gap-10">

    <!-- Breadcrumbs & Header Section -->
    <section class="flex flex-col gap-4">
      <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs sm:text-sm font-semibold text-slate-500">
        <a class="hover:text-[#005BAC] transition-colors flex items-center gap-1" href="<?= base_url() ?>">
          <span class="material-symbols-outlined text-[16px]">home</span>
          <span>Beranda</span>
        </a>
        <span class="material-symbols-outlined text-[14px] text-slate-400">chevron_right</span>
        <span class="text-slate-900 font-bold">Layanan Kemahasiswaan</span>
      </nav>

      <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
        <div class="max-w-3xl flex flex-col gap-2">
          <div class="flex items-center gap-2.5">
            <span class="px-3 py-1 rounded-full bg-slate-900 text-white font-bold text-[11px] tracking-wide uppercase">
              PORTAL MANDIRI MAHASISWA
            </span>
            <span class="flex h-2 w-2 relative">
              <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[#005BAC] opacity-75"></span>
              <span class="relative inline-flex rounded-full h-2 w-2 bg-[#005BAC]"></span>
            </span>
            <span class="text-xs text-slate-500 font-medium">Tahun Akademik 2025/2026</span>
          </div>

          <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-slate-900 tracking-tight leading-tight">
            Pusat Layanan Mahasiswa Terpadu
          </h1>

          <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
            Akses cepat dan terintegrasi untuk seluruh kebutuhan administrasi, pendanaan, kesehatan, dan arsip kemahasiswaan Politeknik Negeri Sriwijaya.
          </p>
        </div>

        <!-- Quick Stats Chip Cluster -->
        <div class="flex items-center gap-3 shrink-0 bg-white p-2.5 rounded-2xl shadow-sm border border-slate-200">
          <div class="flex items-center gap-2.5 px-4 py-2 bg-slate-50 rounded-xl border border-slate-100">
            <span class="material-symbols-outlined text-[#005BAC] text-[26px]">verified</span>
            <div class="flex flex-col">
              <span class="text-lg font-black text-slate-900 leading-none">4 Utama</span>
              <span class="text-[11px] font-semibold text-slate-500 leading-tight">Pilar Layanan</span>
            </div>
          </div>
          <div class="flex items-center gap-2.5 px-4 py-2 bg-slate-50 rounded-xl border border-slate-100">
            <span class="material-symbols-outlined text-[#005BAC] text-[26px]">bolt</span>
            <div class="flex flex-col">
              <span class="text-lg font-black text-slate-900 leading-none">100%</span>
              <span class="text-[11px] font-semibold text-slate-500 leading-tight">Proses Digital</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Integrated Search & Filter Controls -->
      <div class="w-full bg-white p-4 rounded-3xl shadow-sm border border-slate-200 flex flex-col md:flex-row items-center gap-4 mt-2">
        <div class="relative w-full flex items-center bg-slate-50 rounded-2xl px-4 py-2.5 border border-slate-100 focus-within:bg-white focus-within:border-[#005BAC] focus-within:ring-2 focus-within:ring-[#005BAC]/20 transition-all">
          <span class="material-symbols-outlined text-slate-400 text-[22px] mr-2.5">search</span>
          <input class="w-full bg-transparent border-0 outline-none text-slate-900 placeholder:text-slate-500 text-sm focus:ring-0 p-0" id="serviceSearchInput" aria-label="Cari layanan kemahasiswaan" placeholder="Cari beasiswa KIP, formulir dispensasi, jadwal dokter poliklinik, atau proposal PKM..." type="text">
          <span class="hidden sm:inline-block px-2 py-0.5 rounded bg-slate-200 text-slate-600 text-[10px] font-bold">⌘K</span>
        </div>

        <div class="flex items-center gap-1.5 w-full md:w-auto shrink-0 overflow-x-auto pb-1 md:pb-0" id="categoryTabs">
          <button type="button" class="cat-filter-btn min-h-[44px] px-4 py-2 rounded-xl bg-slate-900 text-white font-bold text-xs whitespace-nowrap shadow-sm transition-all" data-target="all">
            Semua Layanan
          </button>
          <button type="button" class="cat-filter-btn min-h-[44px] px-4 py-2 rounded-xl bg-slate-100 text-slate-600 hover:text-slate-900 font-bold text-xs whitespace-nowrap transition-colors" data-target="beasiswa">
            Beasiswa
          </button>
          <button type="button" class="cat-filter-btn min-h-[44px] px-4 py-2 rounded-xl bg-slate-100 text-slate-600 hover:text-slate-900 font-bold text-xs whitespace-nowrap transition-colors" data-target="karir">
            Karir &amp; Wirausaha
          </button>
          <button type="button" class="cat-filter-btn min-h-[44px] px-4 py-2 rounded-xl bg-slate-100 text-slate-600 hover:text-slate-900 font-bold text-xs whitespace-nowrap transition-colors" data-target="poliklinik">
            Poliklinik
          </button>
          <button type="button" class="cat-filter-btn min-h-[44px] px-4 py-2 rounded-xl bg-slate-100 text-slate-600 hover:text-slate-900 font-bold text-xs whitespace-nowrap transition-colors" data-target="arsip">
            Unduh Arsip
          </button>
        </div>
      </div>
    </section>

    <!-- Context Snapshot Banner with Reference Asset -->
    <section class="w-full bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-slate-200 flex flex-col md:flex-row items-center justify-between gap-6 relative overflow-hidden">
      <div class="flex flex-col gap-2 max-w-2xl z-10">
        <div class="flex items-center gap-2">
          <span class="material-symbols-outlined text-[#005BAC] text-[20px]">stars</span>
          <span class="text-xs uppercase tracking-wider text-[#005BAC] font-extrabold">Portal Resmi Mahasiswa Polsri</span>
        </div>
        <h2 class="text-xl sm:text-2xl font-bold text-slate-900 leading-snug">
          Empat Layanan Esensial untuk Keberhasilan Akademik dan Non-Akademik Anda
        </h2>
        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
          Kemahasiswaan Politeknik Negeri Sriwijaya menyediakan platform terpusat guna menjamin transparansi, kemudahan akses beasiswa, akselerasi riset terapan, hingga jaminan kesehatan kampus.
        </p>
      </div>

      <div class="shrink-0 flex items-center justify-center p-3 rounded-2xl bg-slate-50 border border-slate-100 shadow-inner">
        <img alt="Logo Resmi Politeknik Negeri Sriwijaya" width="128" height="128" decoding="async" class="w-32 h-32 object-contain" src="<?= base_url('img/logo-polsri.png') ?>" onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/e/e0/Logo_Politeknik_Negeri_Sriwijaya.png'">
      </div>
    </section>

    <!-- Core 4 Services Bento Section -->
    <section class="flex flex-col gap-6">
      <div class="flex items-center justify-between">
        <div>
          <span class="text-[11px] uppercase tracking-widest text-[#005BAC] font-extrabold">Kategori Layanan</span>
          <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">4 Pilar Utama Kemahasiswaan</h2>
        </div>
        <div class="hidden sm:flex items-center gap-1.5 text-slate-500 text-xs">
          <span class="material-symbols-outlined text-[18px]">info</span>
          <span>Klik kartu layanan untuk membuka petunjuk pengajuan</span>
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6" id="servicesGrid">
        
        <!-- Core Service 1: Beasiswa -->
        <article class="service-card group bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-slate-200 hover:border-[#005BAC]/40 hover:shadow-md transition-all flex flex-col justify-between relative overflow-hidden" data-category="beasiswa">
          <div class="flex flex-col gap-4">
            <div class="flex items-start justify-between">
              <div class="w-14 h-14 rounded-2xl bg-slate-100 text-[#005BAC] border border-slate-200 flex items-center justify-center shadow-sm">
                <span class="material-symbols-outlined text-[32px]">school</span>
              </div>
              <span class="px-3.5 py-1 rounded-full bg-slate-100 text-slate-800 border border-slate-200 text-[11px] font-extrabold uppercase tracking-wide">
                Bantuan Finansial &amp; Prestasi
              </span>
            </div>

            <div>
              <h3 class="text-xl font-bold text-slate-900 group-hover:text-[#005BAC] transition-colors">
                <a href="<?= base_url('beasiswa') ?>" target="_blank" rel="noopener noreferrer" class="hover:underline decoration-[#005BAC]/40 underline-offset-4">
                  Beasiswa
                </a>
              </h3>
              <p class="text-xs sm:text-sm text-slate-600 mt-1 leading-relaxed">
                Informasi lengkap Beasiswa Internal &amp; Pemerintah (BeaSmart Polsri), Beasiswa Mitra &amp; Lembaga Eksternal, hingga Beasiswa Studi Lanjut &amp; Internasional.
              </p>
            </div>

            <!-- Quick Links Chips -->
            <div class="flex flex-wrap gap-1.5 pt-1">
              <a class="px-2.5 py-1 rounded-lg bg-slate-50 text-slate-700 hover:bg-slate-900 hover:text-white text-xs font-semibold transition-colors flex items-center gap-1 border border-slate-200" href="<?= base_url('beasiswa#beasiswa-internal') ?>" target="_blank" rel="noopener noreferrer">
                <span class="material-symbols-outlined text-[14px]">school</span>
                Internal &amp; KIP Kuliah
              </a>
              <a class="px-2.5 py-1 rounded-lg bg-slate-50 text-slate-700 hover:bg-slate-900 hover:text-white text-xs font-semibold transition-colors flex items-center gap-1 border border-slate-200" href="<?= base_url('beasiswa#beasiswa-mitra') ?>" target="_blank" rel="noopener noreferrer">
                <span class="material-symbols-outlined text-[14px]">corporate_fare</span>
                Beasiswa Mitra
              </a>
              <a class="px-2.5 py-1 rounded-lg bg-slate-50 text-slate-700 hover:bg-slate-900 hover:text-white text-xs font-semibold transition-colors flex items-center gap-1 border border-slate-200" href="<?= base_url('beasiswa#beasiswa-internasional') ?>" target="_blank" rel="noopener noreferrer">
                <span class="material-symbols-outlined text-[14px]">public</span>
                Studi Lanjut &amp; Internasional
              </a>
              <a class="px-2.5 py-1 rounded-lg bg-slate-50 text-slate-700 hover:bg-slate-900 hover:text-white text-xs font-semibold transition-colors flex items-center gap-1 border border-slate-200" href="https://beasiswa.polsri.ac.id/" target="_blank" rel="noopener noreferrer">
                <span class="material-symbols-outlined text-[14px]">link</span>
                Portal BeaSmart
              </a>
            </div>
          </div>

          <div class="pt-6 mt-4 border-t border-slate-100 flex items-center justify-between">
            <span class="text-xs text-slate-500">
              Status: <strong class="text-slate-900 font-bold">Pendaftaran Aktif</strong>
            </span>
            <a class="px-4 py-2.5 rounded-xl bg-[#005BAC] text-white font-bold text-xs hover:bg-[#004D91] transition-colors shadow-sm inline-flex items-center gap-2 group-hover:gap-3" href="<?= base_url('beasiswa') ?>" target="_blank" rel="noopener noreferrer">
              <span>Akses Layanan Beasiswa</span>
              <span class="material-symbols-outlined text-[18px]">open_in_new</span>
            </a>
          </div>
        </article>

        <!-- Core Service 2: UPA Pengembangan Karir dan Kewirausahaan -->
        <article class="service-card group bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-slate-200 hover:border-[#005BAC]/40 hover:shadow-md transition-all flex flex-col justify-between relative overflow-hidden" data-category="karir">
          <div class="flex flex-col gap-4">
            <div class="flex items-start justify-between">
              <div class="w-14 h-14 rounded-2xl bg-slate-100 text-[#005BAC] border border-slate-200 flex items-center justify-center shadow-sm">
                <span class="material-symbols-outlined text-[32px]">business_center</span>
              </div>
              <span class="px-3.5 py-1 rounded-full bg-slate-100 text-slate-800 border border-slate-200 text-[11px] font-extrabold uppercase tracking-wide">
                Karir, Magang &amp; Wirausaha
              </span>
            </div>

            <div>
              <h3 class="text-xl font-bold text-slate-900 group-hover:text-[#005BAC] transition-colors">
                UPA Pengembangan Karir dan Kewirausahaan
              </h3>
              <p class="text-xs sm:text-sm text-slate-600 mt-1 leading-relaxed">
                Layanan pengembangan karir, pusat informasi lowongan kerja (JCDC), tracer study alumni, serta inkubasi Program Mahasiswa Wirausaha (PMW) Polsri.
              </p>
            </div>

            <!-- Quick Links Chips -->
            <div class="flex flex-wrap gap-1.5 pt-1">
              <a class="px-2.5 py-1 rounded-lg bg-slate-50 text-slate-700 hover:bg-slate-900 hover:text-white text-xs font-semibold transition-colors flex items-center gap-1 border border-slate-200" href="https://jcdc.polsri.ac.id/" target="_blank" rel="noopener noreferrer">
                <span class="material-symbols-outlined text-[14px]">work</span>
                JCDC Polsri
              </a>
              <a class="px-2.5 py-1 rounded-lg bg-slate-50 text-slate-700 hover:bg-slate-900 hover:text-white text-xs font-semibold transition-colors flex items-center gap-1 border border-slate-200" href="https://uptpkk.polsri.ac.id/" target="_blank" rel="noopener noreferrer">
                <span class="material-symbols-outlined text-[14px]">language</span>
                Portal UPA PKK
              </a>
              <a class="px-2.5 py-1 rounded-lg bg-slate-50 text-slate-700 hover:bg-slate-900 hover:text-white text-xs font-semibold transition-colors flex items-center gap-1 border border-slate-200" href="https://uptpkk.polsri.ac.id/pmw2024/" target="_blank" rel="noopener noreferrer">
                <span class="material-symbols-outlined text-[14px]">storefront</span>
                PMW 2024
              </a>
            </div>
          </div>

          <div class="pt-6 mt-4 border-t border-slate-100 flex items-center justify-between">
            <span class="text-xs text-slate-500">
              Unit: <strong class="text-slate-900 font-bold">JCDC &amp; UPT PKK Polsri</strong>
            </span>
            <a class="px-4 py-2.5 rounded-xl bg-[#005BAC] text-white font-bold text-xs hover:bg-[#004D91] transition-colors shadow-sm inline-flex items-center gap-2 group-hover:gap-3" href="https://uptpkk.polsri.ac.id/" target="_blank" rel="noopener noreferrer">
              <span>Akses Layanan Karir</span>
              <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </a>
          </div>
        </article>

        <!-- Core Service 3: Poliklinik -->
        <article class="service-card group bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-slate-200 hover:border-[#005BAC]/40 hover:shadow-md transition-all flex flex-col justify-between relative overflow-hidden" data-category="poliklinik">
          <div class="flex flex-col gap-4">
            <div class="flex items-start justify-between">
              <div class="w-14 h-14 rounded-2xl bg-slate-100 text-[#005BAC] border border-slate-200 flex items-center justify-center shadow-sm">
                <span class="material-symbols-outlined text-[32px]">health_and_safety</span>
              </div>
              <span class="px-3.5 py-1 rounded-full bg-slate-100 text-slate-800 border border-slate-200 text-[11px] font-extrabold uppercase tracking-wide">
                Layanan Kesehatan &amp; Medis
              </span>
            </div>

            <div>
              <h3 class="text-xl font-bold text-slate-900 group-hover:text-[#005BAC] transition-colors">
                Poliklinik
              </h3>
              <p class="text-xs sm:text-sm text-slate-600 mt-1 leading-relaxed">
                Fasilitas pelayanan kesehatan primer untuk civitas akademika Polsri, pemeriksaan kesehatan, konsultasi dokter, dan surat keterangan sehat.
              </p>
            </div>

            <!-- Quick Links Chips -->
            <div class="flex flex-wrap gap-1.5 pt-1">
              <a class="px-2.5 py-1 rounded-lg bg-slate-50 text-slate-700 hover:bg-slate-900 hover:text-white text-xs font-semibold transition-colors flex items-center gap-1 border border-slate-200" href="#arsip-section">
                <span class="material-symbols-outlined text-[14px]">schedule</span>
                Jadwal Dokter
              </a>
              <a class="px-2.5 py-1 rounded-lg bg-slate-50 text-slate-700 hover:bg-slate-900 hover:text-white text-xs font-semibold transition-colors flex items-center gap-1 border border-slate-200" href="#arsip-section">
                <span class="material-symbols-outlined text-[14px]">medical_services</span>
                Layanan Surat Sehat
              </a>
              <a class="px-2.5 py-1 rounded-lg bg-slate-50 text-slate-700 hover:bg-slate-900 hover:text-white text-xs font-semibold transition-colors flex items-center gap-1 border border-slate-200" href="#arsip-section">
                <span class="material-symbols-outlined text-[14px]">psychology</span>
                Konseling Medis
              </a>
              <a class="px-2.5 py-1 rounded-lg bg-slate-50 text-slate-700 hover:bg-slate-900 hover:text-white text-xs font-semibold transition-colors flex items-center gap-1 border border-slate-200" href="#arsip-section">
                <span class="material-symbols-outlined text-[14px]">e911_emergency</span>
                Darurat Kampus
              </a>
            </div>
          </div>

          <div class="pt-6 mt-4 border-t border-slate-100 flex items-center justify-between">
            <span class="text-xs text-slate-500">
              Lokasi: <strong class="text-slate-900 font-bold">Gedung Klinik Polsri</strong>
            </span>
            <a class="px-4 py-2.5 rounded-xl bg-[#005BAC] text-white font-bold text-xs hover:bg-[#004D91] transition-colors shadow-sm inline-flex items-center gap-2 group-hover:gap-3" href="#arsip-section">
              <span>Akses Layanan Poliklinik</span>
              <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </a>
          </div>
        </article>

        <!-- Core Service 4: Arsip -->
        <article class="service-card group bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-slate-200 hover:border-[#005BAC]/40 hover:shadow-md transition-all flex flex-col justify-between relative overflow-hidden" data-category="arsip">
          <div class="flex flex-col gap-4">
            <div class="flex items-start justify-between">
              <div class="w-14 h-14 rounded-2xl bg-slate-900 text-white flex items-center justify-center shadow-sm">
                <span class="material-symbols-outlined text-[32px]">folder_managed</span>
              </div>
              <span class="px-3.5 py-1 rounded-full bg-slate-100 text-slate-800 border border-slate-200 text-[11px] font-extrabold uppercase tracking-wide">
                Dokumen &amp; Legalitas Resmi
              </span>
            </div>

            <div>
              <h3 class="text-xl font-bold text-slate-900 group-hover:text-[#005BAC] transition-colors">
                Arsip &amp; Unduhan
              </h3>
              <p class="text-xs sm:text-sm text-slate-600 mt-1 leading-relaxed">
                Pusat pengunduhan formulir resmi kemahasiswaan, format surat dispensasi, legalitas organisasi, pedoman tata tertib, dan arsip laporan kegiatan.
              </p>
            </div>

            <!-- Quick Links Chips -->
            <div class="flex flex-wrap gap-1.5 pt-1">
              <a class="px-2.5 py-1 rounded-lg bg-slate-50 text-slate-700 hover:bg-slate-900 hover:text-white text-xs font-semibold transition-colors flex items-center gap-1 border border-slate-200" href="<?= base_url('download?cat=administrasi#katalog-standar') ?>">
                <span class="material-symbols-outlined text-[14px]">assignment</span>
                Formulir Dispensasi
              </a>
              <a class="px-2.5 py-1 rounded-lg bg-slate-50 text-slate-700 hover:bg-slate-900 hover:text-white text-xs font-semibold transition-colors flex items-center gap-1 border border-slate-200" href="<?= base_url('download?cat=ormawa#katalog-standar') ?>">
                <span class="material-symbols-outlined text-[14px]">inventory</span>
                Format LPJ Ormawa
              </a>
              <a class="px-2.5 py-1 rounded-lg bg-slate-50 text-slate-700 hover:bg-slate-900 hover:text-white text-xs font-semibold transition-colors flex items-center gap-1 border border-slate-200" href="<?= base_url('download?cat=pedoman#katalog-standar') ?>">
                <span class="material-symbols-outlined text-[14px]">policy</span>
                Pedoman Mahasiswa
              </a>
              <a class="px-2.5 py-1 rounded-lg bg-slate-50 text-slate-700 hover:bg-slate-900 hover:text-white text-xs font-semibold transition-colors flex items-center gap-1 border border-slate-200" href="<?= base_url('download?cat=pedoman#katalog-standar') ?>">
                <span class="material-symbols-outlined text-[14px]">approval</span>
                Pengajuan Legalisir
              </a>
            </div>
          </div>

          <div class="pt-6 mt-4 border-t border-slate-100 flex items-center justify-between">
            <span class="text-xs text-slate-500">
              Arsip Terkini: <strong class="text-slate-900 font-bold">24 Dokumen Aktif</strong>
            </span>
            <a class="px-4 py-2.5 rounded-xl bg-slate-900 text-white font-bold text-xs hover:bg-slate-800 transition-colors shadow-sm inline-flex items-center gap-2 group-hover:gap-3" href="<?= base_url('download') ?>">
              <span>Akses Layanan Arsip</span>
              <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </a>
          </div>
        </article>

      </div>
    </section>

    <!-- Section: Unduh Formulir & Dokumen Populer (Arsip Kemahasiswaan) -->
    <section class="flex flex-col gap-6" id="arsip-section">
      <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
        <div>
          <span class="text-[11px] uppercase tracking-widest text-[#005BAC] font-extrabold">Pusat Unduhan</span>
          <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">Unduh Formulir &amp; Dokumen Populer</h2>
          <p class="text-xs sm:text-sm text-slate-500 mt-1">Format resmi terstandardisasi Subbag Kemahasiswaan &amp; Alumni Politeknik Negeri Sriwijaya.</p>
        </div>
        <span class="text-xs font-semibold text-slate-500">
          Diperbarui: <strong>Februari 2026</strong>
        </span>
      </div>

      <!-- Document List Bento Card Container -->
      <div class="w-full bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden flex flex-col divide-y divide-slate-100">
        
        <!-- Document Row 1 -->
        <div class="document-item p-5 sm:p-6 flex flex-col md:flex-row md:items-center justify-between gap-4 hover:bg-slate-50 transition-colors" data-category="beasiswa">
          <div class="flex items-start gap-4">
            <div class="w-12 h-12 rounded-2xl bg-slate-100 text-[#005BAC] flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-[26px]">picture_as_pdf</span>
            </div>
            <div class="flex flex-col">
              <div class="flex items-center gap-2">
                <span class="text-[10px] px-2 py-0.5 rounded-full bg-slate-100 text-slate-800 font-extrabold uppercase">BEASISWA</span>
                <span class="text-[11px] text-slate-400 font-semibold">Form-BS-01</span>
              </div>
              <h3 class="text-base font-bold text-slate-900 mt-1">Formulir Pengajuan Surat Rekomendasi Beasiswa</h3>
              <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">Dokumen persyaratan wajib untuk pengajuan beasiswa mitra, KIP Kuliah pengganti, dan surat rekomendasi Wakil Direktur III.</p>
            </div>
          </div>
          <div class="flex items-center justify-between md:justify-end gap-3 shrink-0">
            <span class="text-xs text-slate-500 px-3 py-1 rounded-lg bg-slate-100 font-medium">DOC • Template</span>
            <a class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-900 text-slate-900 hover:text-white text-xs font-bold transition-all flex items-center gap-2 shadow-sm" href="<?= base_url('download/template/formulir-rekomendasi-beasiswa') ?>">
              <span class="material-symbols-outlined text-[18px]">download</span>
              <span>Unduh Form</span>
            </a>
          </div>
        </div>

        <!-- Document Row 2 -->
        <div class="document-item p-5 sm:p-6 flex flex-col md:flex-row md:items-center justify-between gap-4 hover:bg-slate-50 transition-colors" data-category="pkm">
          <div class="flex items-start gap-4">
            <div class="w-12 h-12 rounded-2xl bg-slate-100 text-[#005BAC] flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-[26px]">description</span>
            </div>
            <div class="flex flex-col">
              <div class="flex items-center gap-2">
                <span class="text-[10px] px-2 py-0.5 rounded-full bg-slate-100 text-slate-800 font-extrabold uppercase">PKM &amp; RISET</span>
                <span class="text-[11px] text-slate-400 font-semibold">Polsri-PKM-26</span>
              </div>
              <h3 class="text-base font-bold text-slate-900 mt-1">Template Penulisan Proposal PKM 2026</h3>
              <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">Format baku sistematika penulisan proposal PKM 8 Bidang &amp; PKM AI/GT sesuai pedoman Balma Ditjen Diktiristek.</p>
            </div>
          </div>
          <div class="flex items-center justify-between md:justify-end gap-3 shrink-0">
            <span class="text-xs text-slate-500 px-3 py-1 rounded-lg bg-slate-100 font-medium">DOC • Kerangka</span>
            <a class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-900 text-slate-900 hover:text-white text-xs font-bold transition-all flex items-center gap-2 shadow-sm" href="<?= base_url('download/template/template-proposal-pkm-2026') ?>">
              <span class="material-symbols-outlined text-[18px]">download</span>
              <span>Unduh Form</span>
            </a>
          </div>
        </div>

        <!-- Document Row 3 -->
        <div class="document-item p-5 sm:p-6 flex flex-col md:flex-row md:items-center justify-between gap-4 hover:bg-slate-50 transition-colors" data-category="poliklinik">
          <div class="flex items-start gap-4">
            <div class="w-12 h-12 rounded-2xl bg-slate-100 text-[#005BAC] flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-[26px]">medical_services</span>
            </div>
            <div class="flex flex-col">
              <div class="flex items-center gap-2">
                <span class="text-[10px] px-2 py-0.5 rounded-full bg-slate-100 text-slate-800 font-extrabold uppercase">POLIKLINIK</span>
                <span class="text-[11px] text-slate-400 font-semibold">Med-PK-04</span>
              </div>
              <h3 class="text-base font-bold text-slate-900 mt-1">Blanko Pemeriksaan Kesehatan Mahasiswa Poliklinik</h3>
              <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">Lembar isian rekam medis dasar &amp; surat permohonan penerbitan surat keterangan sehat untuk magang / lomba luar kampus.</p>
            </div>
          </div>
          <div class="flex items-center justify-between md:justify-end gap-3 shrink-0">
            <span class="text-xs text-slate-500 px-3 py-1 rounded-lg bg-slate-100 font-medium">DOC • Template</span>
            <a class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-900 text-slate-900 hover:text-white text-xs font-bold transition-all flex items-center gap-2 shadow-sm" href="<?= base_url('download/template/blanko-pemeriksaan-poliklinik') ?>">
              <span class="material-symbols-outlined text-[18px]">download</span>
              <span>Unduh Form</span>
            </a>
          </div>
        </div>

        <!-- Document Row 4 -->
        <div class="document-item p-5 sm:p-6 flex flex-col md:flex-row md:items-center justify-between gap-4 hover:bg-slate-50 transition-colors" data-category="arsip">
          <div class="flex items-start gap-4">
            <div class="w-12 h-12 rounded-2xl bg-slate-100 text-[#005BAC] flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-[26px]">article</span>
            </div>
            <div class="flex flex-col">
              <div class="flex items-center gap-2">
                <span class="text-[10px] px-2 py-0.5 rounded-full bg-slate-100 text-slate-800 font-extrabold uppercase">ORMAWA</span>
                <span class="text-[11px] text-slate-400 font-semibold">LPJ-KM-08</span>
              </div>
              <h3 class="text-base font-bold text-slate-900 mt-1">Format Laporan Pertanggungjawaban (LPJ) Ormawa</h3>
              <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">Buku panduan dan format baku laporan pertanggungjawaban anggaran kegiatan BEM, DPM, HMJ, dan UKM Polsri.</p>
            </div>
          </div>
          <div class="flex items-center justify-between md:justify-end gap-3 shrink-0">
            <span class="text-xs text-slate-500 px-3 py-1 rounded-lg bg-slate-100 font-medium">DOC • Format Baku</span>
            <a class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-900 text-slate-900 hover:text-white text-xs font-bold transition-all flex items-center gap-2 shadow-sm" href="<?= base_url('download/template/format-lpj-ormawa') ?>">
              <span class="material-symbols-outlined text-[18px]">download</span>
              <span>Unduh Form</span>
            </a>
          </div>
        </div>

        <!-- Document Row 5 -->
        <div class="document-item p-5 sm:p-6 flex flex-col md:flex-row md:items-center justify-between gap-4 hover:bg-slate-50 transition-colors" data-category="arsip">
          <div class="flex items-start gap-4">
            <div class="w-12 h-12 rounded-2xl bg-slate-100 text-[#005BAC] flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-[26px]">event_available</span>
            </div>
            <div class="flex flex-col">
              <div class="flex items-center gap-2">
                <span class="text-[10px] px-2 py-0.5 rounded-full bg-slate-100 text-slate-800 font-extrabold uppercase">KEGIATAN KAMPUS</span>
                <span class="text-[11px] text-slate-400 font-semibold">Izin-KG-02</span>
              </div>
              <h3 class="text-base font-bold text-slate-900 mt-1">Formulir Permohonan Izin Kegiatan Kampus</h3>
              <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">Formulir perizinan pemakaian sarana &amp; prasarana kampus (Graha Pendidikan, Aula KPA, Lapangan Olahraga, dan Ruang Seminar).</p>
            </div>
          </div>
          <div class="flex items-center justify-between md:justify-end gap-3 shrink-0">
            <span class="text-xs text-slate-500 px-3 py-1 rounded-lg bg-slate-100 font-medium">DOC • Template</span>
            <a class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-900 text-slate-900 hover:text-white text-xs font-bold transition-all flex items-center gap-2 shadow-sm" href="<?= base_url('download/template/formulir-izin-kegiatan-sarpras') ?>">
              <span class="material-symbols-outlined text-[18px]">download</span>
              <span>Unduh Form</span>
            </a>
          </div>
        </div>

      </div>
    </section>

    <!-- Section: Call-To-Action / Helpdesk Information Banner -->
    <section data-lux="up" class="lux-banner-glow w-full bg-slate-900 text-white rounded-3xl p-6 sm:p-10 shadow-lg relative overflow-hidden">
      <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-8">
        <div class="flex flex-col gap-3 max-w-2xl">
          <div class="flex items-center gap-1.5 text-[11px] font-extrabold tracking-widest uppercase text-slate-300">
            <span class="material-symbols-outlined text-[18px]">contact_support</span>
            <span>PUSAT BANTUAN &amp; LOKET KEMAHASISWAAN</span>
          </div>

          <h2 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">
            Butuh Bantuan Layanan atau Konsultasi?
          </h2>

          <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
            Tim Kemahasiswaan &amp; Alumni siap melayani mahasiswa setiap hari kerja untuk pendampingan administrasi, verifikasi beasiswa, atau kebutuhan surat dinas lainnya.
          </p>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
            <div class="flex items-start gap-3 bg-slate-800/80 backdrop-blur-sm p-3.5 rounded-2xl border border-slate-700/80">
              <span class="material-symbols-outlined text-slate-300 text-[24px] mt-0.5">location_on</span>
              <div>
                <h3 class="text-xs font-bold text-white">Loket Kantor Pusat</h3>
                <p class="text-[11px] text-slate-400 mt-0.5">Gedung KPA Lantai 2, Kampus Bukit Besar Polsri</p>
              </div>
            </div>

            <div class="flex items-start gap-3 bg-slate-800/80 backdrop-blur-sm p-3.5 rounded-2xl border border-slate-700/80">
              <span class="material-symbols-outlined text-slate-300 text-[24px] mt-0.5">schedule</span>
              <div>
                <h3 class="text-xs font-bold text-white">Jam Operasional</h3>
                <p class="text-[11px] text-slate-400 mt-0.5">Senin - Jumat: 08.00 - 16.00 WIB</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Contact Buttons Box -->
        <div class="flex flex-col sm:flex-row lg:flex-col gap-3 shrink-0">
          <a class="px-6 py-3 rounded-xl bg-[#005BAC] text-white hover:bg-[#004D91] text-xs font-extrabold flex items-center justify-center gap-2 transition-all shadow-md" href="mailto:kemahasiswaan@polsri.ac.id">
            <span class="material-symbols-outlined text-[20px]">mail</span>
            <span>kemahasiswaan@polsri.ac.id</span>
          </a>
          <a class="px-6 py-3 rounded-xl bg-slate-800 text-slate-200 hover:bg-slate-700 text-xs font-bold flex items-center justify-center gap-2 transition-all border border-slate-700" href="tel:0711353414">
            <span class="material-symbols-outlined text-[20px]">call</span>
            <span>(0711) 353414</span>
          </a>
        </div>
      </div>
    </section>

  </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('serviceSearchInput');
    const filterButtons = document.querySelectorAll('.cat-filter-btn');
    const serviceCards = document.querySelectorAll('.service-card');
    const docItems = document.querySelectorAll('.document-item');

    let currentFilter = 'all';

    function applyFilters() {
      const query = searchInput ? searchInput.value.toLowerCase().trim() : '';

      serviceCards.forEach(card => {
        const cat = card.getAttribute('data-category');
        const text = card.textContent.toLowerCase();
        const matchesQuery = query === '' || text.includes(query);
        const matchesCat = currentFilter === 'all' || cat === currentFilter;

        card.style.display = (matchesQuery && matchesCat) ? 'flex' : 'none';
      });

      docItems.forEach(item => {
        const cat = item.getAttribute('data-category');
        const text = item.textContent.toLowerCase();
        const matchesQuery = query === '' || text.includes(query);
        const matchesCat = currentFilter === 'all' || cat === currentFilter;

        item.style.display = (matchesQuery && matchesCat) ? 'flex' : 'none';
      });
    }

    if (searchInput) {
      searchInput.addEventListener('input', applyFilters);
    }

    filterButtons.forEach(btn => {
      btn.addEventListener('click', () => {
        currentFilter = btn.getAttribute('data-target');

        filterButtons.forEach(b => {
          b.classList.remove('bg-slate-900', 'text-white', 'shadow-sm');
          b.classList.add('bg-slate-100', 'text-slate-600');
        });

        btn.classList.add('bg-slate-900', 'text-white', 'shadow-sm');
        btn.classList.remove('bg-slate-100', 'text-slate-600');

        applyFilters();
      });
    });
  });
</script>
<?= $this->endSection() ?>
