# ===========================
# 1️⃣ Build Frontend Assets
# ===========================
FROM node:18-alpine AS build-frontend

# Set working directory
WORKDIR /app

# Copy only the frontend files needed for install
COPY package*.json vite.config.* ./
COPY resources ./resources

# Install and build
RUN npm ci --omit=dev && npm run build

# ===========================
# 2️⃣ Build Backend (Laravel)
# ===========================
FROM php:8.3-fpm-alpine AS backend

# Install system dependencies
RUN apk add --no-cache bash git unzip libpng-dev libjpeg-turbo-dev libwebp-dev libzip-dev icu-dev oniguruma-dev \
    && docker-php-ext-configure gd --with-jpeg --with-webp \
    && docker-php-ext-install pdo pdo_mysql gd zip intl

# Set working directory
WORKDIR /var/www/html

# Copy composer from official image
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Copy backend files
COPY . .

# Copy built frontend assets from first stage
COPY --from=build-frontend /app/public ./public

# Install dependencies
RUN composer install --no-dev --optimize-autoloader --no-interaction --prefer-dist

# Cache Laravel bootstrap/config
RUN php artisan config:cache && php artisan route:cache && php artisan view:cache

# Set proper permissions
RUN chown -R www-data:www-data storage bootstrap/cache

# ===========================
# 3️⃣ Setup Nginx + PHP-FPM
# ===========================
FROM nginx:1.27-alpine AS production

# Copy Nginx config
COPY .render/nginx.conf /etc/nginx/conf.d/default.conf

# Copy built app from backend stage
COPY --from=backend /var/www/html /var/www/html

# Expose port 80
EXPOSE 80

# Start Nginx and PHP-FPM together
CMD ["/bin/sh", "-c", "php-fpm -D && nginx -g 'daemon off;'"]
