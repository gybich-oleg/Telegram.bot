# Використовуємо офіційний PHP-образ
FROM php:8.2-cli

# Встановлюємо необхідні бібліотеки для композера та сокетів
RUN apt-get update && apt-get install -y \
    git unzip libssl-dev pkg-config libicu-dev \
    && docker-php-ext-install intl sockets

# Встановлюємо composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Створюємо робочу директорію в контейнері
WORKDIR /app

# Копіюємо весь код у контейнер
COPY . .

# Встановлюємо PHP-залежності
RUN composer install --no-interaction --prefer-dist --optimize-autoloader

# Команда, яка буде виконуватись при запуску контейнера
CMD ["php", "index.php"]
