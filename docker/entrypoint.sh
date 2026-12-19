#!/bin/sh
set -e

cd /var/www/html

# Configurer Apache sur le port fourni par Render (80 par défaut).
if [ -n "${PORT:-}" ] && [ "$PORT" != "80" ]; then
    sed -i "s/^Listen 80$/Listen ${PORT}/" /etc/apache2/ports.conf
    sed -i "s/:80>/:${PORT}>/" /etc/apache2/sites-available/000-default.conf
fi

# Préserver les fichiers déjà présents si public/storage est un dossier.
# Puis créer le lien symbolique attendu par Laravel.
mkdir -p storage/app/public
if [ -d public/storage ] && [ ! -L public/storage ]; then
    cp -an public/storage/. storage/app/public/
    rm -rf public/storage
fi
ln -sfn ../storage/app/public public/storage

# Créer les dossiers Laravel nécessaires et appliquer les permissions.
mkdir -p \
    storage/framework/cache \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

# Appliquer les migrations. Ne pas lancer db:seed automatiquement à chaque démarrage.
php artisan migrate --force
php artisan config:cache
php artisan view:cache

exec apache2-foreground
