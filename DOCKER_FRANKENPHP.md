# 🐳 Docker + FrankenPHP Setup — E-Learning Laravel

Panduan lengkap untuk menjalankan aplikasi **E-Learning** menggunakan **Docker**, **FrankenPHP**, dan **Laravel Octane** di **WSL2 Ubuntu**.

---

## 📋 Daftar Isi

1. [Prasyarat](#prasyarat)
2. [Struktur File Docker](#struktur-file-docker)
3. [Cara Menjalankan (Quick Start)](#cara-menjalankan-quick-start)
4. [Penjelasan Konfigurasi](#penjelasan-konfigurasi)
   - [Dockerfile](#dockerfile)
   - [docker-compose.yml](#docker-composeyml)
   - [entrypoint.sh](#entrypointsh)
   - [.env.docker](#envdocker)
5. [Database Setup](#database-setup)
6. [Optimasi WSL2](#optimasi-wsl2)
7. [Perintah Berguna](#perintah-berguna)
8. [Troubleshooting](#troubleshooting)

---

## 🔧 Prasyarat

### Di Windows (Host)
| Software | Versi Minimum | Link |
|----------|--------------|------|
| Docker Desktop | 4.x | [Download](https://www.docker.com/products/docker-desktop/) |
| WSL2 Ubuntu | 20.04 / 22.04 | `wsl --install` |
| Git | Latest | [Download](https://git-scm.com) |

### Aktifkan WSL2 Integration di Docker Desktop
1. Docker Desktop → **Settings** → **Resources** → **WSL Integration**
2. Aktifkan toggle untuk distro **Ubuntu**
3. Klik **Apply & Restart**

---

## 📁 Struktur File Docker

```
e-learning/
├── Dockerfile                  ← Multi-stage build (Node + FrankenPHP)
├── docker-compose.yml          ← Orkestrasi: App + MySQL + phpMyAdmin
├── .env.docker                 ← Environment variables untuk container
├── e-learning.sql              ← SQL dump (auto-import ke MySQL)
└── docker/
    └── entrypoint.sh           ← Startup script (wait DB, migrate, Octane)
```

---

## 🚀 Cara Menjalankan (Quick Start)

### 1. Buka terminal WSL Ubuntu

```bash
# Masuk ke WSL dari Windows
wsl -d Ubuntu

# Atau langsung buka terminal Ubuntu dari Start Menu
```

### 2. Masuk ke direktori project

```bash
cd /home/ramadhan/e-learning
```

### 3. Salin environment file

```bash
cp .env.docker .env
```

### 4. Build dan jalankan container

```bash
docker compose -f docker-compose.yml up -d --build
```

> **Catatan:** Build pertama membutuhkan waktu 3-5 menit karena mengunduh image dan menginstall dependencies.

### 5. Pantau log startup

```bash
docker compose -f docker-compose.yml logs -f app
```

Tunggu hingga muncul:
```
✓ App berjalan di: http://0.0.0.0:8000
```

### 6. Akses aplikasi

Buka browser → **http://localhost:8000**

---

## 📖 Penjelasan Konfigurasi

### Dockerfile

File `Dockerfile` menggunakan **multi-stage build** untuk menjaga ukuran image tetap kecil:

```
Stage 1 (assets)     →  Node.js 18 Alpine
                         • npm install
                         • npm run build (Vite)
                         • Output: public/build/

Stage 2 (app)        →  dunglas/frankenphp:latest-php8.2-alpine
                         • Extensions: pdo_mysql, gd, zip, bcmath, pcntl, dll
                         • Composer install (no-dev, optimized)
                         • Copy hasil build dari Stage 1
                         • OPcache dikonfigurasi untuk Octane
```

**Kenapa FrankenPHP?**
- Built-in HTTP/2 dan HTTP/3 tanpa konfigurasi tambahan
- PHP worker mode (persistent process) seperti Octane
- Lebih ringan dari kombinasi nginx + PHP-FPM
- Mendukung early hints dan compression bawaan

**OPcache tuning untuk Octane:**
```ini
opcache.validate_timestamps=0   ; Tidak re-validasi file (workers persistent)
opcache.memory_consumption=256  ; 256MB OPcache memory
opcache.max_accelerated_files=20000
```

---

### docker-compose.yml

Terdiri dari 3 service:

| Service | Image | Port | Keterangan |
|---------|-------|------|-----------|
| `app` | Build dari Dockerfile | 8000 | FrankenPHP + Octane |
| `mysql` | mysql:8.4 | 3306 | Database utama |
| `phpmyadmin` | phpmyadmin:latest | 8080 | GUI DB (mode debug saja) |

**Volume mounts penting:**
```yaml
volumes:
  - .:/app               # Source code (bisa edit langsung di WSL)
  - /app/vendor          # Gunakan vendor dari container (bukan Windows)
  - /app/public/build    # Gunakan build assets dari container
```

> ⚠️ `vendor` dan `public/build` di-exclude dari mount Windows karena file permissions Windows tidak compatible dengan Linux container.

**Healthcheck:**
MySQL service menggunakan healthcheck `mysqladmin ping` sebelum app container dijalankan — mencegah error "Connection refused" saat startup.

---

### entrypoint.sh

Script yang dijalankan saat container `app` start:

```
[1/5] Tunggu MySQL siap       → Loop ping database max 30x (90 detik)
[2/5] Storage link            → php artisan storage:link
[3/5] Migration               → php artisan migrate --force
[4/5] Cache optimasi          → php artisan optimize
[5/5] Start Octane            → php artisan octane:start --server=frankenphp
```

**Konfigurasi Octane via environment:**
```env
OCTANE_WORKERS=4          # Jumlah PHP worker process
OCTANE_MAX_REQUESTS=500   # Restart worker setelah 500 request (cegah memory leak)
```

---

### .env.docker

File environment khusus Docker. Perbedaan utama dari `.env` development biasa:

| Variable | Development | Docker |
|----------|-------------|--------|
| `DB_HOST` | `127.0.0.1` | `mysql` (nama service) |
| `CACHE_STORE` | `database` | `file` |
| `SESSION_DRIVER` | `database` | `file` |
| `LOG_STACK` | `single` | `stderr` |
| `APP_URL` | `http://localhost` | `http://localhost:8000` |

---

## 🗄️ Database Setup

### Auto Import (Otomatis)

File `e-learning.sql` **otomatis diimport** saat MySQL container pertama kali dibuat:

```yaml
# di docker-compose.yml
volumes:
  - ./e-learning.sql:/docker-entrypoint-initdb.d/01-schema.sql:ro
```

MySQL menjalankan semua file di `/docker-entrypoint-initdb.d/` saat inisialisasi pertama.

> **Penting:** Import hanya terjadi jika volume `mysql_data` **belum ada**. Jika sudah ada data, file SQL tidak dijalankan ulang.

### Cek hasil import

```bash
docker compose -f docker-compose.yml exec mysql \
  mysql -ularavel -psecret learning -e "SHOW TABLES;"
```

Expected output:
```
+--------------------+
| Tables_in_learning |
+--------------------+
| cache              |
| cache_locks        |
| failed_jobs        |
| jobs               |
| migrations         |
| password_reset_... |
| sessions           |
| users              |
+--------------------+
```

### Reset database (hapus dan import ulang)

```bash
# Stop container dan hapus volume
docker compose -f docker-compose.yml down -v

# Start ulang (SQL akan diimport dari awal)
docker compose -f docker-compose.yml up -d --build
```

### Akses phpMyAdmin (opsional)

```bash
# Jalankan dengan profile debug
docker compose -f docker-compose.yml --profile debug up -d

# Akses di browser
# http://localhost:8080
# User: laravel | Password: secret
```

---

## ⚡ Optimasi WSL2

### 1. Buat file `.wslconfig` (di Windows)

Buat file di: `C:\Users\Maulana yusup\.wslconfig`

```ini
[wsl2]
# Alokasi resource untuk WSL2
memory=4GB          # Maksimum RAM untuk WSL (sesuaikan dengan RAM PC)
processors=4        # Jumlah CPU core
swap=2GB            # Swap file size
swapFile=C:\\Temp\\wsl-swap.vhdx

# Performa
kernelCommandLine=transparent_hugepage=always
pageReporting=true  # Kembalikan memory yang tidak terpakai ke Windows

[experimental]
autoMemoryReclaim=gradual   # Bebaskan memory secara bertahap
networkingMode=mirrored     # Performa network lebih baik
dnsTunneling=true
firewall=false
```

### 2. Restart WSL setelah perubahan

```powershell
# Di PowerShell Windows (sebagai Administrator)
wsl --shutdown

# Tunggu 5 detik, lalu buka kembali WSL
wsl -d Ubuntu
```

### 3. Simpan project di filesystem Linux (PENTING!)

Project **wajib** berada di dalam filesystem Linux (`/home/ramadhan/...`), bukan di `/mnt/c/...` (mount dari Windows). Performa I/O filesystem Linux jauh lebih cepat di WSL2.

```bash
# ✅ BENAR - di filesystem Linux
/home/ramadhan/e-learning

# ❌ LAMBAT - di filesystem Windows
/mnt/c/Users/Maulana yusup/Documents/e-learning
```

---

## 🛠️ Perintah Berguna

### Status & Log

```bash
# Cek status semua container
docker compose -f docker-compose.yml ps

# Log realtime dari app
docker compose -f docker-compose.yml logs -f app

# Log dari MySQL
docker compose -f docker-compose.yml logs mysql

# Resource usage (CPU, RAM)
docker stats
```

### Masuk ke Container

```bash
# Masuk ke shell container app
docker compose -f docker-compose.yml exec app bash

# Jalankan artisan command
docker compose -f docker-compose.yml exec app php artisan list

# Jalankan tinker
docker compose -f docker-compose.yml exec app php artisan tinker
```

### Build & Restart

```bash
# Rebuild image (setelah perubahan Dockerfile)
docker compose -f docker-compose.yml up -d --build

# Restart tanpa rebuild
docker compose -f docker-compose.yml restart app

# Stop semua container
docker compose -f docker-compose.yml down

# Stop dan hapus semua data (volume)
docker compose -f docker-compose.yml down -v
```

### Octane

```bash
# Status Octane workers
docker compose -f docker-compose.yml exec app \
  php artisan octane:status

# Reload workers tanpa downtime (setelah update kode)
docker compose -f docker-compose.yml exec app \
  php artisan octane:reload
```

### Cache Management

```bash
# Cache semua konfigurasi (untuk production)
docker compose -f docker-compose.yml exec app php artisan optimize

# Hapus semua cache
docker compose -f docker-compose.yml exec app php artisan optimize:clear
```

---

## 🔍 Troubleshooting

### ❌ "Connection refused" saat akses localhost:8000

**Penyebab:** Container belum sepenuhnya berjalan.

```bash
# Cek status container
docker compose -f docker-compose.yml ps

# Cek log untuk error
docker compose -f docker-compose.yml logs app
```

### ❌ "Access denied for user 'laravel'@..."

**Penyebab:** MySQL belum selesai inisialisasi atau password salah.

```bash
# Tunggu dan cek log MySQL
docker compose -f docker-compose.yml logs mysql

# Test koneksi manual
docker compose -f docker-compose.yml exec mysql \
  mysql -ularavel -psecret -e "SELECT 1;"
```

### ❌ "php artisan migrate" gagal — "Table already exists"

**Penyebab:** SQL dump sudah berisi tabel yang sama dengan migration.

```bash
# Masuk ke container
docker compose -f docker-compose.yml exec app bash

# Jalankan migrate dengan --pretend dulu
php artisan migrate --pretend

# Atau skip yang sudah ada
php artisan migrate --force --skip-locks
```

### ❌ "Permission denied" di storage/

```bash
docker compose -f docker-compose.yml exec app \
  bash -c "chown -R www-data:www-data storage bootstrap/cache && chmod -R 775 storage bootstrap/cache"
```

### ❌ Build Docker gagal — "npm run build" error

**Penyebab:** Node.js versi tidak kompatibel.

```bash
# Cek versi di package.json
cat package.json | grep engines

# Rebuild dengan --no-cache
docker compose -f docker-compose.yml build --no-cache app
```

### ❌ Container lambat (I/O lambat)

**Penyebab:** Project ada di `/mnt/c/...` bukan di `/home/...`.

```bash
# Pindahkan project ke dalam filesystem Linux
cp -r /mnt/c/Users/Maulana\ yusup/Documents/e-learning /home/ramadhan/

# Jalankan dari lokasi Linux
cd /home/ramadhan/e-learning
docker compose -f docker-compose.yml up -d
```

---

## 📊 Perbandingan Performa

| Setup | Cold Start | Throughput (req/s) |
|-------|-----------|-------------------|
| `php artisan serve` | ~500ms | ~50 |
| Laravel Sail (nginx+FPM) | ~200ms | ~150 |
| **FrankenPHP + Octane** | **~20ms** | **~500+** |

---

## 📝 Catatan Tambahan

- **Hot Reload:** Setelah edit kode PHP, jalankan `php artisan octane:reload` — tidak perlu restart container.
- **Vite Dev Server:** Untuk development frontend, jalankan `npm run dev` secara terpisah di host (WSL) sambil container tetap berjalan.
- **Queue Worker:** Untuk menjalankan queue, tambahkan service `queue` di `docker-compose.yml` atau jalankan `php artisan queue:work` di dalam container.

---

*Dokumentasi ini dibuat untuk proyek E-Learning | Updated: Maret 2026*
