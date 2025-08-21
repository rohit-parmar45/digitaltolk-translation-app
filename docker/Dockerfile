# Use a PHP-FPM specific image
FROM php:8.2-fpm-alpine

# Set the working directory
WORKDIR /var/www/html

# Install system dependencies and PHP extensions
RUN apk add --no-cache \
    git \
    build-base \
    autoconf \
    libxml2-dev \
    $PHPIZE_DEPS \
    && docker-php-ext-install pdo pdo_mysql opcache \
    && rm -rf /var/cache/apk/*

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Copy the application source code
COPY . .

# Expose port 9000
EXPOSE 9000

# Start PHP-FPM
CMD ["php-fpm"]
