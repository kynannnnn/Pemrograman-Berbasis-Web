FROM php:8.3-fpm-alpine

# Ekstensi agar PHP bisa konek ke MySQL
RUN docker-php-ext-install pdo pdo_mysql mysqli

WORKDIR /var/www/html
