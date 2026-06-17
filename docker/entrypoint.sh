#!/bin/sh
set -e

# Cache configuration, routes, and views for production performance
echo "Caching Laravel configuration..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Execute the container's main command
echo "Starting Apache..."
exec "$@"
