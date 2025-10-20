# ==================================
# Stage 1 — Build Frontend (Vite)
# ==================================
FROM node:20-alpine AS build-frontend
WORKDIR /app

COPY package*.json ./
RUN npm install
COPY . .
RUN npm run build

# ==================================
# Stage 2 — Laravel + PHP Runtime
# ==================================
FROM php:8.2-fpm-alpine AS app
WORKDIR /var/www/html

# Install dependencies and PHP extensions
RUN apk add --no-cache bash git curl zip unzip libpng-dev oniguruma-dev libxml2-dev icu-dev \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd intl

# Copy app files
COPY . .

# Copy built frontend assets
COPY --from=build-frontend /app/public ./public

# Install composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Install dependencies
RUN composer install --no-interaction --prefer-dist --optimize-autoloader --no-dev

# Fix permissions
RUN chmod -R 775 storage bootstrap/cache && chown -R www-data:www-data storage bootstrap/cache

# Cache Laravel config
RUN php artisan config:cache && php artisan route:cache

EXPOSE 8000
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]
