FROM php:8.4-apache

# Installer dépendances PHP + client MySQL
RUN apt-get update && apt-get install -y \
        zip unzip git libonig-dev libzip-dev default-mysql-client \
    && docker-php-ext-install pdo pdo_mysql mysqli mbstring zip \
    && rm -rf /var/lib/apt/lists/*

# Installer Composer
RUN php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');" \
    && php composer-setup.php --install-dir=/usr/local/bin --filename=composer \
    && rm composer-setup.php

WORKDIR /var/www/html

# Copier vhost
COPY apache/vhost.conf /etc/apache2/sites-available/000-default.conf

# Activer mod_rewrite
RUN a2enmod rewrite

# Exposer le port Apache
EXPOSE 80

# Commande par défaut
CMD ["apache2-foreground"]
