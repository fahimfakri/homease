# syntax=docker/dockerfile:1

# ---- Node build stage: Vite assets -------------------------------------------------
FROM node:22-alpine AS node

WORKDIR /app

COPY package.json package-lock.json* ./
RUN npm ci

COPY vite.config.js tailwind.config.js postcss.config.js ./
COPY resources resources
COPY public public

RUN npm run build

# ---- PHP production image ----------------------------------------------------------
FROM php:8.4-apache AS app

WORKDIR /var/www/html

# Server extensions, then PHP extensions: pdo_pgsql, gd, intl, zip, bcmath, opcache.
RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        libpq-dev \
        libicu-dev \
        libzip-dev \
        libpng-dev \
        libjpeg62-turbo-dev \
        libfreetype6-dev \
        libwebp-dev \
        unzip \
    && docker-php-ext-configure gd \
        --with-freetype \
        --with-jpeg \
        --with-webp \
    && docker-php-ext-install -j"$(nproc)" \
        pdo_pgsql \
        gd \
        intl \
        zip \
        bcmath \
        opcache \
    && rm -rf /var/lib/apt/lists/*

# PHP defaults (upload_max_filesize=2M, post_max_size=8M) reject normal phone
# photos before Laravel validation runs; raise them for the listing form.
RUN { echo "upload_max_filesize=12M"; echo "post_max_size=80M"; echo "max_file_uploads=20"; echo "memory_limit=256M"; } > /usr/local/etc/php/conf.d/uploads.ini

# Apache: docroot, mod_rewrite and PORT through Apache's Listen directive.
RUN a2enmod rewrite headers
RUN sed -ri 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' \
        /etc/apache2/sites-available/000-default.conf /etc/apache2/apache2.conf
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
# Laravel routes everything through public/.htaccess, so Apache must honour it.
RUN sed -ri 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf

# Composer from the official image.
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Application code.
COPY composer.json composer.lock ./
# --no-scripts: artisan isn't copied yet; package:discover runs at container start.
RUN composer install --no-dev --no-scripts --no-autoloader --no-interaction --no-progress

COPY . .
# Package discovery boots the app, which needs runtime env vars, so it runs in start-container.sh.
RUN composer dump-autoload --optimize --no-dev --no-interaction --no-scripts
COPY --from=node /app/public/build public/build

# Writable storage for the framework (cache, sessions when file-based, logs).
RUN mkdir -p storage/framework/{cache/data,sessions,testing,views} storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache

# Apache Listen honors Render's PORT at runtime.
ENV PORT=10000

EXPOSE 10000

# On start: apply the PORT, warm the caches, migrate, then boot Apache.
COPY start-container.sh /usr/local/bin/start-container
RUN chmod +x /usr/local/bin/start-container

CMD ["/usr/local/bin/start-container"]
