# ------------------------------------------------------------
# 1. Stage: Build Frontend Assets with Node
# ------------------------------------------------------------
FROM node:20-alpine AS frontend

WORKDIR /app

# Copy package files and install dependencies
COPY package*.json ./
RUN npm ci --omit=dev

# Copy all project files (for Vite build)
COPY . .

# Build the Vite assets
RUN npm run build


# ------------------------------------------------------------
# 2. Stage: Setup PHP + Composer + Apache
# ------------------------------------------------------------
FROM php:8.2-apache

# Install system dependencies & PHP extensions
RUN apt-get update && apt-get install -y \
    git unzip zip curl libpng-dev libjpeg-dev libfreetype6-dev libonig-dev libxml2-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo pdo_mysql mbstring exif pcntl bcmath gd \
    && a2enmod rewrite \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Set the working directory
WORKDIR /var/www/html

# Copy Laravel app from build stage
COPY --from=frontend /app ./

# Copy built Vite assets explicitly
COPY --from=frontend /app/public/build ./public/build

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Install PHP dependencies (optimize for production)
RUN composer install --no-dev --optimize-autoloader --no-interaction --prefer-dist

# Ensure proper permissions
RUN chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

# Set Apache DocumentRoot to Laravel's public directory
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/000-default.conf

# Expose Apache port
EXPOSE 8080

# Environment variables for Laravel
ENV APP_ENV=production
ENV APP_DEBUG=false

# Start Apache in foreground
CMD ["apache2-foreground"]
