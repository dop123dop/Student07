FROM php:8.4-fpm-alpine

# ติดตั้ง System Dependencies และ PHP Extensions ที่ Laravel ต้องใช้
RUN apk add --no-cache \
    curl \
    libpng-dev \
    libxml2-dev \
    libzip-dev \
    icu-dev \
    zip \
    unzip \
    git \
    oniguruma-dev \
    linux-headers \
    && docker-php-ext-configure intl \
    && docker-php-ext-install pdo pdo_mysql mbstring gd bcmath zip intl

# ติดตั้ง Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# ตั้ง Working Directory
WORKDIR /var/www

# คัดลอก composer.json และ composer.lock เพื่อใช้ Docker Layer Cache
COPY composer.json composer.lock ./

# ติดตั้ง dependencies เบื้องต้น (ไม่รัน script ก่อนเพื่อป้องกัน error)
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction

# คัดลอก Source Code ทั้งหมด
COPY . .

# สร้าง .env, ดัมพ์ autoload ที่สมบูรณ์ และสร้าง APP_KEY
RUN if [ ! -f .env ]; then cp .env.example .env; fi \
    && composer dump-autoload --optimize --no-dev \
    && php artisan key:generate --force

# ตั้ง Permission สำหรับ Laravel
RUN chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache

EXPOSE 8000

CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]

