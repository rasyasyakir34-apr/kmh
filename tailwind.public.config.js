/**
 * Tailwind CSS — konfigurasi SITUS PUBLIK
 * ------------------------------------------------------------------
 * Dipakai untuk layout publik (app/Views/layout/main.php + semua view
 * yang meng-extend-nya). Menghasilkan: public/css/tailwind.css
 *
 * Catatan: warna polsri ditulis sebagai nilai hex literal (bukan CSS
 * variable) supaya modifier opacity Tailwind (mis. `from-polsri-600/10`,
 * `bg-polsrigold/90`) benar-benar bekerja. `--polsri-*` di dalam
 * layout/main.php tetap ada untuk kelas kustom (.bg-polsri, dll).
 */
module.exports = {
  darkMode: 'class',
  content: [
    './app/Views/**/*.php',
    './app/Controllers/**/*.php',
    './app/Helpers/**/*.php',
  ],
  theme: {
    extend: {
      fontFamily: {
        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
      },
      colors: {
        polsri: {
          50: '#eaf2ff',
          100: '#d6e6ff',
          600: '#0066FF',
          700: '#0052CC',
          800: '#003D99',
        },
        polsrigold: '#F4B223',
      },
      boxShadow: {
        soft: '0 8px 30px -12px rgb(2 6 23 / .18)',
        lift: '0 18px 50px -24px rgb(2 6 23 / .28)',
      },
    },
  },
  plugins: [
    require('@tailwindcss/typography'),
    require('@tailwindcss/forms'),
  ],
};
