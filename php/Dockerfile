FROM php:8.5-fpm-alpine

RUN cp "${PHP_INI_DIR}/php.ini-development" "${PHP_INI_DIR}/php.ini"

RUN sed -i 's/max_execution_time = 30/max_execution_time = 180/' "${PHP_INI_DIR}/php.ini"

RUN apk add --no-cache -- \
        php85-pdo_mysql \
    && docker-php-ext-install \
        pdo_mysql
    
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

RUN composer global require laravel/installer


FROM php:8.2-fpm

# Устанавливаем зависимости и Tesseract
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    tesseract-ocr \
    tesseract-ocr-rus \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install gd pdo pdo_mysql

# Устанавливаем Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer