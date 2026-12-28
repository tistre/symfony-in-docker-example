#
# PHP installation, see https://hub.docker.com/_/php
#

FROM php:8.6-fpm

#
# Composer installation, see https://hub.docker.com/_/composer
#

# Composer needs these to download and extract packages
RUN apt-get update \
    && apt-get install -y --no-install-recommends git unzip \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

#
# Symfony CLI installation, see https://symfony.com/download
#

COPY --from=ghcr.io/symfony-cli/symfony-cli:latest /usr/local/bin/symfony /usr/local/bin/symfony

#
# Runtime defaults
#

WORKDIR /opt/app
