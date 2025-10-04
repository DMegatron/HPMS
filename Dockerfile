# Use PHP 8.2 CLI
FROM php:8.2-cli

# Set working directory
WORKDIR /var/www/html

# Install system dependencies
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    libzip-dev \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Copy application files
COPY . .

# Install PHP dependencies
RUN composer install --no-dev --optimize-autoloader

# Set permissions
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html/storage \
    && chmod -R 755 /var/www/html/bootstrap/cache

# Create .env file from example if it doesn't exist
RUN if [ ! -f .env ]; then cp .env.example .env; fi

# Generate application key
RUN php artisan key:generate

# Expose port 8000
EXPOSE 8000

# Create startup script
RUN echo '#!/bin/bash\n\
echo "Waiting for database..."\n\
while ! nc -z mysql 3306; do\n\
  sleep 1\n\
done\n\
echo "Database is ready!"\n\
php artisan migrate --force\n\
php artisan config:cache\n\
php artisan route:cache\n\
php artisan view:cache\n\
php artisan serve --host=0.0.0.0 --port=8000' > /usr/local/bin/start.sh

RUN chmod +x /usr/local/bin/start.sh

# Install netcat for database connection check
RUN apt-get install -y netcat-openbsd

# Start Laravel application
CMD ["/usr/local/bin/start.sh"]