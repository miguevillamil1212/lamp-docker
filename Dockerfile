FROM php:8.1-apache

RUN apt-get update && apt-get install -y git \
    && docker-php-ext-install mysqli pdo pdo_mysql

RUN git config --global user.name "TuNombre"
RUN git config --global user.email "tuemail@example.com"

COPY ./www /var/www/html/

EXPOSE 80
