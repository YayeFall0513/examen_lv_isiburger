
#Base officielle php + apache
FROM php:8.2-apache

#• Installation des extensions PHP nécessaires

RUN apt-get update && apt-get install -y \
    libpq-dev \
    zip \
    unzip \
    git \
    && docker-php-ext-install pdo pdo_pgsql

# Activation du module Apache mod_rewrite

RUN a2enmod rewrite

# Installation de Composer (essentiel pour un projet Laravel)
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

#• copier de la configuration prsonalisée de Apache

COPY docker/apache/vhost.conf /etc/apache2/sites-available/000-default.conf

# Copier les fichiers du projet dans le conteneur

COPY . /var/www/html

# Donner les bons droits

RUN chown -R www-data:www-data /var/www/html