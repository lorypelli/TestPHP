FROM dunglas/frankenphp:php8.4.5-alpine

RUN apk add --no-cache bash openssl postgresql-dev
RUN docker-php-ext-install pdo_pgsql
COPY ./otpsecret.sh ./otpsecret.sh
RUN sed -i "s/\r$//" ./otpsecret.sh
