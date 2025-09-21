FROM php:8.2.1-fpm
RUN apt-get update && apt-get install -y \
                libfreetype-dev \
                libjpeg62-turbo-dev \
                libpng-dev \
        && docker-php-ext-configure gd --with-freetype --with-jpeg \
        && docker-php-ext-install -j$(nproc) gd

#php artisan migrate:generate 

RUN apt-get update && apt-get install -y \
    build-essential \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    locales \
    zip \
    jpegoptim optipng pngquant gifsicle \
    vim \
    unzip \
    git \
    curl \
    libzip-dev



RUN docker-php-ext-install pdo_mysql
RUN docker-php-ext-install mysqli
# mbstring zip exif pcntl
# RUN docker-php-ext-configure gd --with-gd --with-freetype-dir=/usr/include/ --with-jpeg-dir=/usr/include/ --with-png-dir=/usr/include/
# RUN docker-php-ext-install gd


RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer


COPY ./src /var/www/html/tcc-cola
RUN ls -la 
RUN pwd

WORKDIR /var/www/html/tcc-cola
RUN ls -la 

#RUN mkdir -p storage/logs storage/app storage/framework/cache \
#    storage/framework/sessions storage/framework/views bootstrap/cache 

#RUN touch storage/logs/laravel.log

RUN chown -R www-data:www-data storage bootstrap/cache /var/www/html/tcc-cola
RUN chmod -R 775 storage bootstrap/cache

RUN ls -la 

#RUN chmod -R 775 database/migrations

EXPOSE 9000

USER www-data

RUN php artisan config:clear
RUN php artisan optimize:clear
RUN rm -f bootstrap/cache/*.php

CMD ["php-fpm"]
