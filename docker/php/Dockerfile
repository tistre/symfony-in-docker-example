#
# PHP installation, see https://hub.docker.com/_/php
#

FROM php:8.6-fpm

# Use the recommended php.ini
RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

# Install the PHP intl extension
RUN apt-get update \
    && apt-get install -y --no-install-recommends libicu-dev \
    && docker-php-ext-install intl \
    && rm -rf /var/lib/apt/lists/*

# Install the PHP mbstring extension
RUN if ! php -m | grep -qi '^mbstring$'; then \
        apt-get update \
        && apt-get install -y --no-install-recommends libonig-dev \
        && docker-php-ext-install mbstring \
        && rm -rf /var/lib/apt/lists/*; \
    fi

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
