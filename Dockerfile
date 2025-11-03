FROM php:8.1-apache
# Install PDO MySQL extension
RUN docker-php-ext-install pdo pdo_mysql

# Copy src to Apache webroot
COPY src/ /var/www/html/

# Ensure Apache rewrites (optional)
RUN a2enmod rewrite

EXPOSE 80
