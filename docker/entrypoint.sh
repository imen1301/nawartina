#!/bin/sh
set -e
# Render/Railway fournissent $PORT : Apache écoute dessus
if [ -n "$PORT" ]; then
  sed -i "s/Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf
  sed -i "s/:80>/:${PORT}>/" /etc/apache2/sites-available/000-default.conf
fi

php artisan storage:link 2>/dev/null || true
php artisan migrate --force
php artisan db:seed --force          # idempotent : ne recrée pas ce qui existe déjà
php artisan config:cache
php artisan view:cache

exec apache2-foreground
