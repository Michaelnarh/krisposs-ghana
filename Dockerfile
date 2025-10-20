# ===========================
# 1️⃣ Build Frontend Assets
# ===========================
FROM node:20-alpine AS build-frontend

WORKDIR /app
COPY package*.json vite.config.* ./
COPY resources ./resources

RUN npm i && npm run build


# ===========================
# 2️⃣ Build Backend (Laravel)
# ===========================
FROM php:8.2-fpm-alpine AS backend

# Install needed libraries and PHP extensions
RUN apk add --no-cache bash git unzip icu-dev libpng-dev libjpeg-turbo-dev libwebp-dev libzip-dev oniguruma-dev \
    && docker-php-ext-configure gd --with-jpeg --with-webp \
    && docker-php-ext-install pdo pdo_mysql gd zip intl mbstring

# Set working directory
WORKDIR /var/www/html

# Copy Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Copy app files
COPY . .
COPY --from=build-frontend /app/public ./public

# Install dependencies
RUN composer install --no-dev --optimize-autoloader --no-interaction --prefer-dist

# Cache configs and optimize
RUN php artisan config:cache && php artisan route:cache && php artisan view:cache

# Fix permissions for storage and cache folders
RUN chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

USER www-data


# ===========================
# 3️⃣ Production - Nginx + PHP-FPM
# ===========================
FROM nginx:1.27-alpine AS production

# Install PHP (FPM) to run alongside Nginx
RUN apk add --no-cache php82 php82-fpm php82-mysqli php82-pdo_mysql php82-opcache php82-session

# Copy Nginx config
COPY .render/nginx.conf /etc/nginx/conf.d/default.conf

# Copy Laravel app
COPY --from=backend /var/www/html /var/www/html

WORKDIR /var/www/html

# Expose HTTP port
EXPOSE 80

# Start Nginx + PHP-FPM
CMD ["/bin/sh", "-c", "php-fpm82 -D && nginx -g 'daemon off;'"]
