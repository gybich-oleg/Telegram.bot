# Базовий PHP-образ
FROM php:8.2-cli

# Встановлення необхідних пакетів і часової зони
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libssl-dev \
    pkg-config \
    libicu-dev \
    tzdata \
 && docker-php-ext-install intl sockets \
 && rm -rf /var/lib/apt/lists/*
RUN echo "date.timezone=Europe/Kyiv" > /usr/local/etc/php/conf.d/timezone.ini

# Встановлюємо часовий пояс
ENV TZ=Europe/Kyiv

# Копіюємо Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Робоча директорія
WORKDIR /app

# Копіюємо всі файли
COPY . .

# Встановлюємо залежності PHP
RUN composer install --no-interaction --prefer-dist --optimize-autoloader

# Порт вебсервера
EXPOSE 80

# Запуск двох процесів: вебсервер + бот
CMD bash -c "\
    php -S 0.0.0.0:80 -t web & \
    php index.php"
