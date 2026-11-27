/**
 * Optimasi aset gambar (sekali jalan / saat aset berubah).
 * ------------------------------------------------------------------
 * - public/img/logo-polsri.png        -> PNG palet (256 warna), ukuran tetap
 * - public/images/premium-hero-bg.png -> JPEG teroptimasi (premium-hero-bg.jpg)
 *
 * Asli disimpan di writable/_originals/ (tidak disajikan ke publik).
 *
 * Jalankan:  node tools/optimize-images.js
 * (butuh devDependency "sharp" — npm install)
 */
const path = require('path');
const fs = require('fs');
const sharp = require('sharp');

const root = path.resolve(__dirname, '..');
const backups = path.join(root, 'writable', '_originals');
fs.mkdirSync(backups, { recursive: true });

function backup(p) {
  const dest = path.join(backups, path.basename(p));
  if (fs.existsSync(p) && !fs.existsSync(dest)) fs.copyFileSync(p, dest);
}

const kb = (n) => (n / 1024).toFixed(1) + ' KB';

(async () => {
  // 1) Logo (RGBA, dimensi dipertahankan agar tetap layak untuk gambar OG)
  const logo = path.join(root, 'public/img/logo-polsri.png');
  backup(logo);
  const logoBuf = await sharp(logo)
    .png({ palette: true, quality: 90, colours: 256, effort: 10, compressionLevel: 9 })
    .toBuffer();
  fs.writeFileSync(logo, logoBuf);
  console.log('logo-polsri.png  ->', kb(logoBuf.length));

  // 2) Hero background (fotografis, tanpa alpha) -> JPEG
  const hero = path.join(root, 'public/images/premium-hero-bg.png');
  const heroOut = path.join(root, 'public/images/premium-hero-bg.jpg');
  if (fs.existsSync(hero)) {
    backup(hero);
    const heroBuf = await sharp(hero)
      .jpeg({ quality: 82, mozjpeg: true, progressive: true })
      .toBuffer();
    fs.writeFileSync(heroOut, heroBuf);
    console.log('premium-hero-bg.jpg ->', kb(heroBuf.length));
  } else {
    console.log('premium-hero-bg.png tidak ditemukan (dilewati).');
  }
})();
