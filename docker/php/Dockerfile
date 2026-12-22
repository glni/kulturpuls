FROM php:8.6-apache

RUN docker-php-ext-install pdo_mysql
RUN apt-get update \
    && apt-get install -y --no-install-recommends imagemagick \
    && rm -rf /var/lib/apt/lists/*
RUN install -d -o www-data -g www-data -m 0700 /var/lib/kulturpuls-admin \
    /var/lib/kulturpuls-admin/sessions /var/lib/kulturpuls-admin/login-attempts
RUN a2enmod headers \
    && install -d -o www-data -g www-data -m 0755 /var/www/html/public/uploads

COPY public/event-image.php /tmp/event-image.php
RUN php -r 'require "/tmp/event-image.php"; printf("<FilesMatch \"%s\">\n    Require all granted\n</FilesMatch>\n", eventUploadFilenamePattern());' \
    > /etc/apache2/event-upload-files.conf && rm /tmp/event-image.php
COPY docker/php/000-default.conf /etc/apache2/sites-available/000-default.conf
