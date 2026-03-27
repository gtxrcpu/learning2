# Real-time Dashboard System - Deployment Manual

## Table of Contents
1. [Prerequisites](#prerequisites)
2. [Development Environment Setup](#development-environment-setup)
3. [Production Environment Setup](#production-environment-setup)
4. [Database Configuration](#database-configuration)
5. [Redis Configuration](#redis-configuration)
6. [Reverb WebSocket Server](#reverb-websocket-server)
7. [Queue Workers](#queue-workers)
8. [SSL/TLS Configuration](#ssltls-configuration)
9. [Web Server Configuration](#web-server-configuration)
10. [Monitoring & Health Checks](#monitoring--health-checks)
11. [Troubleshooting](#troubleshooting)

---

## Prerequisites

### Required Software
- **PHP**: 8.2 or higher
- **MySQL**: 8.0 or higher
- **Redis**: 6.0 or higher
- **Composer**: Latest version
- **Node.js**: 18.x or higher
- **NPM**: 9.x or higher

### PHP Extensions
Ensure the following PHP extensions are installed:
```bash
php -m | grep -E "pdo|mysql|redis|mbstring|openssl|json|bcmath"
```

Required extensions:
- pdo_mysql
- redis (phpredis)
- mbstring
- openssl
- json
- bcmath

---

## Development Environment Setup

### 1. Clone and Install Dependencies

```bash
cd c:\Users\Maulana yusup\Documents\e-learning

# Install PHP dependencies
composer install

# Install Node dependencies
npm install
```

### 2. Environment Configuration

The `.env` file has already been configured with:
- `BROADCAST_CONNECTION=reverb`
- `CACHE_STORE=redis`
- `QUEUE_CONNECTION=redis`

Verify these settings are correct.

### 3. Generate Application Key (if not already done)

```bash
php artisan key:generate
```

### 4. Run Database Migrations

```bash
php artisan migrate
```

This will create:
- `student_grades` table
- `student_attendance` table
- `notifications` table
- `activity_logs` table
- Update `users` table with `last_login` column

### 5. Start Development Servers

Open **4 separate terminal windows** and run:

**Terminal 1 - Laravel Development Server:**
```bash
php artisan serve
```

**Terminal 2 - Reverb WebSocket Server:**
```bash
php artisan reverb:start
```

**Terminal 3 - Queue Worker:**
```bash
php artisan queue:work redis --tries=3 --timeout=90
```

**Terminal 4 - Vite Development Server:**
```bash
npm run dev
```

### 6. Test the Setup

- Visit `http://localhost:8000` for the application
- WebSocket server runs on `ws://localhost:8080` (default Reverb port)
- Check Redis connection: `php artisan tinker` then `Redis::ping()`

---

## Production Environment Setup

### 1. Server Requirements

- Ubuntu 22.04 LTS or Windows Server 2019+
- Minimum 2GB RAM (4GB recommended)
- 20GB disk space
- Static IP address or domain name

### 2. Install Redis

**Ubuntu:**
```bash
sudo apt update
sudo apt install redis-server
sudo systemctl enable redis-server
sudo systemctl start redis-server
```

**Windows:**
Download Redis from https://github.com/microsoftarchive/redis/releases

### 3. Configure Redis for Production

Edit Redis configuration (`/etc/redis/redis.conf` on Ubuntu):

```conf
# Bind to localhost only for security
bind 127.0.0.1

# Set password
requirepass your_secure_redis_password

# Enable persistence
save 900 1
save 300 10
save 60 10000
```

Update `.env`:
```env
REDIS_PASSWORD=your_secure_redis_password
```

Restart Redis:
```bash
sudo systemctl restart redis-server
```

### 4. Environment Configuration for Production

Update `.env` for production:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=learning_production
DB_USERNAME=learning_user
DB_PASSWORD=secure_database_password

BROADCAST_CONNECTION=reverb
CACHE_STORE=redis
QUEUE_CONNECTION=redis

REDIS_HOST=127.0.0.1
REDIS_PASSWORD=your_secure_redis_password
REDIS_PORT=6379

# Reverb Configuration
REVERB_APP_ID=your_app_id
REVERB_APP_KEY=your_app_key
REVERB_APP_SECRET=your_app_secret
REVERB_HOST=0.0.0.0
REVERB_PORT=8080
REVERB_SCHEME=https
```

### 5. Optimize Laravel for Production

```bash
# Cache configuration
php artisan config:cache

# Cache routes
php artisan route:cache

# Cache views
php artisan view:cache

# Optimize autoloader
composer install --optimize-autoloader --no-dev
```

---

## Database Configuration

### 1. Create Production Database

```sql
CREATE DATABASE learning_production CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'learning_user'@'localhost' IDENTIFIED BY 'secure_database_password';
GRANT ALL PRIVILEGES ON learning_production.* TO 'learning_user'@'localhost';
FLUSH PRIVILEGES;
```

### 2. Run Migrations

```bash
php artisan migrate --force
```

### 3. Seed Initial Data (Optional)

```bash
php artisan db:seed
```

---

## Reverb WebSocket Server

### Running Reverb as a Service (Ubuntu)

Create a systemd service file: `/etc/systemd/system/reverb.service`

```ini
[Unit]
Description=Laravel Reverb WebSocket Server
After=network.target

[Service]
Type=simple
User=www-data
WorkingDirectory=/var/www/e-learning
ExecStart=/usr/bin/php /var/www/e-learning/artisan reverb:start
Restart=always
RestartSec=10

[Install]
WantedBy=multi-user.target
```

Enable and start the service:
```bash
sudo systemctl daemon-reload
sudo systemctl enable reverb
sudo systemctl start reverb
sudo systemctl status reverb
```

### Running Reverb as a Service (Windows)

Use NSSM (Non-Sucking Service Manager):

1. Download NSSM from https://nssm.cc/download
2. Install the service:

```cmd
nssm install Reverb "C:\php\php.exe" "C:\inetpub\e-learning\artisan reverb:start"
nssm set Reverb AppDirectory "C:\inetpub\e-learning"
nssm start Reverb
```

---

## Queue Workers

### Running Queue Workers as a Service (Ubuntu)

Create `/etc/systemd/system/queue-worker.service`:

```ini
[Unit]
Description=Laravel Queue Worker
After=network.target

[Service]
Type=simple
User=www-data
WorkingDirectory=/var/www/e-learning
ExecStart=/usr/bin/php /var/www/e-learning/artisan queue:work redis --tries=3 --timeout=90 --sleep=3
Restart=always
RestartSec=10

[Install]
WantedBy=multi-user.target
```

Enable and start:
```bash
sudo systemctl daemon-reload
sudo systemctl enable queue-worker
sudo systemctl start queue-worker
```

### Running Queue Workers as a Service (Windows)

```cmd
nssm install QueueWorker "C:\php\php.exe" "C:\inetpub\e-learning\artisan queue:work redis --tries=3 --timeout=90"
nssm set QueueWorker AppDirectory "C:\inetpub\e-learning"
nssm start QueueWorker
```

---

## SSL/TLS Configuration

### For WebSocket Connections

Reverb supports SSL/TLS. Update `.env`:

```env
REVERB_SCHEME=https
```

### Using Nginx as Reverse Proxy

Configure Nginx to proxy WebSocket connections:

```nginx
server {
    listen 443 ssl http2;
    server_name yourdomain.com;

    ssl_certificate /path/to/certificate.crt;
    ssl_certificate_key /path/to/private.key;

    # Application
    location / {
        proxy_pass http://127.0.0.1:8000;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
    }

    # WebSocket (Reverb)
    location /reverb {
        proxy_pass http://127.0.0.1:8080;
        proxy_http_version 1.1;
        proxy_set_header Upgrade $http_upgrade;
        proxy_set_header Connection "upgrade";
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_read_timeout 86400;
    }
}
```

---

## Web Server Configuration

### Nginx Configuration

```nginx
server {
    listen 80;
    server_name yourdomain.com;
    root /var/www/e-learning/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

---

## Monitoring & Health Checks

### 1. Redis Health Check

```bash
redis-cli ping
# Should return: PONG
```

### 2. Queue Health Check

```bash
php artisan queue:monitor redis
```

### 3. Reverb Health Check

Check if Reverb is running:
```bash
ps aux | grep reverb
```

Test WebSocket connection:
```bash
wscat -c ws://localhost:8080
```

### 4. Application Logs

Monitor logs in real-time:
```bash
tail -f storage/logs/laravel.log
```

---

## Troubleshooting

### Issue: WebSocket Connection Fails

**Solution:**
1. Check if Reverb is running: `systemctl status reverb`
2. Check firewall: `sudo ufw allow 8080`
3. Verify `.env` configuration
4. Check browser console for errors

### Issue: Queue Jobs Not Processing

**Solution:**
1. Check queue worker status: `systemctl status queue-worker`
2. Restart queue worker: `systemctl restart queue-worker`
3. Check Redis connection: `php artisan tinker` → `Redis::ping()`

### Issue: Real-time Updates Not Working

**Solution:**
1. Verify broadcasting is configured: `BROADCAST_CONNECTION=reverb`
2. Check if events are being dispatched (check logs)
3. Verify frontend Echo configuration
4. Check browser console for WebSocket errors

### Issue: High Memory Usage

**Solution:**
1. Optimize Redis memory: `redis-cli CONFIG SET maxmemory 256mb`
2. Clear application cache: `php artisan cache:clear`
3. Restart services

### Issue: Database Connection Errors

**Solution:**
1. Verify database credentials in `.env`
2. Check MySQL is running: `systemctl status mysql`
3. Test connection: `php artisan tinker` → `DB::connection()->getPdo()`

---

## Performance Optimization

### 1. Enable OPcache

Add to `php.ini`:
```ini
opcache.enable=1
opcache.memory_consumption=256
opcache.max_accelerated_files=20000
opcache.validate_timestamps=0
```

### 2. Redis Optimization

```conf
maxmemory 512mb
maxmemory-policy allkeys-lru
```

### 3. Database Indexing

Ensure all foreign keys and frequently queried columns are indexed (already done in migrations).

---

## Backup Strategy

### 1. Database Backup

```bash
# Daily backup
mysqldump -u learning_user -p learning_production > backup_$(date +%Y%m%d).sql
```

### 2. Redis Backup

Redis automatically creates RDB snapshots based on configuration.

### 3. Application Files

```bash
tar -czf app_backup_$(date +%Y%m%d).tar.gz /var/www/e-learning
```

---

## Security Checklist

- [ ] Set `APP_DEBUG=false` in production
- [ ] Use strong database passwords
- [ ] Enable Redis password authentication
- [ ] Configure firewall (allow only 80, 443, 22)
- [ ] Use HTTPS for all connections
- [ ] Keep software updated
- [ ] Regular security audits
- [ ] Monitor logs for suspicious activity

---

## Support & Maintenance

For issues or questions:
1. Check application logs: `storage/logs/laravel.log`
2. Check system logs: `journalctl -u reverb -u queue-worker`
3. Review this deployment manual
4. Contact system administrator

**Last Updated:** 2026-02-06
