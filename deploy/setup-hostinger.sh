#!/bin/bash
# ONE-TIME setup on Hostinger SSH (run after creating MySQL DB + .env)
# Usage: bash deploy/setup-hostinger.sh

set -e

echo "=== Aura API — Hostinger First-Time Setup ==="

# Create .env if missing
if [ ! -f .env ]; then
  cp .env.example .env
  echo "⚠️  Created .env from example — EDIT IT with MySQL credentials before continuing!"
  echo "    Required: APP_URL, DB_*, APP_KEY"
  exit 1
fi

# Generate key if empty
if ! grep -q '^APP_KEY=base64:' .env; then
  php artisan key:generate --force
fi

composer install --no-dev --optimize-autoloader --no-interaction

php artisan migrate --force
php artisan db:seed --force
php artisan storage:link --force

mkdir -p storage/framework/{cache/data,sessions,views} storage/logs bootstrap/cache
chmod -R 775 storage bootstrap/cache

php artisan config:cache
php artisan route:cache
php artisan view:cache

echo ""
echo "✅ Setup complete!"
echo "   Admin: https://lowkey.nextechzz.com/admin"
echo "   API:   https://lowkey.nextechzz.com/api/v1/health"
