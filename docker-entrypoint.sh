#!/bin/sh
set -e

# Fix permissions for storage and cache
mkdir -p storage/logs storage/app storage/framework/cache storage/framework/sessions storage/framework/views bootstrap/cache
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

# Clear cache
rm -f bootstrap/cache/*.php

# Run php-fpm
exec "$@"
