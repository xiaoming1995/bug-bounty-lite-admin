FROM php:8.2-fpm-alpine

# 👇 新增：将 Alpine 软件源替换为阿里云 (加速下载)
RUN sed -i 's/dl-cdn.alpinelinux.org/mirrors.aliyun.com/g' /etc/apk/repositories

# 1. 安装系统依赖 (包括 git，Composer 拉包需要)
RUN apk add --no-cache \
    freetype-dev \
    libjpeg-turbo-dev \
    libpng-dev \
    libzip-dev \
    zip \
    unzip \
    git \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) gd pdo_mysql bcmath zip opcache

# 2. 安装 Composer (官方推荐方式)
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# 3. 设置工作目录
WORKDIR /var/www/html/bug-bounty-lite-admin

# 4. 启动命令 (标准的 PHP-FPM)
CMD ["php-fpm"]
