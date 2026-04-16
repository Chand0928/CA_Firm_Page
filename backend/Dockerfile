FROM php:8.2-apache

# Enable Apache mod_rewrite for routing if needed
RUN a2enmod rewrite

# Install SQLite extensions
RUN apt-get update && apt-get install -y sqlite3 libsqlite3-dev
RUN docker-php-ext-install pdo pdo_sqlite pdo_mysql

# Copy the backend files into the container
COPY . /var/www/html/

# Ensure Apache has permission to read and write to the database!
RUN chown -R www-data:www-data /var/www/html
RUN chmod -R 775 /var/www/html

EXPOSE 80
