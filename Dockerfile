FROM php:7.4-apache

# Install system dependencies and PHP extensions commonly needed by CodeIgniter apps
RUN apt-get update && apt-get install -y \
        libfreetype6-dev \
        libjpeg62-turbo-dev \
        libpng-dev \
        libzip-dev \
        libicu-dev \
        libonig-dev \
        unzip \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" gd mysqli pdo pdo_mysql intl mbstring zip \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www/html

COPY . /var/www/html

# Create writable runtime directories and secure permissions
RUN mkdir -p /var/www/html/application/sessions /var/www/html/application/logs /var/www/html/upload \
    && chown -R www-data:www-data /var/www/html \
    && find /var/www/html -type f -exec chmod 644 {} \; \
    && find /var/www/html -type d -exec chmod 755 {} \; \
    && chmod 775 /var/www/html/application/sessions /var/www/html/application/logs /var/www/html/upload

# Allow .htaccess rewrite rules and use container env variables in Apache
RUN sed -i 's#<Directory /var/www/>#<Directory /var/www/>\\n    AllowOverride All#' /etc/apache2/apache2.conf
RUN echo "ServerName localhost" >> /etc/apache2/apache2.conf

EXPOSE 80

CMD ["apache2-foreground"]

