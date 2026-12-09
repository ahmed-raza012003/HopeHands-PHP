FROM php:8.2-apache

# mysqli is required by the app (includes/config.php + *_action.php)
RUN docker-php-ext-install mysqli && a2enmod rewrite

WORKDIR /var/www/html
COPY . /var/www/html/
RUN chown -R www-data:www-data /var/www/html

EXPOSE 80
