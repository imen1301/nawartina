@php
$brand = \App\Models\Setting::content();
$logoPath = $brand['logo_image'] ?? null;
$logoDisk = config('shop.disk', 'public');
$logoExists = false;
if ($logoPath) {
    try { $logoExists = \Illuminate\Support\Facades\Storage::disk($logoDisk)->exists($logoPath); } catch (\Throwable $e) { $logoExists = false; }
}
$defaultLogo = secure_asset('images/nawartina-logo.jpeg');
$cssFile = public_path('css/nawartina.css');
$cssVersion = is_file($cssFile) ? (string) filemtime($cssFile) : '1';
$logo = $logoExists ? \App\Support\Media::url($logoPath) : $defaultLogo;
@endphp
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>@yield('title', 'Administration') · {{ $brand['brand_name'] }}</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="icon" href="{{ $logo }}">
<link rel="stylesheet" href="{{ secure_asset('css/nawartina.css') }}?v={{ $cssVersion }}">
</head>
<body>
<div class="admin">
  <input type="checkbox" id="side-t" class="side-t" aria-hidden="true">
  <label for="side-t" class="side-b" aria-label="Menu">☰</label>
  <aside class="side">
    <div class="logo" style="margin-bottom:8px"><img class="logo-img" src="{{ $logo }}" onerror="this.onerror=null;this.src='{{ $defaultLogo }}';" alt="Nawartina" width="56" height="56"><span class="logo-t">{{ $brand['brand_name'] }}</span></div>
    <div class="small" style="margin-bottom:18px;color:var(--on-footer);opacity:.7">{{ auth()->user()->email }}</div>
    <a href="{{ route('admin.dashboard') }}" @class(['on' => request()->routeIs('admin.dashboard')])>Tableau de bord</a>
    <span class="side-h">Boutique</span>
    <a href="{{ route('admin.products.index') }}" @class(['on' => request()->routeIs('admin.products.*')])>Produits</a>
    <a href="{{ route('admin.categories.index') }}" @class(['on' => request()->routeIs('admin.categories.*')])>Catégories</a>
    <a href="{{ route('admin.orders.index') }}" @class(['on' => request()->routeIs('admin.orders.*')])>Commandes</a>
    <a href="{{ route('admin.customers.index') }}" @class(['on' => request()->routeIs('admin.customers.*')])>Clients</a>
    <a href="{{ route('admin.coupons.index') }}" @class(['on' => request()->routeIs('admin.coupons.*')])>Codes promo</a>
    <a href="{{ route('admin.shipping.edit') }}" @class(['on' => request()->routeIs('admin.shipping.*')])>Livraison</a>
    <span class="side-h">Contenu</span>
    <a href="{{ route('admin.settings.edit') }}" @class(['on' => request()->routeIs('admin.settings.*')])>Contenu du site</a>
    <a href="{{ route('admin.pages.index') }}" @class(['on' => request()->routeIs('admin.pages.*')])>Pages</a>
    <a href="{{ route('admin.messages.index') }}" @class(['on' => request()->routeIs('admin.messages.*')])>Messages</a>
    <a href="{{ route('admin.subscribers.index') }}" @class(['on' => request()->routeIs('admin.subscribers.*')])>Newsletter</a>
    <span class="side-h">Sécurité</span>
    <a href="{{ route('admin.account.edit') }}" @class(['on' => request()->routeIs('admin.account.*')])>Mot de passe</a>
    <a href="{{ route('admin.security.edit') }}" @class(['on' => request()->routeIs('admin.security.*')])>Double authentification</a>
    <a href="{{ route('admin.logs.index') }}" @class(['on' => request()->routeIs('admin.logs.*')])>Journal d’activité</a>
    <a href="{{ route('shop.home') }}" style="margin-top:10px">Voir la boutique ↗</a>
    <form method="POST" action="{{ route('logout') }}" style="margin-top:10px;padding:0 12px">@csrf<button class="linkbtn">Déconnexion</button></form>
  </aside>
  <div class="main">
    @if(\Illuminate\Support\Facades\Hash::check('admin1234', auth()->user()->password))<div class="flash err">Sécurité : vous utilisez encore le mot de passe par défaut. <a href="{{ route('admin.account.edit') }}" style="text-decoration:underline">Changez-le maintenant</a>.</div>@endif
    @include('partials.flash')
    @yield('content')
  </div>
</div>
</body>
</html>
