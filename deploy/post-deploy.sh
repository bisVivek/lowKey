#!/bin/bash
# Run manually on Hostinger after first upload, or called by CI/CD
set -e

cd "$(dirname "$0")/.."

echo "→ Running migrations..."
php artisan migrate --force

echo "→ Linking storage..."
php artisan storage:link --force 2>/dev/null || true

echo "→ Caching config..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "→ Optimizing Filament..."
php artisan filament:optimize 2>/dev/null || true

chmod -R 775 storage bootstrap/cache 2>/dev/null || true

echo "✅ Post-deploy complete!"
