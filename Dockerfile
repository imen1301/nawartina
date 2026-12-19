# ==========================================
# ETAPE 1 : Compilation CSS et JavaScript
# ==========================================
FROM node:22 AS frontend

WORKDIR /app

# Copier les fichiers npm
COPY package.json ./

# Installer les dépendances
RUN npm install

# Copier le projet
COPY . .

# Compiler les fichiers Vite
RUN npm run build


# ==========================================
# ETAPE 2 : Application Laravel avec PHP
# ==========================================
FROM php:8.4-apache

# Installation des dépendances système
RUN apt-get update && apt-get install -y --no-install-recommends \
    libpq-dev \
    libzip-dev \
    libpng-dev \
    libjpeg-dev \
    libwebp-dev \
    libfreetype6-dev \
    libonig-dev \
    unzip \
    git \
    postgresql-client \
    && docker-php-ext-configure gd --with-jpeg --with-webp --with-freetype \
    && docker-php-ext-install -j"$(nproc)" \
        pdo_pgsql \
        gd \
        zip \
        mbstring \
        exif \
        opcache \
        bcmath \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*


# ==========================================
# CONFIGURATION APACHE
# ==========================================
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public

RUN sed -ri \
    -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' \
    /etc/apache2/sites-available/*.conf \
    /etc/apache2/apache2.conf \
    /etc/apache2/conf-available/*.conf


# ==========================================
# INSTALLATION COMPOSER
# ==========================================
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html


# ==========================================
# INSTALLATION DES DEPENDANCES LARAVEL
# ==========================================
COPY composer.json composer.lock ./

RUN composer install \
    --no-dev \
    --no-scripts \
    --no-autoloader \
    --prefer-dist \
    --no-interaction


# ==========================================
# COPIE DU PROJET LARAVEL
# ==========================================
COPY . .

# Préparer le lien public/storage sans perdre les images déjà présentes.
# Si public/storage est un vrai dossier, copier son contenu dans storage/app/public
# avant de le remplacer par le lien symbolique Laravel.
RUN mkdir -p storage/app/public \
    && if [ -d public/storage ] && [ ! -L public/storage ]; then \
         cp -a public/storage/. storage/app/public/ \
         && rm -rf public/storage; \
       fi \
    && ln -sfn ../storage/app/public public/storage

# ==========================================
# VERIFICATION ET PERMISSIONS DES ASSETS STATIQUES
# ==========================================
RUN test -s public/css/nawartina.css \
    && test -s public/images/nawartina-logo.jpeg \
    && chmod 644 public/css/nawartina.css public/images/nawartina-logo.jpeg

# ==========================================
# COPIE DES FICHIERS VITE
# ==========================================
COPY --from=frontend /app/public/build ./public/build


# ==========================================
# OPTIMISATION LARAVEL ET PERMISSIONS
# ==========================================
RUN composer dump-autoload --optimize --no-dev \
    && mkdir -p \
        storage/framework/cache \
        storage/framework/sessions \
        storage/framework/views \
        storage/logs \
        storage/app/public \
        bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache


# ==========================================
# SCRIPT DE DEMARRAGE
# ==========================================
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh

RUN chmod +x /usr/local/bin/entrypoint.sh


# ==========================================
# PORT ET DEMARRAGE
# ==========================================
EXPOSE 80

ENTRYPOINT ["entrypoint.sh"]