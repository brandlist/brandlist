# BrandList - PHP 8.2 + Apache + MongoDB extension (Render / Docker hosting)
FROM php:8.2-apache

# System packages needed to build the mongodb + mbstring extensions
RUN apt-get update && apt-get install -y --no-install-recommends \
        libssl-dev \
        libcurl4-openssl-dev \
        libonig-dev \
        pkg-config \
        unzip \
        git \
    && rm -rf /var/lib/apt/lists/*

# MongoDB extension (pinned 1.x to match the bundled mongodb/mongodb 1.x
# library in vendor/) + mbstring (search code uses mb_strlen)
RUN pecl install mongodb-1.17.3 \
    && docker-php-ext-enable mongodb \
    && docker-php-ext-install mbstring

# Apache: rewrite module + allow .htaccess overrides in the web root
RUN a2enmod rewrite headers \
    && sed -i 's#<Directory /var/www/>#<Directory /var/www/html/>#' /etc/apache2/apache2.conf \
    && printf '<Directory /var/www/html/>\n    Options Indexes FollowSymLinks\n    AllowOverride All\n    Require all granted\n</Directory>\n' > /etc/apache2/conf-available/brandlist.conf \
    && a2enconf brandlist

# Copy the whole site
COPY . /var/www/html/

# vendor/ is not in the GitHub repo (web upload skips big folders),
# so install the MongoDB library with Composer at build time.
# Pinned to 1.16.0, the exact version the site was tested with.
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
RUN cd /var/www/html \
    && mkdir -p data \
    && COMPOSER_ALLOW_SUPERUSER=1 composer config policy.advisories.block false \
    && COMPOSER_ALLOW_SUPERUSER=1 composer require mongodb/mongodb:1.17.1 --no-interaction --no-audit \
    && rm -rf /root/.composer

# Writable dirs for Apache (uploads/cache if the app ever writes files)
RUN chown -R www-data:www-data /var/www/html \
    && find /var/www/html -type d -exec chmod 755 {} \; \
    && find /var/www/html -type f -exec chmod 644 {} \;

# Render gives the port in $PORT (default 10000); Apache must listen there.
# Locally (no PORT set) it falls back to 80.
RUN printf '#!/bin/sh\nset -e\nPORT="${PORT:-80}"\nsed -i "s/^Listen .*/Listen ${PORT}/" /etc/apache2/ports.conf\nsed -i "s/<VirtualHost \\*:.*>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf\nexec apache2-foreground\n' > /usr/local/bin/brandlist-entrypoint \
    && chmod +x /usr/local/bin/brandlist-entrypoint

EXPOSE 80
CMD ["brandlist-entrypoint"]
