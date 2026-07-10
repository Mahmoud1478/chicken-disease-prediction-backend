FROM php:8.4-fpm-alpine

LABEL maintainer="Restaurant App"

# Set working directory
WORKDIR /var/www/html

RUN apk update

RUN mkdir -p /var/log/supervisor

# Install system dependencies
RUN apk add --no-cache \
    # Nginx
    nginx \
    # Supervisor for process management
    supervisor \
    # Build dependencies
    $PHPIZE_DEPS \
    # Image processing
    imagemagick \
    imagemagick-dev \
    # Database
    mysql-client \
    # Compression
    libzip-dev \
    zip \
    unzip \
    # Image libraries
    freetype-dev \
    libjpeg-turbo-dev \
    libpng-dev \
    libwebp-dev \
    # XML
    libxml2-dev \
    # Internationalization
    icu-dev \
    # Other
    curl \
    git \
    oniguruma-dev \
    linux-headers \
    # For pcntl (Laravel Reverb/queues)
    && docker-php-ext-configure gd \
        --with-freetype \
        --with-jpeg \
        --with-webp \
    # Install PHP extensions
    && docker-php-ext-install -j$(nproc) \
        bcmath \
        exif \
        gd \
        intl \
        mbstring \
        opcache \
        pdo \
        pdo_mysql \
        pcntl \
        sockets \
        xml \
        zip \
    # Install ImageMagick extension
    && pecl install imagick \
    && docker-php-ext-enable imagick \
    # Install Redis extension
    && pecl install redis \
    && docker-php-ext-enable redis \
    # Cleanup
    && apk del $PHPIZE_DEPS \
    && rm -rf /var/cache/apk/* /tmp/*

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Install Node.js and npm for asset building
RUN apk add --no-cache nodejs npm

# Configure PHP
COPY docker/php/php.ini /usr/local/etc/php/conf.d/custom.ini
COPY docker/php/php-fpm.conf /usr/local/etc/php-fpm.d/www.conf

# Configure Nginx
COPY docker/nginx/nginx.conf /etc/nginx/nginx.conf
COPY docker/nginx/default.conf /etc/nginx/http.d/default.conf

# Configure Supervisor
COPY docker/supervisor/supervisord.conf /etc/supervisor/conf.d/supervisord.conf

# Copy application files
COPY --chown=www-data:www-data . .

# Install PHP dependencies
# RUN composer install --no-dev --optimize-autoloader --no-interaction
RUN composer install  --optimize-autoloader --no-interaction

# Install and build frontend assets
RUN npm ci && npm run build && rm -rf node_modules

# Set permissions
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html/storage \
    && chmod -R 755 /var/www/html/bootstrap/cache

# Create nginx directories
RUN mkdir -p /run/nginx

# Expose port 80
EXPOSE 80

# Health check
HEALTHCHECK --interval=30s --timeout=3s --start-period=5s --retries=3 \
    CMD curl -f http://localhost/health || exit 1

# Start supervisor
CMD ["/usr/bin/supervisord", "-c", "/etc/supervisor/conf.d/supervisord.conf"]
