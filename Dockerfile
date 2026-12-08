FROM php:8.2-apache

RUN apt-get update && apt-get install -y libssl-dev git unzip \
    && docker-php-ext-install pdo pdo_mysql \
    && pecl install mongodb \
    && docker-php-ext-enable mongodb

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

RUN a2enmod rewrite

WORKDIR /var/www/html
COPY . /var/www/html

RUN cp connexion.example.php connexion.php
RUN composer install --no-dev --optimize-autoloader