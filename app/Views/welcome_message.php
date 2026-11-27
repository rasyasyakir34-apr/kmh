<!doctype html>
<html lang="en" class="scroll-smooth">
<head>
  <meta charset="utf-8">
  <title>Welcome • CodeIgniter 4</title>
  <meta name="description" content="The small framework with powerful features">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="shortcut icon" type="image/png" href="/favicon.ico">

  <!-- Tailwind CSS (hasil build) -->
  <link rel="stylesheet" href="<?= base_url('public/css/tailwind-app.css') ?>">

  <meta name="color-scheme" content="light dark">
</head>

<body class="min-h-screen bg-slate-50 text-slate-800">

  <!-- Background subtle -->
  <div class="fixed inset-0 -z-10">
    <div class="absolute inset-0 bg-gradient-to-b from-white via-slate-50 to-slate-100"></div>
    <div class="absolute -top-24 -right-24 w-[360px] h-[360px] rounded-full bg-indigo-200/20 blur-3xl"></div>
    <div class="absolute -bottom-28 -left-24 w-[420px] h-[420px] rounded-full bg-violet-200/20 blur-3xl"></div>
  </div>

  <!-- HEADER -->
  <header class="sticky top-0 z-40 bg-white/85 backdrop-blur border-b border-slate-200">
    <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between gap-3">

      <!-- Brand -->
      <div class="flex items-center gap-3">
        <a href="https://codeigniter.com" target="_blank" rel="noopener"
           class="inline-flex items-center justify-center h-9 w-9 rounded-lg bg-slate-900 text-white text-xs font-bold">
          CI
        </a>
        <div class="leading-tight">
          <div class="text-sm font-extrabold text-slate-900">CodeIgniter 4</div>
          <div class="text-[11px] text-slate-500">Welcome page</div>
        </div>
      </div>

      <!-- Desktop Nav -->
      <nav class="hidden md:flex items-center gap-1 text-sm">
        <a href="#home"
           class="px-3 py-2 rounded-lg text-slate-600 hover:text-slate-900 hover:bg-slate-100">
          Home
        </a>
        <a href="https://codeigniter.com/user_guide/" target="_blank" rel="noopener"
           class="px-3 py-2 rounded-lg text-slate-600 hover:text-slate-900 hover:bg-slate-100">
          Docs
        </a>
        <a href="https://forum.codeigniter.com/" target="_blank" rel="noopener"
           class="px-3 py-2 rounded-lg text-slate-600 hover:text-slate-900 hover:bg-slate-100">
          Community
        </a>
        <a href="https://codeigniter.com/contribute" target="_blank" rel="noopener"
           class="px-3 py-2 rounded-lg text-slate-600 hover:text-slate-900 hover:bg-slate-100">
          Contribute
        </a>
      </nav>

      <!-- Mobile Toggle -->
      <button id="menuToggle"
              class="md:hidden inline-flex items-center justify-center h-9 w-9 rounded-lg
                     border border-slate-200 bg-white hover:bg-slate-50 text-slate-700"
              aria-label="Toggle menu">
        <span class="text-lg leading-none">≡</span>
      </button>
    </div>

    <!-- Mobile Menu -->
    <div id="mobileMenu" class="md:hidden hidden border-t border-slate-200 bg-white">
      <div class="max-w-6xl mx-auto px-4 py-3 grid gap-1 text-sm">
        <a href="#home" class="px-3 py-2 rounded-lg text-slate-600 hover:bg-slate-50">Home</a>
        <a href="https://codeigniter.com/user_guide/" target="_blank" rel="noopener"
           class="px-3 py-2 rounded-lg text-slate-600 hover:bg-slate-50">Docs</a>
        <a href="https://forum.codeigniter.com/" target="_blank" rel="noopener"
           class="px-3 py-2 rounded-lg text-slate-600 hover:bg-slate-50">Community</a>
        <a href="https://codeigniter.com/contribute" target="_blank" rel="noopener"
           class="px-3 py-2 rounded-lg text-slate-600 hover:bg-slate-50">Contribute</a>
      </div>
    </div>
  </header>

  <!-- HERO -->
  <main id="home" class="max-w-6xl mx-auto px-4 pt-10 pb-8">
    <section class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 sm:p-10">
      <div class="max-w-3xl">
        <div class="inline-flex items-center px-2.5 py-1 rounded-full
                    bg-slate-100 text-slate-700 text-[10px] font-semibold tracking-wide">
          VERSION <?= CodeIgniter\CodeIgniter::CI_VERSION ?>
        </div>

        <h1 class="mt-3 text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
          Welcome to CodeIgniter 4
        </h1>
        <p class="mt-2 text-sm sm:text-base text-slate-600">
          The small framework with powerful features.
          This page is a clean Tailwind-based replacement for the default starter view.
        </p>

        <div class="mt-6 flex flex-wrap gap-2">
          <a href="https://codeigniter.com/user_guide/" target="_blank" rel="noopener"
             class="inline-flex items-center px-4 py-2 rounded-xl
                    bg-slate-900 text-white text-xs sm:text-sm font-semibold hover:bg-slate-800">
            Read the User Guide
          </a>
          <a href="https://codeigniter.com" target="_blank" rel="noopener"
             class="inline-flex items-center px-4 py-2 rounded-xl
                    border border-slate-200 bg-white text-slate-800
                    text-xs sm:text-sm font-semibold hover:bg-slate-50">
            Official Site
          </a>
        </div>
      </div>
    </section>

    <!-- ABOUT -->
    <section class="mt-6 grid lg:grid-cols-3 gap-4">
      <div class="bg-white border border-slate-200 rounded-2xl p-5">
        <h2 class="text-sm font-bold text-slate-900">About this page</h2>
        <p class="mt-1 text-xs sm:text-sm text-slate-600">
          The page you are looking at is generated dynamically by CodeIgniter.
        </p>
      </div>

      <div class="bg-white border border-slate-200 rounded-2xl p-5">
        <h2 class="text-sm font-bold text-slate-900">Edit location</h2>
        <p class="mt-1 text-xs sm:text-sm text-slate-600">
          You can modify this file at:
        </p>
        <div class="mt-2 rounded-xl border border-slate-200 bg-slate-50 p-3 text-xs font-mono text-slate-700">
          app/Views/welcome_message.php
        </div>
      </div>

      <div class="bg-white border border-slate-200 rounded-2xl p-5">
        <h2 class="text-sm font-bold text-slate-900">Controller</h2>
        <p class="mt-1 text-xs sm:text-sm text-slate-600">
          The corresponding controller is:
        </p>
        <div class="mt-2 rounded-xl border border-slate-200 bg-slate-50 p-3 text-xs font-mono text-slate-700">
          app/Controllers/Home.php
        </div>
      </div>
    </section>

    <!-- NEXT STEPS -->
    <section class="mt-6 bg-white border border-slate-200 rounded-2xl p-6">
      <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
        <div>
          <h2 class="text-base font-extrabold text-slate-900">Go further</h2>
          <p class="text-xs sm:text-sm text-slate-600 mt-1">
            Useful links to learn, discuss, and contribute.
          </p>
        </div>
        <div class="flex flex-wrap gap-2">
          <a href="https://codeigniter.com/user_guide/" target="_blank" rel="noopener"
             class="px-3 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-semibold">
            User Guide
          </a>
          <a href="https://forum.codeigniter.com/" target="_blank" rel="noopener"
             class="px-3 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-semibold">
            Forum
          </a>
          <a href="https://codeigniter.com/contribute" target="_blank" rel="noopener"
             class="px-3 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-semibold">
            Contribute
          </a>
        </div>
      </div>
    </section>
  </main>

  <!-- FOOTER -->
  <footer class="mt-6">
    <div class="bg-slate-900 text-slate-100">
      <div class="max-w-6xl mx-auto px-4 py-6 text-center text-xs">
        <p>Page rendered in {elapsed_time} seconds using {memory_usage} MB of memory.</p>
        <p class="mt-1">Environment: <?= ENVIRONMENT ?></p>
      </div>
    </div>
    <div class="bg-slate-950 text-slate-400">
      <div class="max-w-6xl mx-auto px-4 py-3 text-center text-[11px]">
        &copy; <?= date('Y') ?> CodeIgniter Foundation. Released under the MIT license.
      </div>
    </div>
  </footer>

  <!-- Small JS for mobile menu -->
  <script {csp-script-nonce}>
    const btn = document.getElementById('menuToggle');
    const menu = document.getElementById('mobileMenu');
    if (btn && menu) {
      btn.addEventListener('click', () => {
        menu.classList.toggle('hidden');
      });
    }
  </script>

</body>
</html>
