FROM php:8.3-fpm-bullseye

ENV ACCEPT_EULA=Y

RUN apt-get update && apt-get install -y \
    zlib1g-dev \
    libzip-dev \
    unzip \
    libpq-dev \
    libpng-dev \
    libicu-dev

RUN docker-php-ext-install \
    zip \
    pdo \
    intl \
    gd \
    sockets \
    bcmath

RUN apt-get update && apt-get install -y gnupg2 \
    && curl -sS https://packages.microsoft.com/keys/microsoft.asc | apt-key add - \
    && curl -sS https://packages.microsoft.com/config/debian/11/prod.list > /etc/apt/sources.list.d/mssql-release.list \
    && apt-get update \
    && apt-get install -y --no-install-recommends msodbcsql18 unixodbc-dev \
    && pecl install sqlsrv pdo_sqlsrv \
    && docker-php-ext-enable sqlsrv pdo_sqlsrv \
    && apt-get purge -y --autoremove gnupg2 unixodbc-dev

COPY --from=composer:latest /usr/bin/composer /usr/local/bin/composer

RUN apt-get clean \
    && rm -rf /var/lib/apt/lists/* /tmp/*

WORKDIR /var/www/app

EXPOSE 9000

CMD [ "php-fpm" ]