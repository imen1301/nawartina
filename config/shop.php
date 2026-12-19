<?php
return [
    'currency' => 'DT',
    'name' => 'Nawartina',
    // 'public' (local) ou 's3' (Cloudinary/S3 : voir README)
    'disk' => env('SHOP_DISK', 'public'),
    'low_stock' => 5,
    'welcome_coupon' => 'BIENVENUE10',
    'governorates' => ['Ariana', 'Béja', 'Ben Arous', 'Bizerte', 'Gabès', 'Gafsa', 'Jendouba', 'Kairouan', 'Kasserine', 'Kébili', 'Le Kef', 'Mahdia', 'La Manouba', 'Médenine', 'Monastir', 'Nabeul', 'Sfax', 'Sidi Bouzid', 'Siliana', 'Sousse', 'Tataouine', 'Tozeur', 'Tunis', 'Zaghouan'],
];
