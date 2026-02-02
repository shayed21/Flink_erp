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

# Set the working directory inside the container
WORKDIR /var/www/html

# Copy application source into the container
COPY . /var/www/html

# Create sessions directory and ensure correct permissions for web server
RUN mkdir -p /var/www/html/application/sessions \
    && chown -R www-data:www-data /var/www/html \
    && find /var/www/html -type f -exec chmod 644 {} \; \
    && find /var/www/html -type d -exec chmod 755 {} \; \
    && chmod 777 /var/www/html/application/sessions

# Configure Apache VirtualHost to allow .htaccess overrides (if present)
RUN sed -i 's#<Directory /var/www/>#<Directory /var/www/>\\n    AllowOverride All#' /etc/apache2/apache2.conf

# Expose Apache HTTP port
EXPOSE 80

# Use the default Apache start command
CMD ["apache2-foreground"]

