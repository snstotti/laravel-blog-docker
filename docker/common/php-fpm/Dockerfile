# PHP 8.3 CLI/FPM образ
FROM php:8.3-fpm

# Системные пакеты
RUN apt-get update && apt-get install -y \
    libpq-dev libsqlite3-dev libzip-dev unzip curl git \
    && docker-php-ext-install pdo pdo_mysql pdo_pgsql pdo_sqlite zip

# Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Устанавливаем UID/GID www-data = 1000 (совпадает с host deploy)
# RUN usermod -u 1000 www-data && groupmod -g 1000 www-data
RUN useradd -u 1000 -ms /bin/bash deploy

# Рабочая директория
WORKDIR /var/www

# Права на storage и cache для Laravel
# RUN mkdir -p storage/framework storage/logs bootstrap/cache \
  #  && chown -R www-data:www-data storage bootstrap/cache \
   # && chmod -R 775 storage bootstrap/cache

RUN mkdir -p storage/framework storage/logs bootstrap/cache \
    && chown -R deploy:deploy storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache


# Пользователь для контейнера
USER deploy

CMD ["php-fpm"]
