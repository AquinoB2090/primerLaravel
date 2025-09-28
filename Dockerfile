FROM php:8.2-fpm
RUN apt-get update && apt-get install -y git unzip libzip-dev libpng-dev libonig-dev libicu-dev libxml2-dev \
    && docker-php-ext-install pdo_mysql zip gd intl mbstring xml \
    && rm -rf /var/lib/apt/lists/*
WORKDIR /var/www
COPY . /var/www
RUN chown -R www-data:www-data storage bootstrap/cache || true
EXPOSE 9000
CMD ["php-fpm"]
