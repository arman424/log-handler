FROM php:8.4-fpm-alpine

# Install system dependencies needed for PHP extensions
RUN apk add --no-cache \
    bash \
    git \
    curl \
    netcat-openbsd \
    libzip-dev \
    oniguruma-dev \
    icu-dev \
    rabbitmq-c-dev \
    autoconf \
    g++ \
    make \
    pkgconf \
    libxml2-dev \
    linux-headers

# Configure PHP extensions that need it before install
RUN docker-php-ext-configure intl && \
    docker-php-ext-configure zip

# Install required PHP extensions
RUN docker-php-ext-install -j$(nproc) \
    pdo \
    mbstring \
    intl \
    xml \
    zip \
    opcache \
    pcntl \
    sockets

# Install AMQP extension for RabbitMQ
RUN pecl install amqp && docker-php-ext-enable amqp

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Install Symfony CLI (optional, helpful for local dev)
RUN curl -sS https://get.symfony.com/cli/installer | bash && \
    mv /root/.symfony*/bin/symfony /usr/local/bin/symfony && \
    rm -rf /root/.symfony*

# Copy and prepare entrypoint (as root, before user switch)
COPY docker/php/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

WORKDIR /var/www

EXPOSE 9000

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
CMD ["php-fpm"]