# Nawartina — boutique Laravel (PostgreSQL)

Boutique en ligne en français : vitrine client + administration dans la même application.

## Installation locale
```bash
composer install
cp .env.example .env && php artisan key:generate
# .env : DB_CONNECTION=pgsql + vos accès PostgreSQL, puis (facultatif) SEED_DEMO=true pour 6 produits d'exemple
php artisan migrate --seed
php artisan storage:link
php artisan serve
```
Administration : `/connexion` puis `/admin` — compte `admin@nawartina.tn` / `admin1234` (ou `ADMIN_EMAIL` / `ADMIN_PASSWORD` du `.env`).
**Changez le mot de passe tout de suite** (Admin > Mot de passe) et activez la double authentification (Admin > Double authentification).

### Mise à jour d'un projet existant
Copiez les fichiers par-dessus, puis : `php artisan migrate` et `php artisan db:seed` (ajoute pages, tarifs de livraison et code BIENVENUE10 sans rien écraser) puis `php artisan storage:link`.

## Ce que contient le site
- **Boutique** : accueil, catalogue (recherche, filtres, tri, pagination), pages catégorie, fiche produit (plusieurs photos, tailles/couleurs, prix barré, produits similaires, partage WhatsApp), favoris, panier (sauvegardé pour les clients connectés), code promo, livraison par gouvernorat (gratuite au-delà d'un seuil), commande avec paiement à la livraison, suivi de commande avec ou sans compte, annulation par le client, compte client.
- **Pages** : Contact (formulaire + coordonnées), Livraison, Retours, Guide des tailles, FAQ, Notre histoire, CGV, Confidentialité (modifiables dans Admin > Pages).
- **Administration** : tableau de bord (stock faible, messages), produits (recherche, photos multiples, variantes, prix barré), catégories (photo + ordre), commandes (filtres, suivi colis, bon de livraison imprimable), clients, codes promo, tarifs de livraison, contenu du site (tous les textes/photos de l'accueil, annonce, contact, réseaux sociaux, SEO), pages, messages, newsletter (liste + export CSV), sécurité, journal d'activité.
- **Langue** : tout en français (site, administration, messages d'erreur). Devise : DT.

## Sécurité
Verrouillage de connexion (5 essais / 5 min), limites de requêtes, mots de passe forts, **double authentification TOTP** (+ codes de secours), **journal d'activité admin**, anti-robot (question + champ piège + délai) sur inscription et contact, en-têtes de sécurité (CSP, X-Frame-Options, HSTS), photos limitées à JPG/PNG/WebP et recompressées (WebP, 1600 px max), stock revérifié avec verrouillage en base à la commande.
En production : `APP_DEBUG=false` et `SESSION_SECURE_COOKIE=true` (voir `.env.production.example`).

## Photos et stockage
Par défaut les photos vont dans `storage/app/public`. **Sur Render (et toute plateforme à disque éphémère) elles disparaissent à chaque déploiement** : utilisez un stockage S3-compatible (Cloudflare R2 ou Supabase Storage, gratuits à petite échelle) :
```bash
composer require league/flysystem-aws-s3-v3 "^3.0" --with-all-dependencies
```
puis `SHOP_DISK=s3` et les variables `AWS_*` de `.env.production.example`. Rien d'autre à changer dans le code.

## Déploiement (Docker)
`Dockerfile`, `docker/entrypoint.sh` (migrate + seed + cache au démarrage) et `render.yaml` sont fournis.
Render : *New > Blueprint* sur votre dépôt GitHub, base PostgreSQL chez Neon (`DB_SSLMODE=require`), photos sur R2/S3. Dans les variables d'environnement Render, renseignez `APP_URL` avec l'URL publique complète en HTTPS (par exemple `https://votre-boutique.onrender.com`) ainsi que les variables PostgreSQL et S3. Le CSS de la boutique est servi depuis `public/css/nawartina.css` en HTTPS ; le Dockerfile vérifie sa présence pendant la construction de l'image. Vérifiez les conditions des offres gratuites à l'inscription.

## Sauvegardes
```bash
php artisan shop:backup          # base (pg_dump, gzip) + photos locales, 14 copies conservées
```
Programmez-la chaque nuit (cron : `0 3 * * * cd /chemin && php artisan shop:backup`, ou un Cron Job Render). Neon propose aussi des restaurations point-in-time.

## Tests
```bash
php artisan test
```
Couvre : catalogue/recherche, commande avec variantes, livraison (tarif et gratuité), code promo, anti-survente, annulation et retour de stock, suivi, protection de l'admin, verrouillage de connexion, 2FA, anti-robot, export newsletter, vecteurs RFC 6238 du TOTP.

## À personnaliser avant l'ouverture
Textes par défaut à adapter (retour sous 7 jours, délais de livraison), **CGV et politique de confidentialité = modèles à faire valider**, coordonnées (téléphone, WhatsApp, réseaux) dans Admin > Contenu du site, vraies photos et produits, ligne `Sitemap:` dans `public/robots.txt`.
