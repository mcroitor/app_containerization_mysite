ARG PHP_IMAGE=php:8.4.27-fpm-alpine3.24

FROM ${PHP_IMAGE}

RUN apk add --no-cache --virtual .build-deps $PHPIZE_DEPS \
    && docker-php-ext-install pdo_mysql \
    && apk del .build-deps

WORKDIR /var/www/html

COPY site/app/ /var/www/html/
COPY docker/backend/php.ini /usr/local/etc/php/conf.d/zz-app.ini

RUN mkdir -p /var/www/html/uploads && chown -R www-data:www-data /var/www/html/uploads
USER www-data

EXPOSE 9000

CMD ["php-fpm"]
