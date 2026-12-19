# Versi dikunci dua lapis: tag (mudah dibaca) + digest (tidak bisa ditimpa).
FROM composer:2.11.4@sha256:d301f89c4b4af25be5c735b80cac42e3caaa06c638006b10fa81ab39c4d92646 AS composer

# ---- base: runtime PHP + ekstensi, dipakai tahap build maupun tahap akhir ----
FROM dunglas/frankenphp:1.14.2-php8.4-alpine@sha256:29aa5c7bf7ec50428879719233e382ddacaaaa20fb68893e7350b265a7548987 AS base
# Tambalan CVE busybox yang terbit setelah image dasar dibuat (temuan Trivy).
RUN apk upgrade --no-cache busybox busybox-binsh ssl_client \
    && install-php-extensions pdo_mysql mbstring xml zip opcache
WORKDIR /app

# ---- vendor: Composer hanya ada di sini, tidak ikut ke image akhir ----
FROM base AS vendor
COPY --from=composer /usr/bin/composer /usr/bin/composer

# Composer dipasang sebelum source code agar Docker layer dapat di-cache.
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --no-progress --prefer-dist --no-scripts --no-autoloader

COPY . .
# Folder yang harus bisa ditulis dipisah ke /writable supaya tahap akhir dapat
# memberi kepemilikan www-data hanya pada folder itu, bukan pada kode.
RUN composer dump-autoload --no-dev --optimize --no-scripts \
    && mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && php artisan package:discover --ansi \
    && mkdir -p /writable/bootstrap \
    && mv storage /writable/storage \
    && mv bootstrap/cache /writable/bootstrap/cache

# ---- runtime: image yang benar-benar dijalankan ----
FROM base AS runtime

# Port 8080 tidak butuh hak istimewa, jadi capability bawaan FrankenPHP dicabut.
RUN setcap -r /usr/local/bin/frankenphp \
    && chown -R www-data:www-data /config/caddy /data/caddy

# Kode tetap milik root (proses web hanya bisa membaca) ...
COPY --from=vendor /app /app
# ... dan hanya folder tulis Laravel yang menjadi milik www-data.
COPY --from=vendor --chown=www-data:www-data /writable/storage /app/storage
COPY --from=vendor --chown=www-data:www-data /writable/bootstrap/cache /app/bootstrap/cache

COPY docker/Caddyfile /etc/caddy/Caddyfile
COPY --chmod=0755 docker/start.sh /usr/local/bin/start-laravel

USER www-data
EXPOSE 8080
HEALTHCHECK --interval=15s --timeout=5s --start-period=30s --retries=3 \
    CMD curl -fsS http://127.0.0.1:8080/api/health || exit 1
CMD ["/usr/local/bin/start-laravel"]
