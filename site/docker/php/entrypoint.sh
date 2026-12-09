#!/bin/sh
set -e
cd /var/www/html

# Só o container principal (php-fpm) prepara o banco e os caches.
if [ "$1" = "php-fpm" ]; then
    echo "Aguardando o MariaDB em ${DB_HOST}:${DB_PORT:-3306}..."
    i=0
    until mariadb-admin ping -h"${DB_HOST}" -P"${DB_PORT:-3306}" -u"${DB_USERNAME}" -p"${DB_PASSWORD}" --skip-ssl --silent >/dev/null 2>&1; do
        i=$((i+1))
        if [ "$i" -ge 60 ]; then echo "MariaDB não respondeu em 120s"; exit 1; fi
        sleep 2
    done

    mkdir -p storage/app/public storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs
    chown -R www-data:www-data storage bootstrap/cache

    php artisan migrate --force

    php artisan optimize:clear >/dev/null
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
    php artisan event:cache

    # os comandos acima rodam como root: devolve a posse para o usuário do PHP-FPM
    chown -R www-data:www-data storage bootstrap/cache
fi

exec "$@"
