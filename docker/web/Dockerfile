FROM php:8.2-apache

# Installation de l'extension MySQL
RUN docker-php-ext-install pdo pdo_mysql

# Activation de mod_rewrite
RUN a2enmod rewrite

# Copier le code source
COPY ../../src/ /var/www/html/

EXPOSE 80
