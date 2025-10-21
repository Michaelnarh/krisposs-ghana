# ------------------------------------------------------------
# 1. Stage: Build Frontend Assets with Node
# ------------------------------------------------------------
FROM node:20-alpine AS frontend

WORKDIR /app

# Copy only files needed for building frontend
COPY package*.json ./
RUN npm install

# Copy rest of the app and build Vite assets
COPY . .
RUN npm run build

# ------------------------------------------------------------
# 2. Stage: Setup PHP + Composer + Apache
# ------------------------------------------------------------
FROM php:8.2-apache

# Install required PHP extensions
RUN apt-get update && apt-get install -y \
    git unzip zip curl libpng-dev libjpeg-dev libfreetype6-dev libonig-dev libxml2-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo pdo_mysql mbstring exif pcntl bcmath gd \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Enable Apache mod_rewrite
RUN a2enmod rewrite

# Copy Laravel app from builder
WORKDIR /var/www/html
COPY --from=frontend /app ./


# Copy the built frontend assets
COPY --from=frontend /app/public/build ./public/build



# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer


# Install PHP dependencies
RUN composer install --no-dev --optimize-autoloader

# Copy built frontend assets into Laravel public directory (just in case)
RUN cp -r /var/www/html/public/build /var/www/html/public/build || true

# Set proper permissions for storage and bootstrap/cache
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

# Expose web port
EXPOSE 8000

# Set environment variables for Laravel
ENV APP_ENV=production
ENV APP_DEBUG=false

# Run Laravel with built-in PHP server
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]
