#!/bin/bash
set -e

echo "════════════════════════════════════════"
echo " E-Learning App - FrankenPHP + Octane"
echo "════════════════════════════════════════"

# ── 1. Tunggu MySQL siap (pakai mysqladmin, bukan php artisan) ──
echo "[1/5] Menunggu koneksi database..."
MAX_TRIES=40
COUNT=0

until mysqladmin ping \
    -h "${DB_HOST:-elearning_mysql}" \
    -P "${DB_PORT:-3306}" \
    -u "${DB_USERNAME:-laravel}" \
    -p"${DB_PASSWORD:-secret}" \
    --silent --connect-timeout=3 2>/dev/null; do

    COUNT=$((COUNT+1))
    if [ "$COUNT" -ge "$MAX_TRIES" ]; then
        echo "ERROR: Database tidak dapat dijangkau setelah $MAX_TRIES percobaan."
        exit 1
    fi
    echo "      Database belum siap, tunggu 3 detik... ($COUNT/$MAX_TRIES)"
    sleep 3
done

echo "      Database siap! ✓"

# ── 2. Storage link ──────────────────────────
echo "[2/5] Setup storage link..."
# Hanya buat link jika belum ada
if [ ! -L /app/public/storage ]; then
    php artisan storage:link
else
    echo "      Storage link sudah ada, skip."
fi

# Fix permissions pada storage agar file upload bisa diakses web server (fix 403)
echo "      Fixing storage permissions..."
mkdir -p /app/storage/app/public/questions
mkdir -p /app/storage/app/public/answers
chown -R www-data:www-data /app/storage/app/public 2>/dev/null || true
find /app/storage/app/public -type d -exec chmod 755 {} \; 2>/dev/null || true
find /app/storage/app/public -type f -exec chmod 644 {} \; 2>/dev/null || true
echo "      Permissions OK ✓"

# ── 3. Jalankan migrasi ──────────────────────
echo "[3/5] Menjalankan migration..."
php artisan migrate --force --no-interaction

# ── 4. Cache konfigurasi Laravel ────────────
echo "[4/5] Clearing cache untuk mode development (Live Reload)..."
php artisan optimize:clear
php artisan view:clear

# ── 5. Start FrankenPHP + Octane ─────────────
echo "[5/5] Memulai FrankenPHP Octane..."
echo ""
exec php artisan octane:start \
    --server=frankenphp \
    --host=0.0.0.0 \
    --port=8000 \
    --workers=${OCTANE_WORKERS:-4} \
    --max-requests=${OCTANE_MAX_REQUESTS:-500} \
    --log-level=info
