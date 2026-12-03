FROM docker.io/library/php:8.6-fpm

RUN docker-php-ext-install pdo_mysql mysqli
