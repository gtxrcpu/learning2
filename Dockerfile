# ============================================================
# Stage 1: Build Assets (Node.js)
# ============================================================
FROM node:18-alpine AS assets

WORKDIR /app

COPY package.json package-lock.json ./
RUN npm ci --no-audit

COPY resources/ ./resources/
COPY vite.config.js ./
COPY public/ ./public/

RUN npm run build

# ============================================================
# Stage 2: FrankenPHP Runtime
# ============================================================
FROM dunglas/frankenphp:latest-php8.3-alpine AS app

# Install system dependencies
RUN apk add --no-cache \
    nodejs npm \
    bash \
    curl \
    git \
    linux-headers \
    supervisor \
    mysql-client \
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev \
    libzip-dev \
    icu-dev \
    oniguruma-dev \
    && rm -rf /var/cache/apk/*

# Install PHP extensions
RUN install-php-extensions \
    pdo_mysql \
    mbstring \
    zip \
    gd \
    bcmath \
    opcache \
    pcntl \
    sockets \
    intl \
    exif \
    redis

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Configure OPcache for Octane (persistent workers)
RUN echo "opcache.enable=1" >> /usr/local/etc/php/conf.d/opcache.ini \
    && echo "opcache.validate_timestamps=0" >> /usr/local/etc/php/conf.d/opcache.ini \
    && echo "opcache.memory_consumption=256" >> /usr/local/etc/php/conf.d/opcache.ini \
    && echo "opcache.max_accelerated_files=20000" >> /usr/local/etc/php/conf.d/opcache.ini \
    && echo "opcache.interned_strings_buffer=16" >> /usr/local/etc/php/conf.d/opcache.ini

WORKDIR /app

# Copy composer files first (cache layer)
COPY composer.json composer.lock ./
RUN composer install \
    --no-dev \
    --no-interaction \
    --no-scripts \
    --optimize-autoloader \
    --prefer-dist \
    2>&1

# Copy full application source
COPY . .

# Copy pre-built Vite assets
COPY --from=assets /app/public/build ./public/build

# Run post-install scripts
RUN composer run-script post-autoload-dump

# Set storage & cache permissions
RUN chown -R www-data:www-data /app/storage /app/bootstrap/cache \
    && chmod -R 775 /app/storage /app/bootstrap/cache

# Copy entrypoint script
COPY entrypoint.sh /entrypoint.sh
RUN chmod +x /entrypoint.sh

# Copy custom Caddyfile so FrankenPHP serves /storage symlink correctly (fix 403)
COPY Caddyfile /etc/caddy/Caddyfile

EXPOSE 8000

ENTRYPOINT ["/entrypoint.sh"]
