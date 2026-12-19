<?php
namespace Database\Seeders;
use App\Models\{Category, Coupon, Page, Product, ShippingRate, User};
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder {
    public function run(): void {
        // --- compte administrateur (identifiants dans .env : ADMIN_EMAIL / ADMIN_PASSWORD) ---
        $admin = User::firstOrCreate(
            ['email' => strtolower(env('ADMIN_EMAIL', 'admin@nawartina.tn'))],
            ['name' => 'Admin', 'password' => env('ADMIN_PASSWORD', 'admin1234'), 'role' => 'admin']
        );
        if (!$admin->isAdmin()) $admin->update(['role' => 'admin']);

        // --- catégories ---
        $cats = [];
        foreach (['Robes', 'Ensembles', 'Chemises', 'Jupes', 'Foulards'] as $i => $n) {
            $cats[$n] = Category::firstOrCreate(['slug' => Str::slug($n)], ['name' => $n, 'position' => $i + 1]);
        }

        // --- livraison : 7 DT Grand Tunis, 8 DT ailleurs (modifiable dans l'admin) ---
        foreach (config('shop.governorates') as $g) {
            ShippingRate::firstOrCreate(['governorate' => $g], ['fee' => in_array($g, ['Tunis', 'Ariana', 'Ben Arous', 'La Manouba']) ? 7 : 8]);
        }

        // --- code promo de bienvenue (promis par la newsletter) ---
        Coupon::firstOrCreate(['code' => config('shop.welcome_coupon')], ['type' => 'percent', 'value' => 10, 'min_order' => 0, 'is_active' => true]);

        // --- pages (modifiables dans Admin > Pages) ---
        foreach ($this->pages() as $i => [$slug, $title, $group, $content]) {
            Page::firstOrCreate(['slug' => $slug], ['title' => $title, 'footer_group' => $group, 'position' => $i, 'content' => $content, 'is_published' => true]);
        }

        // --- produits de démonstration : seulement si SEED_DEMO=true dans .env ---
        if (filter_var(env('SEED_DEMO', false), FILTER_VALIDATE_BOOLEAN)) {
            $items = [['Robe longue satinée', 89.9, 120, 'Robes'], ['Ensemble veste et pantalon', 129.9, null, 'Ensembles'], ['Chemise en lin', 49.9, null, 'Chemises'],
                ['Jupe plissée mi-longue', 59.9, 79.9, 'Jupes'], ['Foulard en soie', 24.9, null, 'Foulards'], ['Robe fleurie', 99.9, null, 'Robes']];
            foreach ($items as [$name, $price, $old, $cat]) {
                $p = Product::firstOrCreate(['name' => $name], ['category_id' => $cats[$cat]->id, 'price' => $price, 'compare_price' => $old, 'stock' => 0, 'is_featured' => true]);
                if ($p->wasRecentlyCreated && $cat !== 'Foulards') {
                    foreach (['S', 'M', 'L'] as $size) foreach (['Rose', 'Noir'] as $color) $p->variants()->create(['size' => $size, 'color' => $color, 'stock' => 5]);
                    $p->update(['stock' => 30]);
                } elseif ($p->wasRecentlyCreated) $p->update(['stock' => 20]);
            }
        }
    }

    private function pages(): array {
        return [
            ['livraison', 'Livraison', 'care', "## Livraison dans toute la Tunisie\n\nNous livrons dans les 24 gouvernorats. Le tarif de livraison dépend de votre gouvernorat et s’affiche dans votre panier avant de confirmer la commande.\n\n- **Délai** : 24 à 72 heures ouvrables après confirmation de la commande.\n- **Livraison gratuite** à partir du montant indiqué en haut du site.\n- **Paiement** : en espèces à la réception du colis.\n\nNotre équipe vous appelle pour confirmer votre commande avant l’expédition. Vous pouvez suivre votre colis à tout moment depuis la page « Suivre ma commande »."],
            ['retours-et-echanges', 'Retours et échanges', 'care', "## Retours et échanges\n\nVous disposez de **7 jours** après la réception de votre commande pour demander un échange ou un retour.\n\n- L’article doit être **non porté, non lavé**, avec son étiquette et dans son emballage d’origine.\n- Les frais de retour sont à la charge du client, sauf en cas d’erreur de notre part ou d’article défectueux.\n- Pour toute demande, contactez-nous via la page Contact en indiquant votre numéro de commande.\n\nLes articles en promotion peuvent être échangés mais pas remboursés."],
            ['guide-des-tailles', 'Guide des tailles', 'care', "## Guide des tailles\n\nMesurez-vous avec un mètre ruban, sans serrer, puis comparez avec le tableau.\n\n| Taille | Tour de poitrine | Tour de taille | Tour de hanches |\n|---|---|---|---|\n| S (36) | 84 – 88 cm | 64 – 68 cm | 90 – 94 cm |\n| M (38) | 88 – 92 cm | 68 – 72 cm | 94 – 98 cm |\n| L (40) | 92 – 96 cm | 72 – 76 cm | 98 – 102 cm |\n| XL (42) | 96 – 100 cm | 76 – 80 cm | 102 – 106 cm |\n\nEntre deux tailles, nous vous conseillons de prendre la plus grande. Un doute ? Écrivez-nous sur WhatsApp, nous vous aidons à choisir."],
            ['faq', 'Questions fréquentes', 'care', "## Questions fréquentes\n\n**Comment commander ?**\nAjoutez vos articles au panier, indiquez votre adresse et confirmez. Vous payez à la livraison.\n\n**Puis-je modifier ou annuler ma commande ?**\nOui, tant qu’elle est « En attente » : depuis *Mes commandes* si vous avez un compte, sinon contactez-nous.\n\n**Comment suivre ma commande ?**\nUtilisez la page « Suivre ma commande » avec votre numéro de commande et votre téléphone.\n\n**Comment utiliser un code promo ?**\nSaisissez-le dans le panier, dans le champ « Code promo », puis cliquez sur Appliquer.\n\n**Les photos sont-elles fidèles ?**\nNous faisons de notre mieux ; de légères différences de couleur peuvent exister selon votre écran."],
            ['notre-histoire', 'Notre histoire', 'about', "## Notre histoire\n\nNawartina est née d’une passion pour la mode féminine : des pièces élégantes, confortables et accessibles, pensées pour les femmes tunisiennes.\n\nChaque modèle est choisi avec soin pour sa coupe, ses tissus et sa qualité. Notre objectif : vous aider à vous sentir belle, au quotidien comme pour les grandes occasions.\n\nMerci de votre confiance."],
            ['conditions-generales-de-vente', 'Conditions générales de vente', 'about', "## Conditions générales de vente\n\n*Modèle à vérifier et adapter à votre activité (raison sociale, matricule fiscal, adresse) avant publication.*\n\n### 1. Commandes\nToute commande passée sur le site implique l’acceptation des présentes conditions. Une commande est confirmée après appel ou message de notre équipe.\n\n### 2. Prix\nLes prix sont indiqués en dinars tunisiens (DT), toutes taxes comprises, hors frais de livraison affichés dans le panier.\n\n### 3. Paiement\nLe paiement s’effectue en espèces à la livraison.\n\n### 4. Livraison\nLes délais et tarifs figurent sur la page Livraison. Un retard de transporteur ne peut donner lieu à indemnité.\n\n### 5. Retours et échanges\nVoir la page Retours et échanges (7 jours après réception, article non porté).\n\n### 6. Disponibilité\nLes offres sont valables dans la limite des stocks disponibles. En cas de rupture, nous vous informons et proposons un échange ou l’annulation.\n\n### 7. Litiges\nLes présentes conditions sont soumises au droit tunisien. En cas de litige, les tribunaux tunisiens sont compétents."],
            ['politique-de-confidentialite', 'Politique de confidentialité', 'about', "## Politique de confidentialité\n\n*Modèle à vérifier et adapter avant publication.*\n\n### Données collectées\nNom, téléphone, adresse de livraison, e-mail (compte, newsletter, formulaire de contact) et historique de commandes.\n\n### Utilisation\nTraiter et livrer vos commandes, vous contacter à leur sujet, répondre à vos messages et, avec votre accord, vous envoyer notre newsletter.\n\n### Conservation et partage\nVos données ne sont pas vendues. Elles sont transmises uniquement au transporteur pour la livraison. Elles sont conservées le temps nécessaire à la gestion des commandes et aux obligations légales.\n\n### Vos droits\nConformément à la loi organique n° 2004-63 sur la protection des données à caractère personnel, vous pouvez demander l’accès, la rectification ou la suppression de vos données via la page Contact.\n\n### Cookies\nLe site utilise uniquement des cookies techniques (panier, connexion, sécurité)."],
        ];
    }
}
