FROM php:8.2.1-fpm

RUN apt-get update && apt-get install -y \
    build-essential \
    libfreetype-dev \
    libjpeg62-turbo-dev \
    libpng-dev \
    libzip-dev \
    locales \
    zip \
    jpegoptim optipng pngquant gifsicle \
    vim \
    unzip \
    git \
    curl \
    && rm -rf /var/lib/apt/lists/*

RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) gd pdo_mysql mysqli zip

RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

WORKDIR /var/www/html/tcc-cola

COPY ./src /var/www/html/tcc-cola

RUN mkdir -p storage/logs storage/app storage/framework/cache \
    storage/framework/sessions storage/framework/views bootstrap/cache

RUN chown -R www-data:www-data /var/www/html/tcc-cola
RUN chmod -R 775 storage bootstrap/cache

# Add health check
HEALTHCHECK --interval=30s --timeout=3s --start-period=40s --retries=3 \
  CMD php artisan --version || exit 1

EXPOSE 9000

USER www-data

RUN rm -f bootstrap/cache/*.php

RUN php artisan db:seed DatabaseProvaSeeder

CMD ["php-fpm"]
