# INSTRUKSI DATABASE SETUP

Silakan update file .env Anda dengan konfigurasi berikut:

## Untuk MySQL Local:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=learning
DB_USERNAME=root
DB_PASSWORD=
```

## Pastikan:
1. MySQL service sudah running
2. Database "learning" sudah dibuat
3. Username dan password sesuai dengan MySQL Anda

## Setelah update .env, jalankan:
```bash
php artisan config:clear
php artisan migrate:fresh --seed
```

## Login Credentials (setelah seeding):
- Email: admin@nusabelajar.com
- Password: password

## Catatan Migrasi Tryout
Jika terjadi error terkait kolom state pada tryout_siswa, pastikan migrasi terbaru sudah dijalankan:
```bash
php artisan migrate
```

## Opsional Redis Cache
Untuk performa loading tryout yang lebih cepat, gunakan Redis sebagai cache driver:
```
CACHE_DRIVER=redis
REDIS_CLIENT=phpredis
REDIS_HOST=127.0.0.1
REDIS_PORT=6379
```
