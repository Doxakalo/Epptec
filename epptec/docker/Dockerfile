FROM php:8.2-apache

RUN sed -i 's/80/8085/g' /etc/apache2/ports.conf /etc/apache2/sites-available/000-default.conf \
    && sed -i 's|/var/www/html|/var/www|g' /etc/apache2/sites-available/000-default.conf \
    && a2enmod rewrite \
    && sed -i 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf \
    && docker-php-ext-install pdo pdo_mysql

RUN apt-get update \
    && apt-get install -y mariadb-client \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www

EXPOSE 8085