FROM l3l0/php:8.5-apache-bookworm

ARG UID=1000
ARG GID=1000

ENV APP_ROOT=/var/www/project

WORKDIR ${APP_ROOT}

RUN apt-get update \
    && apt-get install -y --no-install-recommends libldap2-dev \
    && docker-php-ext-configure ldap --with-libdir=lib/x86_64-linux-gnu \
    && docker-php-ext-install ldap \
    && rm -rf /var/lib/apt/lists/* \
    && groupmod -o -g "${GID}" www-data \
    && usermod -o -u "${UID}" -g "${GID}" www-data \
    && mkdir -p "${APP_ROOT}" \
    && chown -R www-data:www-data "${APP_ROOT}" \
    && printf 'ServerName localhost\n' > /etc/apache2/conf-available/server-name.conf \
    && a2enconf server-name

COPY docker/php/000-default.conf /etc/apache2/sites-available/000-default.conf
