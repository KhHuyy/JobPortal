FROM php:8.2-cli

# Install system dependencies and required PHP extensions
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    libzip-dev \
    sqlite3 \
    libsqlite3-dev \
    && docker-php-ext-install pdo pdo_mysql pdo_sqlite mbstring exif pcntl bcmath gd zip \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

# Copy backend files
COPY . .

# Install production dependencies
RUN composer install --no-interaction --no-dev --optimize-autoloader

# Ensure SQLite file exists and directories have write permissions
RUN touch database/database.sqlite && chmod -R 777 storage bootstrap/cache database

# Expose default port
EXPOSE 8000

# Run config clear, migrations, seed and launch server with dynamic Render PORT
CMD sh -c "php artisan config:clear && php artisan migrate --force && (php artisan db:seed --force || true) && php artisan serve --host=0.0.0.0 --port=\${PORT:-8000}"
