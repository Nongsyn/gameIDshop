FROM php:8.4-apache

RUN docker-php-ext-install pdo_mysql mysqli

RUN a2enmod rewrite

WORKDIR /var/www/html

COPY docker/php/000-default.conf /etc/apache2/sites-available/000-default.conf

EXPOSE 80