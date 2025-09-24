FROM unit:php8.4 AS builder

USER root

RUN apt-get update && apt-get install -y \
    gcc \
    make \
    autoconf \
    pkg-config \
    libicu-dev \
    libpq-dev \
    libzip-dev \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /tmp/build

RUN docker-php-ext-install pdo_mysql opcache intl zip

FROM builder AS dev-composer

WORKDIR /app

COPY . /app

RUN composer install --optimize-autoloader --no-interaction --no-progress

FROM unit:php8.4 AS development

RUN apt-get update && apt-get install -y --no-install-recommends \
    libpq-dev \
    libicu-dev \
    libzip-dev \
    libfcgi-bin \
    procps \
    && apt-get autoremove -y && apt-get clean && rm -rf /var/lib/apt/lists/* /tmp/* /var/tmp/*

ENV PHP_INI_DIR=/usr/local/etc/php
RUN mv "$PHP_INI_DIR/php.ini-development" "$PHP_INI_DIR/php.ini" || true

COPY --from=builder /usr/local/lib/php/extensions/ /usr/local/lib/php/extensions/
COPY --from=builder /usr/local/etc/php/conf.d/ /usr/local/etc/php/conf.d/
COPY --from=builder /usr/local/bin/docker-php-ext-* /usr/local/bin/

COPY --from=dev-composer /app /app

COPY .docker/unit/config.json /docker-entrypoint.d/config.json

RUN chown -R unit:unit /app/public \
    && chmod -R 755 /app/public \
    && chown -R unit:unit /app/storage \
    && chmod -R 775 /app/storage \
    && chmod -R 775 /app/bootstrap/cache

WORKDIR /app

EXPOSE 80
CMD ["unitd", "--no-daemon"]
