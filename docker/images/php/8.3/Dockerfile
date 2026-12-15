FROM php:8.3-fpm

ARG WWWGROUP=1000
ARG WWWUSER=1000

ARG NODE_VERSION=20

WORKDIR /var/www/html

ENV DEBIAN_FRONTEND noninteractive
ENV TZ=UTC
RUN ln -snf /usr/share/zoneinfo/$TZ /etc/localtime && echo $TZ > /etc/timezone

# Common
RUN apt update && apt -y upgrade
RUN apt install -y gnupg gosu curl ca-certificates zip unzip git supervisor sqlite3 libcap2-bin libpng-dev node-corepack memcached libmemcached-tools

# Set user permissions
RUN groupmod -o -g $WWWGROUP www-data
RUN usermod -o -u $WWWUSER -g $WWWGROUP www-data

# Configure PHP
COPY --from=mlocati/php-extension-installer /usr/bin/install-php-extensions /usr/local/bin/
RUN install-php-extensions pdo_mysql gd zip intl curl mbstring xml bcmath readline memcached redis xdebug
COPY ./php.ini /usr/local/etc/php/conf.d/php.ini
COPY ./www.conf /usr/local/etc/php-fpm.d/www.conf

# Install build tools
COPY --from=composer:latest /usr/bin/composer /usr/local/bin/composer

# Cleanup
RUN apt -y autoremove && apt clean && rm -rf /var/lib/apt/lists/* /tmp/* /var/tmp/*

# Install certs
COPY ./certs/vanilla.local.crt /usr/local/share/ca-certificates/vanilla.local.crt
COPY ./certs/wildcard.vanilla.local.crt /usr/local/share/ca-certificates/wildcard.vanilla.local.crt
RUN chmod 644 /usr/local/share/ca-certificates/vanilla.local.crt \
    && chmod 644 /usr/local/share/ca-certificates/wildcard.vanilla.local.crt \
    && update-ca-certificates

CMD ["php-fpm", "-F"]
