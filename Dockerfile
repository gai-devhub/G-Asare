
# ==========================================
# BUILD FRONTEND ASSETS
# ==========================================
FROM node:22-alpine AS assets

WORKDIR /app

COPY . .

RUN npm install
RUN npm run build


# ==========================================
# PHP AND APACHE APPLICATION
# ==========================================
FROM php:8.4-apache

# Install required system dependencies and PHP extensions
RUN apt-get update && apt-get install -y \
    libpq-dev \
    libicu-dev \
    libzip-dev \
    unzip \
    && docker-php-ext-install \
    pdo_pgsql \
    bcmath \
    intl \
    zip \
    opcache \
    && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Configure Apache
RUN a2enmod rewrite headers \
    && sed -i 's/^Listen 80$/Listen 10000/' /etc/apache2/ports.conf

# Copy Laravel application
COPY . .

# Copy compiled frontend assets
COPY --from=assets /app/public/build ./public/build

# Install production dependencies
RUN composer install \
    --no-dev \
    --no-interaction \
    --prefer-dist \
    --optimize-autoloader

# Configure Apache virtual host
COPY docker/apache-vhost.conf /etc/apache2/sites-available/000-default.conf

# Set Laravel permissions
RUN chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R ug+rwX storage bootstrap/cache

# Production environment
ENV APP_ENV=production
ENV APP_DEBUG=false

EXPOSE 10000

# ==========================================
# AUTOMATIC DATABASE MIGRATIONS
# ==========================================
CMD ["sh", "-c", "php artisan migrate --force && exec apache2-foreground"]
