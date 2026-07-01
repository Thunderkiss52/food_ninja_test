FROM php:8.4-cli

WORKDIR /var/www/html

RUN apt-get update \
    && apt-get install -y git unzip libicu-dev libzip-dev libsqlite3-dev \
    && docker-php-ext-install intl pdo_sqlite zip \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

COPY . .

RUN cp .env.example .env \
    && mkdir -p database storage/framework/cache storage/framework/sessions storage/framework/views bootstrap/cache \
    && touch database/database.sqlite \
    && if [ -d vendor ]; then composer dump-autoload --optimize; else composer install --no-interaction --prefer-dist --optimize-autoloader; fi \
    && chmod +x docker/start.sh

EXPOSE 8000

CMD ["sh", "docker/start.sh"]
