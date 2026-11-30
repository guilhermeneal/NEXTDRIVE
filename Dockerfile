FROM php:8.4-fpm-alpine

RUN apk add --no-cache nginx supervisor curl \
    && apk add --no-cache --virtual .build-deps $PHPIZE_DEPS curl-dev libxml2-dev oniguruma-dev \
    && docker-php-ext-install -j"$(nproc)" curl mbstring pdo_mysql xml opcache \
    && apk del .build-deps \
    && addgroup -g 1000 render-secrets \
    && addgroup www-data render-secrets \
    && cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && sed -i 's/^;clear_env = no/clear_env = no/' /usr/local/etc/php-fpm.d/www.conf \
    && sed -i 's/^;catch_workers_output = yes/catch_workers_output = yes/' /usr/local/etc/php-fpm.d/www.conf

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .
COPY aiven-ca.pem /var/www/html/aiven-ca.pem

RUN composer install --no-dev --prefer-dist --no-interaction --optimize-autoloader \
    && mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache

COPY docker/nginx.conf /etc/nginx/http.d/default.conf
COPY docker/php.ini /usr/local/etc/php/conf.d/zz-render.ini
COPY docker/entrypoint.sh /usr/local/bin/nextdrive-entrypoint
COPY docker/supervisord.conf /etc/supervisord.conf

RUN chmod +x /usr/local/bin/nextdrive-entrypoint

EXPOSE 10000
ENTRYPOINT ["/usr/local/bin/nextdrive-entrypoint"]
