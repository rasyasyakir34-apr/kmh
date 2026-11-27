#!/usr/bin/env bash
# ------------------------------------------------------------------
# Bangun CSS Tailwind (menggantikan CDN https://cdn.tailwindcss.com).
# Hasil:
#   public/css/tailwind.css      -> layout publik (layout/main.php)
#   public/css/tailwind-app.css  -> panel admin + auth (layout/admin.php, auth/login.php)
#
# Pakai:
#   ./tools/build-css.sh
#
# Node lokal (tools/node, di-ignore git) dipakai bila ada; jika tidak,
# dipakai Node/NPM dari sistem. Produksi hanya butuh berkas hasil build
# di public/css/ — tidak perlu Node.
# ------------------------------------------------------------------
set -euo pipefail
cd "$(dirname "$0")/.."

if [ -x "tools/node/bin/node" ]; then
  export PATH="$(pwd)/tools/node/bin:$PATH"
fi

if ! command -v npm >/dev/null 2>&1; then
  echo "ERROR: Node/npm tidak ditemukan. Pasang Node atau sediakan tools/node." >&2
  exit 1
fi

if [ ! -d node_modules ]; then
  echo "node_modules belum ada — menjalankan: npm install"
  npm install
fi

echo "Membangun public/css/tailwind.css ..."
npx --no-install tailwindcss -c tailwind.public.config.js -i tools/tailwind.input.css -o public/css/tailwind.css --minify

echo "Membangun public/css/tailwind-app.css ..."
npx --no-install tailwindcss -c tailwind.app.config.js -i tools/tailwind.input.css -o public/css/tailwind-app.css --minify

echo "Selesai. Berkas CSS ada di public/css/."
