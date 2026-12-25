FROM php:8.2-apache

# mbstring needs oniguruma headers; pdo_mysql is bundled
RUN apt-get update \
 && apt-get install -y --no-install-recommends libonig-dev \
 && rm -rf /var/lib/apt/lists/* \
 && docker-php-ext-install pdo_mysql mbstring \
 && a2enmod rewrite

COPY . /var/www/html/
RUN rm -f /var/www/html/Dockerfile

EXPOSE 80

# Railway routes traffic to $PORT; make Apache listen there when it is set.
CMD ["sh","-c","if [ -n \"$PORT\" ]; then sed -i \"s/Listen 80/Listen $PORT/\" /etc/apache2/ports.conf; sed -i \"s/:80/:$PORT/\" /etc/apache2/sites-available/000-default.conf; fi; apache2-foreground"]
