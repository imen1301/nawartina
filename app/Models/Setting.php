<?php
namespace App\Models;
use App\Support\Money;
use Illuminate\Database\Eloquent\Model;
class Setting extends Model {
    protected $fillable = ['key', 'value'];
    private static ?array $memo = null;

    // groupe => [clé => [libellé, valeur par défaut, type (text|textarea|image|checkbox|number)]]
    // {seuil} est remplacé automatiquement par le montant de livraison gratuite.
    const FIELDS = [
        'Marque' => [
            'brand_name' => ['Nom de la boutique', 'NAWARTINA', 'text'],
            'logo_image' => ['Logo (carré ; vide = logo Nawartina par défaut)', null, 'image'],
        ],
        'Barre d’annonce (tout en haut)' => [
            'announce_show' => ['Afficher la barre d’annonce', '1', 'checkbox'],
            'announce_text' => ['Texte ({seuil} = montant livraison gratuite)', 'Profitez de la livraison gratuite à partir de {seuil}', 'text'],
        ],
        'Livraison' => [
            'free_shipping_threshold' => ['Livraison gratuite à partir de (DT, 0 = jamais)', '250', 'number'],
            'default_shipping_fee' => ['Tarif de livraison par défaut (DT)', '8', 'number'],
        ],
        'Contact et réseaux sociaux' => [
            'contact_phone' => ['Téléphone (ex. +216 20 123 456)', '', 'text'],
            'contact_whatsapp' => ['WhatsApp : numéro international sans + ni espaces (ex. 21620123456)', '', 'text'],
            'contact_email' => ['E-mail de contact', '', 'text'],
            'contact_address' => ['Adresse', '', 'text'],
            'contact_hours' => ['Horaires', 'Du lundi au samedi : 9h – 18h', 'text'],
            'social_instagram' => ['Lien Instagram', '', 'text'],
            'social_facebook' => ['Lien Facebook', '', 'text'],
            'social_tiktok' => ['Lien TikTok', '', 'text'],
        ],
        'Référencement (Google et réseaux sociaux)' => [
            'site_description' => ['Description du site (~150 caractères)', 'Nawartina : mode féminine élégante en Tunisie. Robes, ensembles, chemises, jupes et foulards. Livraison partout en Tunisie, paiement à la livraison.', 'textarea'],
            'share_image' => ['Image de partage (réseaux sociaux ; vide = logo)', null, 'image'],
        ],
        'Haut de la page d’accueil' => [
            'hero_eyebrow' => ['Petit texte au-dessus du titre', 'Nouvelle collection', 'text'],
            'hero_title' => ['Titre (Entrée = nouvelle ligne)', "Sublimez votre style\nau quotidien", 'textarea'],
            'hero_text' => ['Description', 'Des pièces intemporelles, confortables et élégantes, choisies pour vous.', 'textarea'],
            'hero_button' => ['Texte du bouton', 'Découvrir', 'text'],
            'hero_caption' => ['Texte sur la photo (Entrée = nouvelle ligne)', "Édition rose\nDes pièces douces et élégantes", 'textarea'],
            'hero_image' => ['Photo d’accueil (format portrait 4:5 conseillé)', null, 'image'],
        ],
        'Avantages sous le titre' => [
            'perk1_title' => ['Avantage 1 - titre', 'Livraison gratuite', 'text'], 'perk1_text' => ['Avantage 1 - texte', 'Dès {seuil}', 'text'],
            'perk2_title' => ['Avantage 2 - titre', 'Retours faciles', 'text'], 'perk2_text' => ['Avantage 2 - texte', 'Sous 7 jours', 'text'],
            'perk3_title' => ['Avantage 3 - titre', 'Paiement à la livraison', 'text'], 'perk3_text' => ['Avantage 3 - texte', 'Payez à la réception', 'text'],
        ],
        'Catégories et grandes tuiles' => [
            'sale_label' => ['Dernier cercle (mène aux produits en promotion)', 'Promo', 'text'],
            'styles_title' => ['Titre de la section (Entrée = nouvelle ligne)', "Trouvez votre\nstyle idéal", 'textarea'],
            'styles_link' => ['Texte du lien', 'Voir toutes les catégories', 'text'],
            'tile_cta' => ['Texte sous le nom de chaque tuile', 'Découvrir', 'text'],
        ],
        'Cartes promotionnelles' => [
            'promo1_show' => ['Carte 1 - afficher', '1', 'checkbox'],
            'promo1_eyebrow' => ['Carte 1 - petit texte', 'Offre limitée', 'text'],
            'promo1_title' => ['Carte 1 - titre (Entrée = nouvelle ligne)', "Soldes\njusqu’à -50 %", 'textarea'],
            'promo1_button' => ['Carte 1 - bouton (mène aux promotions)', 'Voir les promos', 'text'],
            'promo2_show' => ['Carte 2 - afficher', '1', 'checkbox'],
            'promo2_eyebrow' => ['Carte 2 - petit texte', 'Nouveautés', 'text'],
            'promo2_title' => ['Carte 2 - titre (Entrée = nouvelle ligne)', "Nouveaux modèles\ntout juste arrivés", 'textarea'],
            'promo2_button' => ['Carte 2 - bouton (mène aux nouveautés)', 'Voir les nouveautés', 'text'],
        ],
        'Section produits' => [
            'picks_title' => ['Titre', 'Nos coups de cœur', 'text'],
            'picks_link' => ['Texte du lien', 'Voir tous les produits', 'text'],
        ],
        'Bandeau de confiance' => [
            'trust1_title' => ['Élément 1 - titre', 'Livraison gratuite', 'text'], 'trust1_text' => ['Élément 1 - texte', 'Dès {seuil}', 'text'],
            'trust2_title' => ['Élément 2 - titre', 'Retours faciles', 'text'], 'trust2_text' => ['Élément 2 - texte', 'Sous 7 jours', 'text'],
            'trust3_title' => ['Élément 3 - titre', 'Paiement à la livraison', 'text'], 'trust3_text' => ['Élément 3 - texte', 'Simple et sécurisé', 'text'],
            'trust4_title' => ['Élément 4 - titre', 'Service client', 'text'], 'trust4_text' => ['Élément 4 - texte', 'Là pour vous aider', 'text'],
        ],
        'Newsletter' => [
            'news_eyebrow' => ['Petit texte', '-10 % sur votre première commande', 'text'],
            'news_title' => ['Titre', 'Rejoignez notre liste', 'text'],
            'news_text' => ['Description', 'Recevez nos offres, nouveautés et inspirations mode.', 'textarea'],
            'news_placeholder' => ['Texte du champ e-mail', 'Votre adresse e-mail', 'text'],
            'news_button' => ['Bouton', 'S’abonner', 'text'],
            'news_image' => ['Photo de la newsletter', null, 'image'],
        ],
        'Pied de page' => [
            'footer_text' => ['Description de la boutique', 'La mode féminine tunisienne, élégante et accessible, pensée pour vous.', 'textarea'],
        ],
    ];

    public static function fields(): array { return array_merge(...array_values(self::FIELDS)); }

    /** Valeurs brutes (avec {seuil}) : utilisées par l'admin. */
    public static function content(): array {
        if (self::$memo === null) {
            $defaults = array_map(fn ($f) => $f[1], self::fields());
            $stored = static::pluck('value', 'key')->all();
            self::$memo = array_merge($defaults, array_intersect_key(array_filter($stored, fn ($v) => $v !== null), $defaults));
        }
        return self::$memo;
    }

    /** Valeurs prêtes à afficher : {seuil} remplacé par « 250 DT ». */
    public static function rendered(): array {
        $c = self::content();
        $seuil = Money::fmt($c['free_shipping_threshold'] ?? 0);
        return array_map(fn ($v) => is_string($v) ? str_replace('{seuil}', $seuil, $v) : $v, $c);
    }

    public static function put(string $key, ?string $value): void {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
        self::$memo = null;
    }
    public static function forget(): void { self::$memo = null; }
}
