<?php
// app/Views/auth/login.php
// Halaman mandiri (tidak memakai layout)

helper(['form','url','security']);

/** Resolver aset relatif (mencari di /public jika perlu) */
$asset = function (string $path): string {
    $p = ltrim($path, '/');
    if ($p === '') return '';
    $root = rtrim(FCPATH, '/\\') . DIRECTORY_SEPARATOR;
    $abs1 = $root . $p;
    $abs2 = $root . 'public' . DIRECTORY_SEPARATOR . $p;
    if (is_file($abs1)) return base_url($p);
    if (is_file($abs2)) return base_url('public/' . $p);
    return '';
};

$logoSrc = $asset('img/logo-polsri.png') ?: base_url('img/logo-polsri.png');

// Ambil pesan/eror dari session (jika ada)
$errors   = session('errors') ?? [];
$flashErr = session('error')  ?? null;
$flashOk  = session('message') ?? (session('success') ?? null);
?>
<!DOCTYPE html>
<html class="h-full" lang="id">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Masuk Akun - Portal Kemahasiswaan Politeknik Negeri Sriwijaya</title>
  
  <!-- Google Fonts: Plus Jakarta Sans -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  
  <!-- Tailwind CSS CDN with forms and container queries -->
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  
  <!-- Tailwind Configuration -->
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['"Plus Jakarta Sans"', 'sans-serif'],
          },
          colors: {
            polsri: {
              yellow: '#ffcc00',
              yellowHover: '#e6b800',
              yellowDark: '#cc9900',
              navy: '#0d1b2a',
              navyLight: '#1b2d48',
              slateBg: '#f8fafc',
            }
          }
        }
      }
    };
  </script>

  <!-- Custom Typography & Micro-interactions Style -->
  <style data-purpose="typography">
    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      -webkit-font-smoothing: antialiased;
    }
  </style>

  <!-- Custom Background Ambient Glow Style -->
  <link rel="stylesheet" href="<?= base_url('css/luxury-motion.css') ?>?v=1">
  <script>
    if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      document.documentElement.classList.add('lux-ready');
    }
  </script>
  <style data-purpose="ambient-decor">
    .glow-yellow {
      background: radial-gradient(circle, rgba(255, 204, 0, 0.18) 0%, rgba(255, 204, 0, 0) 70%);
    }
    .glow-blue {
      background: radial-gradient(circle, rgba(30, 64, 175, 0.08) 0%, rgba(30, 64, 175, 0) 70%);
    }
    .grid-pattern {
      background-size: 32px 32px;
      background-image: 
        linear-gradient(to right, rgba(148, 163, 184, 0.07) 1px, transparent 1px),
        linear-gradient(to bottom, rgba(148, 163, 184, 0.07) 1px, transparent 1px);
    }
  </style>
</head>

