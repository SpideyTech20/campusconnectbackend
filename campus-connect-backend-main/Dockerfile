FROM php:8.4-apache

# Install system dependencies & PHP extensions (including pdo_pgsql for Render Postgres)
RUN apt-get update && apt-get install -y \
    git unzip libpq-dev libicu-dev libzip-dev libxml2-dev \
    && docker-php-ext-install pdo pdo_pgsql pdo_mysql intl zip bcmath xml \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

# Point Apache DocumentRoot to Laravel's /public folder
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .

RUN composer install --no-dev --optimize-autoloader --no-interaction \
    && chown -R www-data:www-data storage bootstrap/cache

COPY docker/start.sh /usr/local/bin/start.sh
RUN chmod +x /usr/local/bin/start.sh

CMD ["/usr/local/bin/start.sh"]