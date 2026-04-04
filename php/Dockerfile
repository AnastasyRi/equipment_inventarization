FROM php:8.5-fpm-alpine

RUN cp "${PHP_INI_DIR}/php.ini-development" "${PHP_INI_DIR}/php.ini"

RUN sed -i 's/max_execution_time = 30/max_execution_time = 180/' "${PHP_INI_DIR}/php.ini"

RUN apk add --no-cache -- \
        php85-pdo_mysql \
    && docker-php-ext-install \
        pdo_mysql
    
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

RUN composer global require laravel/installer