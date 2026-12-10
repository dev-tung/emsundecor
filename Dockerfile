# Sử dụng image PHP chính thức với Apache
FROM php:8.1-apache

# Cài đặt các extension PHP cần thiết
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libzip-dev \
    zip \
    unzip \
    git \
    curl \
    && rm -rf /var/lib/apt/lists/*

# Cầu hình GD
RUN docker-php-ext-configure gd --with-freetype --with-jpeg

# Cài đặt các extension PHP
RUN docker-php-ext-install -j$(nproc) \
    gd \
    mysqli \
    pdo \
    pdo_mysql \
    zip \
    opcache

# Bật Apache rewrite module
RUN a2enmod rewrite

# Sao chép WordPress vào container
COPY . /var/www/html/

# Thay đổi ownership
RUN chown -R www-data:www-data /var/www/html

# Đặt quyền cho thư mục
RUN chmod -R 755 /var/www/html

WORKDIR /var/www/html

EXPOSE 80

CMD ["apache2-foreground"]
