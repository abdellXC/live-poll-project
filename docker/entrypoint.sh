#!/bin/bash
set -e

cd /var/www/html

# Install composer dependencies if not present
if [ ! -d "vendor" ]; then
    echo "📦 Installing Composer dependencies..."
    composer install --prefer-dist --no-interaction
fi

# Generate app key if not set
if [ -z "$APP_KEY" ] || [ "$APP_KEY" = "base64:placeholder" ]; then
    echo "🔑 Generating application key..."
    php artisan key:generate --force
fi

# Create storage link
php artisan storage:link 2>/dev/null || true

# Cache configuration
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Set permissions
chown -R www-data:www-data storage bootstrap/cache 2>/dev/null || true
chmod -R 775 storage bootstrap/cache 2>/dev/null || true

echo "✅ Application ready!"

exec "$@"
