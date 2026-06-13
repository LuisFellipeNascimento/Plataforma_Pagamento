FROM php:8.2-fpm

# Instalar extensões necessárias
RUN docker-php-ext-install pdo pdo_mysql

# Instalar Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY . .

# Instalar dependências Laravel
RUN composer install --no-dev --optimize-autoloader

# Gerar chave da aplicação (ou configure via APP_KEY no Render)
RUN php artisan key:generate

EXPOSE 8000

CMD php artisan serve --host=0.0.0.0 --port=8000