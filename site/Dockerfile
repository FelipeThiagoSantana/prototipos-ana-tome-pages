# syntax=docker/dockerfile:1
# Imagem do site Ana Tomé (Laravel 13) para HML/produção.
# Alvos: "app" (PHP-FPM com o código) e "web" (nginx com os arquivos públicos).

ARG PHP_VERSION=8.3

############################
# 1) Dependências PHP (Composer)
############################
FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --no-scripts --no-autoloader --prefer-dist --ignore-platform-reqs
COPY . .
RUN composer dump-autoload --no-dev --optimize --classmap-authoritative --no-scripts

############################
# 2) Assets do front (Vite)
############################
FROM node:22-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci --no-audit --no-fund
COPY . .
# o Vite/Tailwind precisa ler as views e classes PHP para gerar o CSS
COPY --from=vendor /app/vendor ./vendor
RUN npm run build

############################
# 3) App PHP-FPM
############################
FROM php:${PHP_VERSION}-fpm-alpine AS app
WORKDIR /var/www/html

COPY --from=mlocati/php-extension-installer:latest /usr/bin/install-php-extensions /usr/local/bin/
RUN install-php-extensions pdo_mysql intl zip gd exif bcmath pcntl \
    && apk add --no-cache mariadb-client tzdata \
    && cp /usr/share/zoneinfo/America/Sao_Paulo /etc/localtime

COPY docker/php/php.ini /usr/local/etc/php/conf.d/zz-app.ini
COPY docker/php/entrypoint.sh /usr/local/bin/entrypoint
RUN chmod +x /usr/local/bin/entrypoint

COPY --chown=www-data:www-data . .
COPY --chown=www-data:www-data --from=vendor /app/vendor ./vendor
COPY --chown=www-data:www-data --from=assets /app/public/build ./public/build
RUN rm -f public/storage && ln -s ../storage/app/public public/storage \
    && mkdir -p storage/app/public storage/app/private storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache

ENTRYPOINT ["entrypoint"]
CMD ["php-fpm"]

############################
# 4) nginx com os arquivos públicos
############################
FROM nginx:1.27-alpine AS web
COPY docker/nginx/default.conf /etc/nginx/conf.d/default.conf
COPY --from=app /var/www/html/public /var/www/html/public
