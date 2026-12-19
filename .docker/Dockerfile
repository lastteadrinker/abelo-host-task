FROM php:8.3-apache AS php-base
RUN docker-php-ext-install pdo_mysql \
    && cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

FROM php-base AS dependencies
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
RUN apt-get update \
    && apt-get install -y --no-install-recommends unzip \
    && rm -rf /var/lib/apt/lists/*
WORKDIR /app
COPY composer.json composer.lock ./
RUN COMPOSER_ALLOW_SUPERUSER=1 composer install --no-dev --no-interaction --prefer-dist --no-scripts

FROM dependencies AS test-dependencies
RUN COMPOSER_ALLOW_SUPERUSER=1 composer install --no-interaction --prefer-dist --no-scripts

FROM php-base AS app
WORKDIR /var/www/html
COPY .docker/apache.conf /etc/apache2/sites-available/000-default.conf
COPY --from=dependencies /app/vendor ./vendor
COPY src ./src
COPY templates ./templates
COPY public ./public
COPY bin ./bin
COPY database ./database
RUN mkdir -p var/compile && chown -R www-data:www-data var

FROM app AS test
COPY --from=test-dependencies /app/vendor ./vendor
COPY tests ./tests
COPY phpunit.xml phpstan.neon .php-cs-fixer.php composer.json composer.lock ./
CMD ["vendor/bin/phpunit"]

FROM app AS runtime
