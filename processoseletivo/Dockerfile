FROM php:8.3-fpm

# 🔧 dependências necessárias p/ composer baixar pacotes
RUN apt-get update \
 && apt-get install -y git unzip libzip-dev \
 && docker-php-ext-install pdo pdo_mysql zip

# Composer
COPY --from=composer:2.7 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www
COPY . .

# Instala dependências PHP do projeto
RUN composer install --no-interaction

# Sobe o servidor do Laravel
CMD php artisan serve --host=0.0.0.0 --port=8000

