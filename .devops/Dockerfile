
# syntax=docker/dockerfile:1.7

ARG PHP_VERSION=8.3

# ------------------------------------------------------------------------------
# Stage 1: Production Composer dependencies
# ------------------------------------------------------------------------------
FROM php:${PHP_VERSION}-cli-bookworm AS composer_deps

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        unzip \
        libcurl4-openssl-dev \
        libfreetype6-dev \
        libjpeg62-turbo-dev \
        libonig-dev \
        libpng-dev \
        libwebp-dev \
    && docker-php-ext-configure gd \
        --with-freetype \
        --with-jpeg \
        --with-webp \
    && docker-php-ext-install -j"$(nproc)" \
        curl \
        mbstring \
        pdo_mysql \
        mysqli \
        gd \
        opcache \
    && for ext in curl mbstring pdo_mysql mysqli gd "Zend OPcache"; do \
        php -m | grep -Fxiq "${ext}" \
        || { echo "Missing Composer build PHP extension: ${ext}" >&2; exit 1; }; \
    done \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /app

COPY composer.json composer.lock ./

RUN composer install \
    --no-dev \
    --no-interaction \
    --prefer-dist \
    --no-progress \
    --no-scripts \
    --no-autoloader

COPY app ./app
COPY bootstrap ./bootstrap
COPY database ./database
COPY routes ./routes

RUN composer dump-autoload \
    --no-dev \
    --optimize \
    --no-scripts \
    && composer check-platform-reqs --no-dev

# ------------------------------------------------------------------------------
# Stage 2: Production PHP 8.3 + Apache runtime
# ------------------------------------------------------------------------------
FROM php:${PHP_VERSION}-apache-bookworm AS runtime

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        ca-certificates \
        curl \
        libcurl4-openssl-dev \
        libfreetype6-dev \
        libjpeg62-turbo-dev \
        libonig-dev \
        libpng-dev \
        libwebp-dev \
    && apt-mark manual \
        libcurl4 \
        libfreetype6 \
        libjpeg62-turbo \
        libonig5 \
        libpng16-16 \
        libwebp7 \
    && docker-php-ext-configure gd \
        --with-freetype \
        --with-jpeg \
        --with-webp \
    && docker-php-ext-install -j"$(nproc)" \
        curl \
        mbstring \
        pdo_mysql \
        mysqli \
        gd \
        opcache \
    && for ext in curl mbstring pdo_mysql mysqli gd "Zend OPcache" openssl fileinfo dom tokenizer ctype json xml; do \
        php -m | grep -Fxiq "${ext}" \
        || { echo "Missing required PHP extension: ${ext}" >&2; exit 1; }; \
    done \
    && apt-get purge -y --auto-remove \
        libcurl4-openssl-dev \
        libfreetype6-dev \
        libjpeg62-turbo-dev \
        libonig-dev \
        libpng-dev \
        libwebp-dev \
    && rm -rf /var/lib/apt/lists/*

# ------------------------------------------------------------------------------
# PHP production configuration
# ------------------------------------------------------------------------------
RUN cp /usr/local/etc/php/php.ini-production /usr/local/etc/php/php.ini \
    && { \
        echo "expose_php = Off"; \
        echo "display_errors = Off"; \
        echo "display_startup_errors = Off"; \
        echo "log_errors = On"; \
        echo "error_log = /proc/self/fd/2"; \
        echo "upload_max_filesize = 20M"; \
        echo "post_max_size = 25M"; \
        echo "memory_limit = 256M"; \
        echo "max_execution_time = 60"; \
        echo "opcache.enable = 1"; \
        echo "opcache.enable_cli = 0"; \
        echo "opcache.memory_consumption = 128"; \
        echo "opcache.interned_strings_buffer = 16"; \
        echo "opcache.max_accelerated_files = 10000"; \
        echo "opcache.validate_timestamps = 0"; \
        echo "opcache.save_comments = 1"; \
    } > /usr/local/etc/php/conf.d/99-divingems.ini

# ------------------------------------------------------------------------------
# Apache configuration
# ------------------------------------------------------------------------------
RUN a2enmod rewrite headers \
    && (a2disconf -q other-vhosts-access-log || true) \
    && sed -ri 's/^Listen 80$/Listen 8080/' /etc/apache2/ports.conf \
    && { \
        echo "<VirtualHost *:8080>"; \
        echo "    ServerAdmin webmaster@localhost"; \
        echo "    DocumentRoot /var/www/html/public"; \
        echo ""; \
        echo "    <Directory /var/www/html/public>"; \
        echo "        Options -Indexes +FollowSymLinks"; \
        echo "        AllowOverride All"; \
        echo "        Require all granted"; \
        echo "    </Directory>"; \
        echo ""; \
        echo "    ErrorLog /proc/self/fd/2"; \
        echo "    CustomLog /proc/self/fd/1 combined"; \
        echo "</VirtualHost>"; \
    } > /etc/apache2/sites-available/000-default.conf \
    && printf "ServerName localhost\n" > /etc/apache2/conf-available/servername.conf \
    && a2enconf servername \
    && mkdir -p \
        /var/run/apache2 \
        /var/lock/apache2 \
        /var/log/apache2 \
    && chown -R www-data:www-data \
        /var/run/apache2 \
        /var/lock/apache2 \
        /var/log/apache2 \
    && su -s /bin/sh www-data -c "apache2ctl -t"

WORKDIR /var/www/html

# ------------------------------------------------------------------------------
# Application source and Composer dependencies
# ------------------------------------------------------------------------------
COPY --chown=root:www-data . /var/www/html

COPY --from=composer_deps \
    --chown=root:www-data \
    /app/vendor \
    /var/www/html/vendor

# ------------------------------------------------------------------------------
# Laravel writable directories and seed images
# ------------------------------------------------------------------------------
RUN mkdir -p \
        /var/www/html/storage/app/private \
        /var/www/html/storage/app/public \
        /var/www/html/storage/framework/cache/data \
        /var/www/html/storage/framework/sessions \
        /var/www/html/storage/framework/testing \
        /var/www/html/storage/framework/views \
        /var/www/html/storage/logs \
        /var/www/html/bootstrap/cache \
        /var/www/html/public/images/uploads \
        /var/www/html/public/images/categories \
        /var/www/html/public/images/hero \
        /var/www/html/public/images/about \
        /var/www/html/public/images/themes \
        /var/www/html/public/images/products \
        /opt/divingems/seed-images \
    && cp -a /var/www/html/public/images/. /opt/divingems/seed-images/ \
    && ln -sfn \
        /var/www/html/storage/app/public \
        /var/www/html/public/storage \
    && chown -h www-data:www-data /var/www/html/public/storage \
    && chown -R www-data:www-data \
        /var/www/html/storage \
        /var/www/html/bootstrap/cache \
        /var/www/html/public/images \
        /opt/divingems/seed-images \
    && chmod -R ug+rwX \
        /var/www/html/storage \
        /var/www/html/bootstrap/cache \
        /var/www/html/public/images \
    && chmod -R a+rX /opt/divingems/seed-images \
    && chmod 0755 /var/www/html/bin/start_app.sh \
    && su -s /bin/sh www-data -c \
        "APP_ENV=production php artisan package:discover --ansi"

# ------------------------------------------------------------------------------
# Runtime
# ------------------------------------------------------------------------------
EXPOSE 8080

USER www-data

STOPSIGNAL SIGWINCH

CMD ["/var/www/html/bin/start_app.sh"]
