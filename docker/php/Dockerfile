FROM php:8.6-apache

RUN docker-php-ext-install pdo_mysql
RUN apt-get update \
    && apt-get install -y --no-install-recommends libjpeg62-turbo-dev libpng-dev libwebp-dev \
    && docker-php-ext-configure gd --with-jpeg --with-webp \
    && docker-php-ext-install gd \
    && rm -rf /var/lib/apt/lists/*
RUN install -d -o www-data -g www-data -m 0700 /var/lib/kulturpuls-admin \
    /var/lib/kulturpuls-admin/sessions /var/lib/kulturpuls-admin/login-attempts
RUN a2enmod headers \
    && install -d -o www-data -g www-data -m 0755 /var/www/html/public/uploads

COPY 000-default.conf /etc/apache2/sites-available/000-default.conf
