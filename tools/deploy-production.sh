#!/usr/bin/env bash
# =============================================================================
#  Deploy Portal Layanan Kemahasiswaan Polsri -> server produksi
# =============================================================================
#  Pemakaian:
#    DEPLOY_HOST=user@kemahasiswaan.polsri.ac.id DEPLOY_PATH=public_html ./tools/deploy-production.sh
#    DEPLOY_HOST=user@kemahasiswaan.polsri.ac.id DEPLOY_PATH=public_html ./tools/deploy-production.sh --apply
#
#  Default = DRY-RUN (aman: hanya menampilkan perubahan, tidak mengunggah).
#  Gunakan --apply untuk benar-benar mengunggah.
#
#  Variabel lingkungan:
#    DEPLOY_HOST   (wajib) user@host       mis. portal@kemahasiswaan.polsri.ac.id
#    DEPLOY_PATH   (wajib) doc root remote mis. public_html (cPanel) atau /var/www/kmh
#    REMOTE_PHP    (opsional) path php di server (default: php)
#    RUN_MIGRATE   (opsional) 1 = ikut `php spark migrate` (default: 1 saat --apply)
#
#  Flag:
#    --apply   lakukan sungguhan (tanpa ini = dry-run)
#    --build   jalankan `npm run build:css` lebih dulu
#    --help    tampilkan bantuan
#
#  Detail lengkap: docs/DEPLOY.md
# =============================================================================
set -euo pipefail

APPLY=false
BUILD=false
for arg in "$@"; do
  case "$arg" in
    --apply) APPLY=true ;;
    --build) BUILD=true ;;
    -h|--help) sed -n '2,23p' "$0"; exit 0 ;;
    *) echo "Argumen tidak dikenal: $arg (coba --help)" >&2; exit 2 ;;
  esac
done

: "${DEPLOY_HOST:?Set DEPLOY_HOST, mis. DEPLOY_HOST=user@server}"
: "${DEPLOY_PATH:?Set DEPLOY_PATH, mis. DEPLOY_PATH=/var/www/kmh}"
REMOTE_PHP="${REMOTE_PHP:-php}"
RUN_MIGRATE="${RUN_MIGRATE:-1}"

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"

# --- 1. (opsional) Build CSS -------------------------------------------------
if $BUILD; then
  echo ">> Build CSS produksi (npm run build:css)..."
  ( cd "$ROOT" && npm run build:css )
fi

for f in public/css/tailwind.css public/css/tailwind-app.css; do
  if [ ! -f "$ROOT/$f" ]; then
    echo "!! $f tidak ditemukan. Jalankan 'npm run build:css' (atau pakai --build)." >&2
    exit 1
  fi
done

# --- 2. Susun perintah rsync -------------------------------------------------
RSYNC=( rsync -avz --delete --human-readable )
$APPLY || RSYNC+=( --dry-run )

# Berkas/direktori yang TIDAK boleh ditimpa (data runtime / dev / rahasia).
# Catatan: file yang di-exclude otomatis DILINDUNGI dari --delete.
EXCLUDES=(
  ".env"
  "vendor/"
  "node_modules/"
  "tools/"
  "writable/"
  "uploads/"
  "tests/"
  ".git/"
  ".DS_Store"
  "package.json"
  "package-lock.json"
  "tailwind.public.config.js"
  "tailwind.app.config.js"
)
for e in "${EXCLUDES[@]}"; do RSYNC+=( --exclude="$e" ); done

echo ">> Menyinkronkan  $ROOT/  ->  ${DEPLOY_HOST}:${DEPLOY_PATH}/"
if $APPLY; then
  echo "   MODE: APPLY (perubahan nyata)"
else
  echo "   MODE: DRY-RUN (tidak ada perubahan; tambahkan --apply untuk eksekusi)"
fi
echo "   Tip: baris 'deleting ...' = file lama di server yang akan dihapus."

RSYNC+=( "$ROOT/" "$DEPLOY_HOST:$DEPLOY_PATH/" )
"${RSYNC[@]}"

# --- 3. Langkah pasca-deploy di server --------------------------------------
if $APPLY; then
  echo
  echo ">> Pasca-deploy di server..."
  REMOTE_CMDS="cd '$DEPLOY_PATH'"
  if [ "$RUN_MIGRATE" = "1" ]; then
    REMOTE_CMDS="$REMOTE_CMDS && $REMOTE_PHP spark migrate"
  else
    echo "   (migrate dilewati: RUN_MIGRATE=$RUN_MIGRATE)"
  fi
  REMOTE_CMDS="$REMOTE_CMDS && $REMOTE_PHP spark cache:clear"
  echo "   \$ $REMOTE_CMDS"
  ssh "$DEPLOY_HOST" "$REMOTE_CMDS"
  echo
  echo ">> Selesai. Lanjutkan verifikasi di docs/DEPLOY.md bagian 6."
else
  echo
  echo ">> DRY-RUN selesai. Periksa daftar di atas, lalu jalankan dengan --apply."
fi
