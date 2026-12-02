FROM php:8.3-apache

# Extensions PHP pour MariaDB
RUN docker-php-ext-install pdo pdo_mysql

# Activer la réécriture d'URL
RUN a2enmod rewrite

# Le site est servi depuis public/
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' \
    /etc/apache2/sites-available/*.conf \
    /etc/apache2/apache2.conf \
    /etc/apache2/conf-available/*.conf

# Outils utiles + Composer
RUN apt-get update && apt-get install -y git unzip && rm -rf /var/lib/apt/lists/*
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html