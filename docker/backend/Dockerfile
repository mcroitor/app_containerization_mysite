ARG PHP_IMAGE=php:8.4.27-fpm-bookworm

FROM ${PHP_IMAGE}

RUN docker-php-ext-install pdo_mysql

WORKDIR /var/www/html

COPY site/app/ /var/www/html/
COPY docker/backend/php.ini /usr/local/etc/php/conf.d/zz-app.ini

RUN chown -R www-data:www-data /var/www/html
USER www-data

EXPOSE 9000

CMD ["php-fpm"]
