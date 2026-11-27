/**
 * Tailwind CSS — konfigurasi PANEL ADMIN + AUTH
 * ------------------------------------------------------------------
 * Dipakai untuk layout/admin.php, auth/login.php, dan welcome_message.php.
 * Menghasilkan: public/css/tailwind-app.css
 *
 * Sengaja TIDAK mengaktifkan plugin typography/forms dan memakai
 * darkMode default (media) agar sama persis dengan konfigurasi yang
 * sebelumnya dipasang lewat CDN di halaman admin/login.
 */
module.exports = {
  content: [
    './app/Views/**/*.php',
    './app/Controllers/**/*.php',
    './app/Helpers/**/*.php',
  ],
  theme: {
    extend: {
      colors: {
        polsri: '#005BAC',
        'polsri-600': '#0a4f90',
        'polsri-700': '#083e70',
      },
      boxShadow: {
        soft: '0 10px 20px -10px rgba(2,6,23,.10), 0 6px 12px -8px rgba(2,6,23,.06)',
        soft2: '0 1px 2px rgba(15,23,42,.06), 0 8px 20px -12px rgba(15,23,42,.12)',
      },
    },
  },
  plugins: [],
};
