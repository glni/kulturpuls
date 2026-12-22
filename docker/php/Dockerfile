FROM php:8.6-apache

RUN docker-php-ext-install pdo_mysql
RUN install -d -o www-data -g www-data -m 0700 /var/lib/kulturpuls-admin \
    /var/lib/kulturpuls-admin/sessions /var/lib/kulturpuls-admin/login-attempts

COPY 000-default.conf /etc/apache2/sites-available/000-default.conf
