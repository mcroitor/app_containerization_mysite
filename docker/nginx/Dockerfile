ARG NGINX_IMAGE=nginx:1.31.11-alpine3.24

FROM ${NGINX_IMAGE}

COPY site/static/ /var/www/html/
COPY docker/nginx/default.conf /etc/nginx/conf.d/default.conf

EXPOSE 80
