# Moodle local para desarrollar y probar local_evalua. No es para producción.
FROM moodlehq/moodle-php-apache:8.3

ARG MOODLE_VERSION=v5.1.1

# Código de Moodle dentro de la imagen (es rápido; montarlo desde Windows es lento).
RUN curl -fsSL "https://github.com/moodle/moodle/archive/refs/tags/${MOODLE_VERSION}.tar.gz" \
        | tar -xz --strip-components=1 -C /var/www/html \
    && mkdir -p /var/www/moodledata \
    && chown -R www-data:www-data /var/www/html /var/www/moodledata

# Desde Moodle 5.1 la raíz web es la carpeta public/.
COPY apache-moodle.conf /etc/apache2/sites-enabled/000-default.conf

COPY scripts/evalua-install.sh /usr/local/bin/evalua-install
RUN chmod +x /usr/local/bin/evalua-install
