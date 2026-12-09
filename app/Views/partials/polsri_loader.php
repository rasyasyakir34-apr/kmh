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
    background: radial-gradient(circle at 50% 42%, rgba(255, 255, 255, 0.99) 0%, rgba(248, 250, 252, 0.97) 100%);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    opacity: 1;
    visibility: visible;
    transform: scale(1);
    transition: opacity 0.42s cubic-bezier(0.22, 1, 0.36, 1),
                transform 0.42s cubic-bezier(0.22, 1, 0.36, 1),
                visibility 0.42s ease;
    /* Fallback CSS murni agar layar tidak pernah terkunci bila JS lambat atau gagal */
    animation: polsriLoaderFailSafe 0.35s ease 1.8s forwards;
  }
  @keyframes polsriLoaderFailSafe {
    to {
      opacity: 0;
      visibility: hidden;
      pointer-events: none;
    }
  }
  #polsriLoader.is-hidden {
    opacity: 0;
    transform: scale(1.025);
    visibility: hidden;
    pointer-events: none;
    animation: none;
  }
  .polsri-loader-ring-wrap {
    position: relative;
    width: 96px;
    height: 96px;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .polsri-loader-ring-wrap::before {
    content: "";
    position: absolute;
    inset: -14px;
    border-radius: 9999px;
    background: radial-gradient(circle, rgba(245, 158, 11, 0.16) 0%, rgba(0, 91, 172, 0.08) 45%, transparent 72%);
    animation: polsriPulse 2.2s ease-in-out infinite;
  }
  .polsri-loader-ring {
    position: absolute;
    inset: 0;
    border-radius: 9999px;
    border: 2.5px solid rgba(226, 232, 240, 0.85);
    border-top-color: #005BAC;
    border-right-color: #005BAC;
    animation: polsriSpin 0.95s cubic-bezier(0.55, 0.15, 0.45, 0.85) infinite;
  }
  .polsri-loader-ring-inner {
    position: absolute;
    inset: 7px;
    border-radius: 9999px;
    border: 2px solid transparent;
    border-bottom-color: #F59E0B;
    border-left-color: rgba(245, 158, 11, 0.5);
    animation: polsriSpinReverse 1.35s linear infinite;
  }
  .polsri-loader-logo {
    position: relative;
    z-index: 1;
    width: 52px;
    height: 52px;
    object-fit: contain;
    animation: polsriPulse 1.8s ease-in-out infinite;
  }
  .polsri-loader-title {
    margin-top: 18px;
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    color: #0f172a;
    font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
  }
  .polsri-loader-sub {
    margin-top: 5px;
    font-size: 12px;
    font-weight: 500;
    color: #64748b;
    font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
  }
  @keyframes polsriSpin {
    to { transform: rotate(360deg); }
  }
  @keyframes polsriSpinReverse {
    to { transform: rotate(-360deg); }
  }
  @keyframes polsriPulse {
    0%, 100% { transform: scale(1); opacity: 1; }
    50% { transform: scale(0.95); opacity: 0.88; }
  }
</style>

<noscript><style>#polsriLoader{display:none!important;}</style></noscript>

<div id="polsriLoader" role="status" aria-live="polite" aria-label="Memuat halaman">
  <div class="polsri-loader-ring-wrap">
    <div class="polsri-loader-ring" aria-hidden="true"></div>
    <div class="polsri-loader-ring-inner" aria-hidden="true"></div>
    <img
      src="<?= base_url('img/logo-polsri.png') ?>"
      alt="Logo Politeknik Negeri Sriwijaya"
      width="54"
      height="54"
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
      loader.style.animation = 'none';
      loader.classList.remove('is-hidden');
    };

    window.hidePolsriLoader = function () {
      if (!loader.classList.contains('is-hidden')) {
        loader.classList.add('is-hidden');
        window.dispatchEvent(new CustomEvent('polsri:loaded'));
      }
    };

    // Segera sembunyikan saat DOM siap agar aset eksternal lambat tidak menahan tampilan halaman
    if (document.readyState !== 'loading') {
      setTimeout(window.hidePolsriLoader, 80);
    } else {
      document.addEventListener('DOMContentLoaded', function () {
        setTimeout(window.hidePolsriLoader, 80);
      });
      window.addEventListener('load', window.hidePolsriLoader);
      setTimeout(window.hidePolsriLoader, 1500);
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