<body class="min-h-full flex flex-col justify-between bg-slate-50 text-slate-800 relative selection:bg-[#ffcc00] selection:text-slate-900">
  <?= view('partials/polsri_loader') ?>

  <!-- BEGIN: AmbientBackground -->
  <div aria-hidden="true" class="fixed inset-0 pointer-events-none z-0 overflow-hidden">
    <div class="hero-blob absolute -top-32 -left-32 w-96 h-96 glow-yellow rounded-full blur-3xl"></div>
    <div class="hero-blob absolute top-1/4 -right-36 w-[480px] h-[480px] glow-blue rounded-full blur-3xl" style="animation-delay: -5s;"></div>
    <div class="hero-blob absolute -bottom-24 left-1/3 w-[450px] h-[450px] glow-yellow rounded-full blur-3xl opacity-60" style="animation-delay: -9s;"></div>
    <div class="absolute inset-0 grid-pattern"></div>
  </div>
  <!-- END: AmbientBackground -->

  <!-- BEGIN: NavigationBar -->
  <header class="relative z-10 w-full px-6 py-5 border-b border-slate-200/60 bg-white/70 backdrop-blur-md">
    <div class="max-w-6xl mx-auto flex items-center justify-between">
      <a href="<?= base_url() ?>" class="flex items-center gap-3 group">
        <img alt="Logo Resmi Politeknik Negeri Sriwijaya" class="w-9 h-9 object-contain drop-shadow-sm" src="<?= esc($logoSrc) ?>">
        <div class="border-l border-slate-200 pl-3">
          <span class="text-xs font-bold uppercase tracking-wider text-slate-900 block leading-tight">Politeknik Negeri Sriwijaya</span>
          <span class="text-[11px] text-slate-500 font-medium">Layanan Kemahasiswaan Terpadu</span>
        </div>
      </a>
      <a class="text-xs font-semibold text-slate-600 hover:text-slate-900 transition-colors flex items-center gap-1.5 py-1.5 px-3 rounded-lg hover:bg-slate-100/80" href="<?= base_url() ?>">
        <svg aria-hidden="true" class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path d="M10 19l-7-7m0 0l7-7m-7 7h18" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
        </svg>
        <span>Kembali ke Beranda</span>
      </a>
    </div>
  </header>
  <!-- END: NavigationBar -->

  <!-- BEGIN: MainContent -->
  <main class="relative z-10 flex-1 flex items-center justify-center px-4 py-10 sm:px-6">
    <div class="w-full max-w-md space-y-6" data-lux-hero style="--lux-delay: 80ms;">
      <div class="bg-white/95 backdrop-blur-sm rounded-2xl border border-slate-200/80 shadow-xl shadow-slate-200/50 p-8 transition-all" data-purpose="login-card-container">
        <!-- Header: Logo, Title & Subtitle -->
        <div class="text-center mb-8">
          <div class="inline-flex items-center justify-center w-20 h-20 mb-4 rounded-2xl bg-gradient-to-b from-yellow-50 to-white border border-yellow-100 shadow-sm">
            <img alt="Logo Polsri" class="w-16 h-16 object-contain" src="<?= esc($logoSrc) ?>">
          </div>
          <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Masuk Akun</h1>
          <p class="mt-2 text-xs sm:text-sm text-slate-500 leading-relaxed max-w-[320px] mx-auto">
            Silakan autentikasi menggunakan akun SSO / Mahasiswa Polsri untuk melanjutkan.
          </p>
        </div>

        <!-- Alert Error / Success -->
        <?php if($flashErr): ?>
          <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 p-3 text-xs text-rose-700 flex items-center gap-2">
            <svg class="w-4 h-4 flex-shrink-0 text-rose-500" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
            </svg>
            <span><?= esc($flashErr) ?></span>
          </div>
        <?php endif; ?>
        <?php if($flashOk): ?>
          <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 p-3 text-xs text-emerald-700 flex items-center gap-2">
            <svg class="w-4 h-4 flex-shrink-0 text-emerald-500" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
            </svg>
            <span><?= esc($flashOk) ?></span>
          </div>
        <?php endif; ?>

        <!-- Form Elements -->
        <form action="<?= base_url('login') ?>" class="space-y-5" method="POST">
          <?= csrf_field() ?>

          <!-- Input NIM / NIP / Email -->
          <div class="space-y-1.5">
            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700" for="identity">
              NIM / NIP / Email Mahasiswa
            </label>
            <div class="relative rounded-xl">
              <input class="w-full px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 bg-slate-50 border border-slate-200 rounded-xl transition duration-150 ease-in-out focus:outline-none focus:bg-white focus:border-[#ffcc00] focus:ring-4 focus:ring-[#ffcc00]/20" 
                     id="identity" 
                     name="email" 
                     value="<?= esc(old('email') ?: old('identity')) ?>" 
                     placeholder="2104030xxx atau nama@polsri.ac.id" 
                     required 
                     type="text">
            </div>
          </div>

          <!-- Input Kata Sandi -->
          <div class="space-y-1.5">
            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700" for="password">
              Kata Sandi
            </label>
            <div class="relative rounded-xl">
              <input class="w-full pl-4 pr-11 py-3 text-sm text-slate-900 placeholder:text-slate-400 bg-slate-50 border border-slate-200 rounded-xl transition duration-150 ease-in-out focus:outline-none focus:bg-white focus:border-[#ffcc00] focus:ring-4 focus:ring-[#ffcc00]/20" 
                     id="password" 
                     name="password" 
                     placeholder="Masukkan kata sandi akun Anda" 
                     required 
                     type="password">
              
              <!-- Password Toggle Visibility Button -->
              <button aria-label="Lihat kata sandi" class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-slate-600 transition-colors focus:outline-none" data-purpose="password-toggle" id="togglePassword" type="button">
                <!-- Eye Icon (Default) -->
                <svg aria-hidden="true" class="w-5 h-5" fill="none" id="eyeIcon" stroke="currentColor" viewBox="0 0 24 24">
                  <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                  <path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                </svg>
                <!-- Eye Slash Icon (Hidden) -->
                <svg aria-hidden="true" class="w-5 h-5 hidden" fill="none" id="eyeSlashIcon" stroke="currentColor" viewBox="0 0 24 24">
                  <path d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                </svg>
              </button>
            </div>
          </div>

          <!-- Remember Me & Forgot Password Row -->
          <div class="flex items-center justify-between text-xs pt-1">
            <label class="flex items-center gap-2 cursor-pointer select-none">
              <input class="w-4 h-4 rounded border-slate-300 text-[#ffcc00] focus:ring-[#ffcc00] focus:ring-offset-0 cursor-pointer" id="remember" name="remember" type="checkbox" <?= old('remember') ? 'checked' : '' ?>>
              <span class="text-slate-600 font-medium">Ingat saya</span>
            </label>
            <a class="font-semibold text-slate-700 hover:text-[#cc9900] transition-colors focus:outline-none focus:underline" href="#">
              Lupa kata sandi?
            </a>
          </div>

          <!-- CTA Submit Button -->
          <button class="lux-sheen w-full flex items-center justify-center gap-2 py-3.5 px-6 rounded-xl font-bold text-slate-950 bg-[#ffcc00] hover:bg-[#e6b800] active:scale-[0.99] shadow-md shadow-yellow-200/50 hover:shadow-lg transition-all duration-200 text-sm mt-3 group" data-purpose="submit-login-button" type="submit">
            <span>Masuk Sekarang</span>
            <svg aria-hidden="true" class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path d="M14 5l7 7m0 0l-7 7m7-7H3" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"></path>
            </svg>
          </button>
        </form>

        <!-- SSO / Helpdesk Divider Notice -->
        <div class="mt-7 pt-6 border-t border-slate-100 text-center">
          <p class="text-xs text-slate-500">
            Mengalami kendala akun? 
            <a class="font-bold text-slate-800 hover:text-[#cc9900] underline transition-colors" href="mailto:kemahasiswaan@polsri.ac.id">
              Hubungi Helpdesk Kemahasiswaan
            </a>
          </p>
        </div>
      </div>
    </div>
  </main>
  <!-- END: MainContent -->

  <!-- BEGIN: MainFooter -->
  <footer class="relative z-10 w-full py-6 px-4 border-t border-slate-200/60 bg-white/40 text-center text-xs text-slate-500">
    <div class="max-w-4xl mx-auto space-y-2">
      <div class="flex flex-wrap items-center justify-center gap-x-4 gap-y-1 font-medium text-slate-600">
        <a class="hover:text-slate-900 transition-colors" href="<?= base_url('download') ?>">Panduan Layanan</a>
        <span class="text-slate-300">•</span>
        <a class="hover:text-slate-900 transition-colors" href="#">Kebijakan Privasi</a>
        <span class="text-slate-300">•</span>
        <a class="hover:text-slate-900 transition-colors" href="#">Syarat &amp; Ketentuan</a>
        <span class="text-slate-300">•</span>
        <a class="hover:text-slate-900 transition-colors" href="<?= base_url('kontak') ?>">Kontak Polsri</a>
      </div>
      <p class="text-slate-400">
        © <?= date('Y') ?> Bagian Kemahasiswaan – Politeknik Negeri Sriwijaya. Seluruh hak cipta dilindungi.
      </p>
    </div>
  </footer>
  <!-- END: MainFooter -->

  <!-- BEGIN: InteractiveScripts -->
  <script data-purpose="password-visibility">
    document.addEventListener('DOMContentLoaded', function () {
      const revealLogin = () => document.documentElement.classList.add('lux-hero-in');
      window.addEventListener('polsri:loaded', () => window.requestAnimationFrame(revealLogin), { once: true });
      setTimeout(revealLogin, 900);

      const toggleBtn = document.getElementById('togglePassword');
      const passwordInput = document.getElementById('password');
      const eyeIcon = document.getElementById('eyeIcon');
      const eyeSlashIcon = document.getElementById('eyeSlashIcon');

      if (toggleBtn && passwordInput) {
        toggleBtn.addEventListener('click', function () {
          const isPassword = passwordInput.type === 'password';
          passwordInput.type = isPassword ? 'text' : 'password';
          
          if (isPassword) {
            eyeIcon.classList.add('hidden');
            eyeSlashIcon.classList.remove('hidden');
            toggleBtn.setAttribute('aria-label', 'Sembunyikan kata sandi');
          } else {
            eyeIcon.classList.remove('hidden');
            eyeSlashIcon.classList.add('hidden');
            toggleBtn.setAttribute('aria-label', 'Lihat kata sandi');
          }
        });
      }
    });
  </script>
  <!-- END: InteractiveScripts -->

</body>
</html>
