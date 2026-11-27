#!/usr/bin/env bash
# =============================================================================
#  Build paket ZIP siap-upload untuk hosting (cPanel / FTP).
# =============================================================================
#  Menghasilkan: dist/kmh-hosting-YYYYMMDD-HHMM.zip (+ .sha256)
#
#  Isi ZIP berada di ROOT arsip (tanpa folder pembungkus) sehingga di
#  cPanel cukup: upload -> Extract di document root. Tidak perlu memindah.
#
#  Paket berisi SELURUH aplikasi yang dibutuhkan runtime:
#    app/ public/ vendor/ uploads/ writable/(kosong) index.php .htaccess .env.example ...
#
#  Yang DIKECUALIKAN (hanya untuk dev):
#    .env  tools/(kecuali)  node_modules/  tests/  dist/
#    berkas konfigurasi Tailwind dev + package*.json
#    isi writable/{cache,logs,session,debugbar,quarantine} + writable/_originals
#
#  Pemakaian:
#    ./tools/build-package.sh              # sertakan vendor/ (default)
#    ./tools/build-package.sh --no-vendor  # tanpa vendor/ (pasang via composer di server)
# =============================================================================
set -euo pipefail

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
cd "$ROOT"

WITH_VENDOR=true
for a in "$@"; do
  case "$a" in
    --no-vendor) WITH_VENDOR=false ;;
    -h|--help) sed -n '2,22p' "$0"; exit 0 ;;
    *) echo "Argumen tidak dikenal: $a" >&2; exit 2 ;;
  esac
done

# CSS wajib sudah ter-build
if [ ! -f public/css/tailwind.css ] || [ ! -f public/css/tailwind-app.css ]; then
  echo "!! public/css/*.css belum ada. Jalankan dulu: npm run build:css" >&2
  exit 1
fi
if [ ! -f .env.example ]; then
  echo "!! .env.example tidak ditemukan." >&2
  exit 1
fi

STAMP="$(date +%Y%m%d-%H%M)"
NAME="kmh-hosting-${STAMP}"
TMPBASE="${TMPDIR:-/tmp}"
STAGE="${TMPBASE%/}/${NAME}"
OUT="$ROOT/dist"

rm -rf "$STAGE"
mkdir -p "$STAGE"

echo ">> Menyalin berkas ke staging..."
EXCLUDES=(
  ".env"
  ".git/"
  ".DS_Store"
  "dist/"
  "node_modules/"
  "tools/"
  "tests/"
  "package.json"
  "package-lock.json"
  "tailwind.public.config.js"
  "tailwind.app.config.js"
  "writable/cache/"
  "writable/logs/"
  "writable/session/"
  "writable/debugbar/"
  "writable/quarantine/"
  "writable/_originals/"
  "audit_report.md"
  ".htaccess_old"
  "phpunit.xml.dist"
)
if ! $WITH_VENDOR; then EXCLUDES+=("vendor/"); fi

RSYNC=( rsync -a )
for e in "${EXCLUDES[@]}"; do RSYNC+=( --exclude="$e" ); done
RSYNC+=( "./" "$STAGE/" )
"${RSYNC[@]}"

# Pastikan folder runtime ada (isi dikosongkan agar server menulis sendiri)
mkdir -p "$STAGE/writable/cache" \
         "$STAGE/writable/logs" \
         "$STAGE/writable/session" \
         "$STAGE/writable/debugbar" \
         "$STAGE/writable/quarantine" \
         "$STAGE/writable/uploads/downloads"

mkdir -p "$OUT"
rm -f "$OUT/${NAME}.zip" "$OUT/${NAME}.zip.sha256"

echo ">> Membuat ZIP (isi di root arsip, tanpa folder pembungkus)..."
( cd "$STAGE" && zip -rqX "$OUT/${NAME}.zip" . )

# Checksum (macOS: shasum) — memudahkan verifikasi setelah upload
( cd "$OUT" && (shasum -a 256 "${NAME}.zip" > "${NAME}.zip.sha256" 2>/dev/null || sha256sum "${NAME}.zip" > "${NAME}.zip.sha256") )

rm -rf "$STAGE"

BYTES="$(wc -c < "$OUT/${NAME}.zip" | tr -d ' ')"
HUMAN="$(du -h "$OUT/${NAME}.zip" | cut -f1 | tr -d ' ')"
echo
echo ">> Selesai:"
echo "   dist/${NAME}.zip   (${HUMAN})"
echo "   dist/${NAME}.zip.sha256"
if ! $WITH_VENDOR; then
  echo "   Catatan: vendor/ TIDAK disertakan — jalankan 'composer install' di server."
fi
