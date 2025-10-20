# ===========================
# 1️⃣ Build Frontend Assets
# ===========================
FROM node:20-alpine AS build-frontend

# Set working directory
WORKDIR /app

# Copy only the frontend files needed for install
COPY package*.json vite.config.* ./
COPY resources ./resources

# Install and build
RUN npm i && npm run build


# ===========================
# 2️⃣ Build Backend (Laravel)
# ===========================
FROM php:8.2-fpm-alpine AS backend

# Install system dependencies
RUN apk add --no-cache \
    bash git unzip curl icu-dev libpng-dev libjpeg-turbo-dev libwebp-dev libzip-dev oniguruma-dev \
    && docker-php-ext-configure gd --with-jpeg --with-webp \
    && docker-php-ext-install pdo pdo_mysql gd zip intl opcache

# Set working directory
WORKDIR /var/www/html

# Copy composer from official image
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Copy Laravel backend files
COPY . .

# Copy built frontend assets from first stage
COPY --from=build-frontend /app/public ./public

# Install PHP dependencies (no dev, optimized)
RUN composer install --no-dev --optimize-autoloader --no-interaction --prefer-dist

# Cache Laravel configuration, routes, and views
RUN php artisan config:cache && \
    php artisan route:cache && \
    php artisan view:cache

# Set correct permissions for Laravel writable directories
RUN chown -R www-data:www-data storage bootstrap/cache

# Expose PHP-FPM port
EXPOSE 9000

# Start PHP-FPM
CMD ["php-fpm"]
