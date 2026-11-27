<?= $this->extend('layout/main') ?>

<?= $this->section('head') ?>
<!-- Material Symbols Outlined -->
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
<style>
  .material-symbols-outlined {
    font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
    vertical-align: middle;
  }
  .alumni-card {
    transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
  }
  .alumni-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 16px 32px -8px rgba(15, 23, 42, 0.08);
  }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="relative w-full overflow-hidden bg-slate-50/70 text-slate-900 min-h-[calc(100vh-80px)]">
  <!-- Main Container -->
  <div class="relative w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-12 flex flex-col gap-10">

    <!-- Top Breadcrumb & Status Pill -->
    <div class="flex flex-wrap items-center justify-between gap-3">
      <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs sm:text-sm font-semibold text-slate-500">
        <a class="hover:text-[#005BAC] transition-colors flex items-center gap-1" href="<?= base_url() ?>">
          <span class="material-symbols-outlined text-[16px]">home</span>
          <span>Beranda</span>
        </a>
        <span class="material-symbols-outlined text-[14px] text-slate-400">chevron_right</span>
        <span class="text-slate-900 font-bold">Jejaring Alumni &amp; Tracer Study</span>
      </nav>

      <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white border border-slate-200 text-slate-700 text-xs font-semibold shadow-sm">
        <span class="w-2 h-2 rounded-full bg-[#005BAC] animate-pulse"></span>
        <span>Portal Resmi Alumni Polsri 2026</span>
      </div>
    </div>

    <!-- Main Header Section (Centered) -->
    <div class="text-center max-w-3xl mx-auto">
      <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-slate-900 text-white font-extrabold text-[11px] uppercase tracking-wider mb-3 shadow-sm">
        <span class="material-symbols-outlined text-[15px]">school</span>
        <span>KONTRIBUSI &amp; JEJARING ALMAMATER</span>
      </div>

      <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-slate-900 tracking-tight mb-3">
        Jejaring Alumni &amp; <span class="text-[#005BAC]">Tracer Study</span>
      </h1>

      <p class="text-sm sm:text-base text-slate-600 leading-relaxed max-w-2xl mx-auto">
        Terhubung kembali dengan almamater dan rekan-rekan alumni Politeknik Negeri Sriwijaya serta bantu kampus meningkatkan mutu lulusan melalui Tracer Study.
      </p>
    </div>

    <!-- Dual Action Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-stretch">

      <!-- Card 1: Ikatan Keluarga Alumni (IKA) -->
      <div class="alumni-card group bg-white p-7 sm:p-9 rounded-3xl shadow-sm border border-slate-200 hover:border-[#005BAC]/40 transition-all flex flex-col justify-between relative overflow-hidden">
        <div class="absolute top-0 left-0 h-1.5 w-full bg-[#005BAC]"></div>
        
        <div>
          <!-- Top badge / icon -->
          <div class="flex items-center justify-between mb-6">
            <div class="w-14 h-14 rounded-2xl bg-slate-100 border border-slate-200 flex items-center justify-center text-[#005BAC] shadow-sm">
              <span class="material-symbols-outlined text-[30px]" style="font-variation-settings: 'FILL' 1;">groups</span>
            </div>
            <span class="px-3.5 py-1 rounded-full bg-slate-100 text-slate-800 border border-slate-200 text-xs font-bold uppercase tracking-wider">
              Komunitas Resmi
            </span>
          </div>

          <h2 class="text-2xl font-bold text-slate-900 mb-2 group-hover:text-[#005BAC] transition-colors">
            Ikatan Keluarga Alumni (IKA)
          </h2>

          <p class="text-sm text-slate-600 leading-relaxed mb-6">
            Kunjungi website resmi IKA POLSRI untuk informasi keanggotaan, agenda temu alumni akbar, peluang kolaborasi industri, dan berita khusus alumni lintas angkatan.
          </p>

          <div class="flex flex-wrap gap-2 pt-1 mb-6">
            <span class="px-2.5 py-1 rounded-lg bg-slate-50 border border-slate-200 text-slate-700 text-xs font-medium flex items-center gap-1">
              <span class="material-symbols-outlined text-[14px] text-[#005BAC]">badge</span>
              Kartu Tanda Anggota (KTA)
            </span>
            <span class="px-2.5 py-1 rounded-lg bg-slate-50 border border-slate-200 text-slate-700 text-xs font-medium flex items-center gap-1">
              <span class="material-symbols-outlined text-[14px] text-[#005BAC]">event</span>
              Agenda Reuni &amp; Seminar
            </span>
            <span class="px-2.5 py-1 rounded-lg bg-slate-50 border border-slate-200 text-slate-700 text-xs font-medium flex items-center gap-1">
              <span class="material-symbols-outlined text-[14px] text-[#005BAC]">handshake</span>
              Kerjasama Karir &amp; Magang
            </span>
          </div>
        </div>

        <div class="pt-4 border-t border-slate-100">
          <a class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-[#005BAC] text-white hover:bg-[#004D91] font-bold text-xs transition-all duration-200 shadow-sm group-hover:shadow" href="https://ika.polsri.ac.id" rel="noopener noreferrer" target="_blank">
            <span>Buka Website IKA Polsri</span>
            <span class="material-symbols-outlined text-[18px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
          </a>
        </div>
      </div>

      <!-- Card 2: Tracer Study -->
      <div class="alumni-card group bg-white p-7 sm:p-9 rounded-3xl shadow-sm border border-slate-200 hover:border-slate-400 transition-all flex flex-col justify-between relative overflow-hidden">
        <div class="absolute top-0 left-0 h-1.5 w-full bg-slate-900"></div>
        
        <div>
          <!-- Top badge / icon -->
          <div class="flex items-center justify-between mb-6">
            <div class="w-14 h-14 rounded-2xl bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-900 shadow-sm">
              <span class="material-symbols-outlined text-[30px]" style="font-variation-settings: 'FILL' 1;">fact_check</span>
            </div>
            <span class="px-3.5 py-1 rounded-full bg-slate-100 text-slate-800 border border-slate-200 text-xs font-bold uppercase tracking-wider">
              Kuesioner Kemendikbudristek
            </span>
          </div>

          <h2 class="text-2xl font-bold text-slate-900 mb-2 group-hover:text-[#005BAC] transition-colors">
            Tracer Study
          </h2>

          <p class="text-sm text-slate-600 leading-relaxed mb-6">
            Bantu kampus meningkatkan kualitas kurikulum dan akreditasi institusi dengan meluangkan 5 menit untuk mengisi kuesioner penelusuran karir lulusan (Tracer Study).
          </p>

          <div class="flex flex-wrap gap-2 pt-1 mb-6">
            <span class="px-2.5 py-1 rounded-lg bg-slate-50 border border-slate-200 text-slate-700 text-xs font-medium flex items-center gap-1">
              <span class="material-symbols-outlined text-[14px] text-[#005BAC]">verified_user</span>
              Instrumen IKU 1 Kemendikbud
            </span>
            <span class="px-2.5 py-1 rounded-lg bg-slate-50 border border-slate-200 text-slate-700 text-xs font-medium flex items-center gap-1">
              <span class="material-symbols-outlined text-[14px] text-[#005BAC]">schedule</span>
              Estimasi 5 Menit Pengisian
            </span>
            <span class="px-2.5 py-1 rounded-lg bg-slate-50 border border-slate-200 text-slate-700 text-xs font-medium flex items-center gap-1">
              <span class="material-symbols-outlined text-[14px] text-[#005BAC]">lock</span>
              Kerahasiaan Data Terjamin
            </span>
          </div>
        </div>

        <div class="pt-4 border-t border-slate-100">
          <a class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-slate-900 text-white hover:bg-slate-800 font-bold text-xs transition-all duration-200 shadow-sm group-hover:shadow" href="https://uptpkk.polsri.ac.id/tracer/" rel="noopener noreferrer" target="_blank">
            <span>Isi Kuesioner Tracer Study</span>
            <span class="material-symbols-outlined text-[18px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
          </a>
        </div>
      </div>

    </div>

    <!-- Quick Stats & Informational Support Section -->
    <section class="grid grid-cols-1 sm:grid-cols-3 gap-6 pt-2">
      
      <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex items-start gap-4">
        <div class="w-12 h-12 rounded-2xl bg-slate-100 text-[#005BAC] flex items-center justify-center shrink-0 border border-slate-200">
          <span class="material-symbols-outlined text-[26px]">workspace_premium</span>
        </div>
        <div>
          <h4 class="text-base font-bold text-slate-900">Legalisir Ijazah Online</h4>
          <p class="text-xs text-slate-500 mt-1 leading-relaxed">
            Pengajuan verifikasi dan legalisir transkrip serta ijazah secara digital melalui loket akademik Polsri.
          </p>
        </div>
      </div>

      <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex items-start gap-4">
        <div class="w-12 h-12 rounded-2xl bg-slate-100 text-[#005BAC] flex items-center justify-center shrink-0 border border-slate-200">
          <span class="material-symbols-outlined text-[26px]">work</span>
        </div>
        <div>
          <h4 class="text-base font-bold text-slate-900">Bursa Kerja &amp; Karir</h4>
          <p class="text-xs text-slate-500 mt-1 leading-relaxed">
            Akses informasi rekrutmen kerja eksklusif dari ratusan mitra industri terkemuka bersama UPT Karir Polsri.
          </p>
        </div>
      </div>

      <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex items-start gap-4">
        <div class="w-12 h-12 rounded-2xl bg-slate-100 text-[#005BAC] flex items-center justify-center shrink-0 border border-slate-200">
          <span class="material-symbols-outlined text-[26px]">diversity_3</span>
        </div>
        <div>
          <h4 class="text-base font-bold text-slate-900">50.000+ Alumni</h4>
          <p class="text-xs text-slate-500 mt-1 leading-relaxed">
            Jejaring alumni tangguh yang tersebar di berbagai sektor industri nasional dan internasional.
          </p>
        </div>
      </div>

    </section>

    <!-- Helpdesk Banner -->
    <section class="w-full bg-slate-900 text-white rounded-3xl p-6 sm:p-9 shadow-md flex flex-col md:flex-row items-center justify-between gap-6">
      <div class="flex items-center gap-4">
        <div class="w-14 h-14 rounded-2xl bg-[#005BAC] text-white flex items-center justify-center shrink-0 shadow-sm">
          <span class="material-symbols-outlined text-[32px]">support_agent</span>
        </div>
        <div>
          <h3 class="text-lg font-bold text-white">Butuh Bantuan Seputar IKA atau Tracer Study?</h3>
          <p class="text-xs text-slate-300 mt-0.5">Hubungi Subbag Kemahasiswaan &amp; Alumni Politeknik Negeri Sriwijaya.</p>
        </div>
      </div>
      <div class="flex items-center gap-3 shrink-0">
        <a class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-xs font-bold text-slate-200 border border-slate-700 transition" href="mailto:kemahasiswaan@polsri.ac.id">
          Email Dukungan
        </a>
        <a class="px-5 py-2.5 rounded-xl bg-[#005BAC] hover:bg-[#004D91] text-xs font-black text-white transition" href="tel:0711353414">
          Hubungi Kampus
        </a>
      </div>
    </section>

  </div>
</div>

<?= $this->endSection() ?>
