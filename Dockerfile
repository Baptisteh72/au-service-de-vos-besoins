FROM php:8.2-apache

# Installation des dépendances système et des extensions PHP (PDO MySQL + MongoDB)
RUN apt-get update && apt-get install -y libssl-dev git unzip \
    && docker-php-ext-install pdo pdo_mysql \
    && pecl install mongodb \
    && docker-php-ext-enable mongodb

# Installation de Composer pour gérer la bibliothèque mongodb/mongodb
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Activation de mod_rewrite d'Apache
RUN a2enmod rewrite

WORKDIR /var/www/html