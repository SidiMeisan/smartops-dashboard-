FROM php:8.3-fpm-alpine

# Configure temp directory
ENV TMPDIR=/tmp

# Update packages and install dependencies
RUN apk upgrade --no-cache && apk add --no-cache \
    bash \
    git \
    curl \
    zip \
    unzip \
    sqlite \
    sqlite-dev \
    oniguruma-dev \
    libzip-dev

# Ensure temp directory permissions
RUN chmod 1777 /tmp

# Install required PHP extensions
RUN docker-php-ext-install \
    pdo \
    pdo_sqlite \
    mbstring \
    zip

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Set working directory
WORKDIR /var/www

EXPOSE 9000

CMD ["php-fpm"]