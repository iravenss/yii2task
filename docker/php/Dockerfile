FROM php:8.3-fpm-bookworm

# Надёжная установка расширений (в т.ч. xdebug без сбоев pecl REST)
ADD https://github.com/mlocati/docker-php-extension-installer/releases/latest/download/install-php-extensions /usr/local/bin/
RUN chmod +x /usr/local/bin/install-php-extensions \
    && install-php-extensions intl pdo_mysql zip gd opcache xdebug

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

RUN echo "xdebug.mode=develop,debug\nxdebug.start_with_request=trigger\nxdebug.client_host=host.docker.internal\nxdebug.client_port=9003" \
    > /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini

WORKDIR /var/www/html

USER root
RUN mkdir -p /var/www/.composer \
    && chown -R www-data:www-data /var/www/.composer \
    && apt-get update \
    && apt-get install -y --no-install-recommends unzip \
    && rm -rf /var/lib/apt/lists/* \
    && usermod -u 1000 www-data && groupmod -g 1000 www-data

USER www-data
