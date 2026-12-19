#!/bin/sh
set -e

cd /var/www/html

# Render/Railway fournissent parfois un port dynamique.
if [ -n "$PORT" ]; then
  sed -i "s/Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf
  sed -i "s/:80>/:${PORT}>/" /etc/apache2/sites-available/000-default.conf
fi

# Recréer systématiquement le lien vers les images et fichiers téléversés.
mkdir -p storage/app/public
rm -f public/storage
ln -s ../storage/app/public public/storage

# Permissions des répertoires Laravel.
chown -R www-data:www-data storage bootstrap/cache

php artisan migrate --force
php artisan db:seed --force
php artisan config:cache
php artisan view:cache

exec apache2-foreground
