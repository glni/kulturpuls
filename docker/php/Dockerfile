FROM php:8.6-apache

RUN docker-php-ext-install pdo_mysql

COPY 000-default.conf /etc/apache2/sites-available/000-default.conf
