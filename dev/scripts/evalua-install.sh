#!/bin/sh
# Instala Moodle la primera vez y, en las siguientes, aplica la actualización
# que instala o actualiza local_evalua. Se ejecuta dentro del contenedor:
#   docker compose exec moodle evalua-install
set -e

if [ "$(id -u)" = "0" ]; then
    # Moodle tiene que escribir como www-data, que es el usuario de Apache.
    exec runuser -u www-data -- "$0" "$@"
fi

cd /var/www/html

if [ ! -f config.php ]; then
    : "${MOODLE_DB_PASSWORD:?Falta MOODLE_DB_PASSWORD en dev/.env}"
    : "${MOODLE_ADMIN_PASSWORD:?Falta MOODLE_ADMIN_PASSWORD en dev/.env}"

    php admin/cli/install.php --non-interactive --agree-license \
        --lang=en \
        --wwwroot="${MOODLE_WWWROOT:-http://localhost:8085}" \
        --dataroot=/var/www/moodledata \
        --dbtype=pgsql --dbhost=db --dbname=moodle --dbuser=moodle \
        --dbpass="$MOODLE_DB_PASSWORD" \
        --fullname="Moodle local para Evalua" --shortname="evalua-dev" \
        --adminuser=admin --adminpass="$MOODLE_ADMIN_PASSWORD" \
        --adminemail=admin@example.com --supportemail=admin@example.com
else
    php admin/cli/upgrade.php --non-interactive
fi

php admin/cli/purge_caches.php
echo "Moodle listo en ${MOODLE_WWWROOT:-http://localhost:8085} (usuario: admin)."
