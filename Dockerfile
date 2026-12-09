FROM php:8.2-apache

# mysqli is required by the app (includes/config.php + *_action.php)
RUN docker-php-ext-install mysqli && a2enmod rewrite

WORKDIR /var/www/html
COPY . /var/www/html/
RUN chown -R www-data:www-data /var/www/html

EXPOSE 80
# config.php is git-ignored, so generate an env-based one at build time
RUN printf '<?php\n$DBServer = getenv("DB_HOST") ?: "localhost";\n$DBUser = getenv("DB_USER") ?: "mysoul";\n$DBPass = getenv("DB_PASS") ?: "mysoul";\n$DBName = getenv("DB_NAME") ?: "hopehands";\ndate_default_timezone_set("Asia/Karachi");\n?>\n' > /var/www/html/includes/config.php
