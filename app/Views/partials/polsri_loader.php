<!-- Polsri Loading Screen -->
<style>
  #polsriLoader {
    position: fixed;
    inset: 0;
    z-index: 99999;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    background: rgba(255, 255, 255, 0.96);
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
    opacity: 1;
    visibility: visible;
    transition: opacity 0.28s ease, visibility 0.28s ease;
  }
  #polsriLoader.is-hidden {
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
  }
  .polsri-loader-ring-wrap {
    position: relative;
    width: 92px;
    height: 92px;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .polsri-loader-ring {
    position: absolute;
    inset: 0;
    border-radius: 9999px;
    border: 3px solid #e2e8f0;
    border-top-color: #005BAC;
    border-right-color: #005BAC;
    animation: polsriSpin 0.9s linear infinite;
  }
  .polsri-loader-logo {
    width: 54px;
    height: 54px;
    object-fit: contain;
    animation: polsriPulse 1.6s ease-in-out infinite;
  }
  .polsri-loader-title {
    margin-top: 16px;
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: #0f172a;
    font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
  }
  .polsri-loader-sub {
    margin-top: 4px;
    font-size: 12px;
    font-weight: 500;
    color: #64748b;
    font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
  }
  @keyframes polsriSpin {
    to { transform: rotate(360deg); }
  }
  @keyframes polsriPulse {
    0%, 100% { transform: scale(1); opacity: 1; }
    50% { transform: scale(0.94); opacity: 0.85; }
  }
</style>

<div id="polsriLoader" role="status" aria-live="polite" aria-label="Memuat halaman">
  <div class="polsri-loader-ring-wrap">
    <div class="polsri-loader-ring"></div>
    <img
      src="<?= base_url('img/logo-polsri.png') ?>"
      alt="Logo Polsri"
      class="polsri-loader-logo"
      onerror="this.style.display='none'"
    >
  </div>
  <div class="polsri-loader-title">Politeknik Negeri Sriwijaya</div>
  <div id="polsriLoaderText" class="polsri-loader-sub">Memuat...</div>
</div>

<script>
  (function () {
    const loader = document.getElementById('polsriLoader');
    const loaderText = document.getElementById('polsriLoaderText');
    if (!loader) return;

    window.showPolsriLoader = function (text) {
      if (loaderText && text) loaderText.textContent = text;
      loader.classList.remove('is-hidden');
    };

    window.hidePolsriLoader = function () {
      loader.classList.add('is-hidden');
    };

    // Hide on initial load (with safety fallback so slow assets never block UI)
    window.addEventListener('load', function () {
      setTimeout(window.hidePolsriLoader, 150);
    });
    if (document.readyState === 'complete') {
      setTimeout(window.hidePolsriLoader, 150);
    } else {
      setTimeout(window.hidePolsriLoader, 2200);
    }

    // Always restore cleanly on browser Back/Forward navigation
    window.addEventListener('pageshow', function () {
      window.hidePolsriLoader();
    });

    // Show loader on internal link navigation
    document.addEventListener('click', function (e) {
      const link = e.target.closest('a[href]');
      if (!link) return;
      if (e.defaultPrevented || e.ctrlKey || e.metaKey || e.shiftKey || e.altKey || e.button !== 0) return;

      const href = link.getAttribute('href') || '';
      if (
        !href ||
        href.startsWith('#') ||
        href.startsWith('javascript:') ||
        href.startsWith('mailto:') ||
        href.startsWith('tel:') ||
        link.hasAttribute('download') ||
        (link.getAttribute('target') && link.getAttribute('target') !== '_self')
      ) {
        return;
      }

      try {
        const targetUrl = new URL(link.href, window.location.href);
        if (targetUrl.origin !== window.location.origin) return;
        if (targetUrl.href === window.location.href) return;
        window.showPolsriLoader('Memuat halaman...');
      } catch (_) {}
    });

    // Show loader on normal form submissions (skip forms awaiting custom confirmation modal)
    document.addEventListener('submit', function (e) {
      const form = e.target;
      if (!form || e.defaultPrevented) return;
      if (form.hasAttribute('data-confirm')) return;
      if (form.getAttribute('target') === '_blank') return;
      window.showPolsriLoader('Memproses data...');
    });
  })();
</script>
