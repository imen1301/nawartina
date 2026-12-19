```bash
#!/bin/sh

set -e

cd /var/www/html

# Configuration du port Render
if [ -n "${PORT:-}" ] && [ "$PORT" != "80" ]; then
    sed -i "s/^Listen 80$/Listen ${PORT}/" /etc/apache2/ports.conf
    sed -i "s/:80>/:${PORT}>/" /etc/apache2/sites-available/000-default.conf
fi

# Préparation du stockage Laravel
mkdir -p storage/app/public

# Préserver les anciennes images
if [ -d public/storage ] && [ ! -L public/storage ]; then
    cp -an public/storage/. storage/app/public/
    rm -rf public/storage
fi

# Créer le lien symbolique Laravel
ln -sfn ../storage/app/public public/storage

# Création des dossiers nécessaires
mkdir -p \
    storage/framework/cache \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache

# Permissions
chown -R www-data:www-data storage bootstrap/cache

# Migration de la base de données
php artisan migrate --force

# Optimisation Laravel
php artisan config:cache
php artisan view:cache

echo "NAWARTINA STARTED SUCCESSFULLY"

# Démarrage Apache
exec apache2-foreground
```