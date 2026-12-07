# syntax=docker/dockerfile:1
ARG PHP_VERSION=8.4

FROM php:${PHP_VERSION}-cli AS base

ARG PHP_VERSION=8.4
ARG UID=1000
ARG GID=1000
ARG USER=phalcon
ARG GROUP=phalcon

# System packages + the PHP extensions the parser's toolchain needs + an unprivileged user.
RUN <<EOT
set -eux
groupadd -g "${GID}" "${GROUP}"
useradd -l -m -u "${UID}" -g "${GID}" -s /bin/bash "${USER}"
apt-get update -y
apt-get install -yq --no-install-recommends \
    curl git unzip zip libonig-dev libzip-dev locales
sed -i -e 's/# en_US.UTF-8 UTF-8/en_US.UTF-8 UTF-8/' /etc/locale.gen
dpkg-reconfigure --frontend=noninteractive locales
update-locale LANG=en_US.UTF-8
docker-php-ext-install mbstring zip
git config --system --add safe.directory /srv
apt-get clean -y
rm -rf /var/lib/apt/lists/*
EOT

COPY --from=composer/composer:2 /usr/bin/composer /usr/bin/composer

# pcov for line/branch coverage.
# PIE installs and enables pcov. It is only available during this step.
RUN --mount=type=bind,from=ghcr.io/php/pie:1-bin,source=/pie,target=/usr/local/bin/pie <<EOT
set -eux
apt-get update -y
apt-get install -yq --no-install-recommends ${PHPIZE_DEPS}
if php -r 'exit(PHP_VERSION_ID < 80600 ? 0 : 1);'; then
    pie install --no-cache pecl/pcov
else
    # The pcov release does not compile on PHP 8.6. Use the development
    # branch until there is a release that supports PHP 8.6.
    pie install --no-cache pecl/pcov:dev-develop
fi
apt-get clean -y
rm -rf /var/lib/apt/lists/*
EOT

COPY resources/docker/extra.ini /usr/local/etc/php/conf.d/zz-cli-options-parser.ini
COPY --chown=${UID}:${GID} resources/docker/.bashrc /home/${USER}/.bashrc

ENV HOME=/home/${USER} \
    COMPOSER_HOME=/home/${USER}/.composer \
    LANG=en_US.UTF-8 \
    LANGUAGE=en_US.UTF-8 \
    LC_ALL=en_US.UTF-8

RUN install -d -m 0775 -o "${USER}" -g "${GROUP}" /srv
WORKDIR /srv
USER ${USER}

# No app code baked in: the compose bind mount provides /srv at runtime and
# `composer install` runs there. Keepalive so `docker compose up -d` holds the
# container open for `exec`.
CMD ["sleep", "infinity"]
