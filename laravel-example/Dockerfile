FROM php:8.4-fpm

# Install system dependencies and PHP extensions
RUN apt-get update && apt-get install -y \
    git unzip libzip-dev libpng-dev libonig-dev libxml2-dev \
    zip curl mariadb-client \
    && docker-php-ext-install pdo_mysql zip bcmath

# Set working directory
WORKDIR /var/www/html

# Copy project files
COPY . .

# Install Composer
COPY --from=composer:2.8 /usr/bin/composer /usr/bin/composer

# Install PHP dependencies
RUN composer install --no-dev --prefer-dist --no-interaction

# Laravel-specific permissions
RUN chmod -R 775 storage bootstrap/cache && \
    chown -R www-data:www-data .

# Expose port (Cloud Run default)
EXPOSE 8080

# Use PHP's built-in server for simplicity
CMD php -S 0.0.0.0:8080 -t public