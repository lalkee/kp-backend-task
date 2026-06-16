FROM php:8.5-fpm

# Install system dependencies and the mysqli extension
RUN apt-get update && apt-get install -y git zip unzip \
    && docker-php-ext-install mysqli

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Set working directory
WORKDIR /var/www/html
