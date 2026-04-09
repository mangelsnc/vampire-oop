FROM php:8.4-cli-alpine

RUN apk add --no-cache git unzip curl \
 && curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

WORKDIR /app

# Copiamos primero solo composer.json para aprovechar la caché de Docker:
# si el código cambia pero las dependencias no, no reinstalamos.
COPY composer.json ./
RUN composer install --no-interaction --no-progress

# Ahora copiamos el resto del proyecto y regeneramos el autoload optimizado.
COPY . .
RUN composer dump-autoload -o

CMD ["php", "app.php"]
