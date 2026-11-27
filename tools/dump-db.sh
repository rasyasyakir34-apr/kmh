#!/usr/bin/env bash
# =============================================================================
#  Dump database lokal -> dist/kmh-db-YYYYMMDD-HHMM.sql.gz
#  untuk diimpor ke database hosting (via phpMyAdmin).
# =============================================================================
#  Default sesuai MAMP lokal. Timpa lewat variabel lingkungan bila perlu:
#    DB_HOST DB_PORT DB_USER DB_PASS DB_NAME MYSQLDUMP
#
#  Pemakaian:
#    ./tools/dump-db.sh
# =============================================================================
set -euo pipefail

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
cd "$ROOT"

DB_HOST="${DB_HOST:-127.0.0.1}"
DB_PORT="${DB_PORT:-8889}"
DB_USER="${DB_USER:-root}"
DB_PASS="${DB_PASS:-root}"
DB_NAME="${DB_NAME:-kmh}"
MYSQLDUMP="${MYSQLDUMP:-/Applications/MAMP/Library/bin/mysql80/bin/mysqldump}"

if [ ! -x "$MYSQLDUMP" ]; then
  # fallback ke mysqldump di PATH
  MYSQLDUMP="$(command -v mysqldump || true)"
fi
if [ -z "$MYSQLDUMP" ] || [ ! -x "$MYSQLDUMP" ]; then
  echo "!! mysqldump tidak ditemukan. Set MYSQLDUMP=/path/ke/mysqldump." >&2
  exit 1
fi

mkdir -p dist
OUT="dist/kmh-db-$(date +%Y%m%d-%H%M).sql"

echo ">> Dump '${DB_NAME}' @ ${DB_HOST}:${DB_PORT} ..."
MYSQL_PWD="$DB_PASS" "$MYSQLDUMP" \
  -h "$DB_HOST" -P "$DB_PORT" -u "$DB_USER" \
  --single-transaction --routines --triggers --default-character-set=utf8mb4 \
  --no-tablespaces \
  "$DB_NAME" > "$OUT"

gzip -f "$OUT"
echo ">> Selesai: ${OUT}.gz ($(du -h "${OUT}.gz" | cut -f1 | tr -d ' '))"
echo "   Impor di hosting: phpMyAdmin -> Import -> pilih file .sql.gz ini."
