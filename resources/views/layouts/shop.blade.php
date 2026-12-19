@php
  $set = \App\Models\Setting::rendered();
  $navCats = \App\Models\Category::ordered()->get();
  // Utiliser le logo téléversé uniquement s'il existe réellement sur le disque configuré.
  // Si l'ancien chemin local n'existe pas sur Render, revenir au logo inclus dans public/images.
  $logoPath = $set['logo_image'] ?? null;
  $logoDisk = config('shop.disk', 'public');
  $logoExists = false;
  if ($logoPath) {
      try { $logoExists = \Illuminate\Support\Facades\Storage::disk($logoDisk)->exists($logoPath); } catch (\Throwable $e) { $logoExists = false; }
  }
  $defaultLogo = secure_asset('images/nawartina-logo.jpeg');
  $cssFile = public_path('css/nawartina.css');
  $cssVersion = is_file($cssFile) ? (string) filemtime($cssFile) : '1';
  $logo = $logoExists ? \App\Support\Media::url($logoPath) : $defaultLogo;
  $shareImg = $set['share_image'] ? \App\Support\Media::url($set['share_image']) : $logo;
  $cartCount = \App\Support\Cart::count();
  $favCount = count(\App\Support\Favorites::ids());
  $footPages = \App\Models\Page::published()->ordered()->get()->groupBy('footer_group');
  $wa = preg_replace('/\D+/', '', (string) $set['contact_whatsapp']);
  // les sections « en ligne » sont déjà échappées par Blade ; les valeurs par défaut le sont ici
  $metaTitle = trim($__env->yieldContent('title')) ?: e($set['brand_name']);
  $metaDesc = trim($__env->yieldContent('meta_description')) ?: e($set['site_description']);
  $metaImg = trim($__env->yieldContent('og_image')) ?: e($shareImg);
  $ogType = trim($__env->yieldContent('og_type')) ?: 'website';
@endphp
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>{!! $metaTitle !!}</title>
<meta name="description" content="{!! $metaDesc !!}">
<link rel="canonical" href="{{ request()->url() }}">
<meta property="og:site_name" content="{{ $set['brand_name'] }}">
<meta property="og:locale" content="fr_TN">
<meta property="og:type" content="{!! $ogType !!}">
<meta property="og:title" content="{!! $metaTitle !!}">
<meta property="og:description" content="{!! $metaDesc !!}">
<meta property="og:url" content="{{ request()->url() }}">
<meta property="og:image" content="{!! $metaImg !!}">
<meta name="twitter:card" content="summary_large_image">
<link rel="icon" href="{{ $logo }}">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ secure_asset('css/nawartina.css') }}?v={{ $cssVersion }}">
@stack('head')
</head>
<body>
@if($set['announce_show'] === '1' && $set['announce_text'])<div class="announce"><span>{{ $set['announce_text'] }}</span></div>@endif
<nav>
  <a class="logo" href="{{ route('shop.home') }}" aria-label="{{ $set['brand_name'] }}"><img class="logo-img" src="{{ $logo }}" onerror="this.onerror=null;this.src='{{ $defaultLogo }}';" alt="Nawartina" width="56" height="56"><span class="logo-t">{{ $set['brand_name'] }}</span></a>
  <form class="search" method="GET" action="{{ route('shop.products') }}" role="search">
    <input type="search" name="q" value="{{ request('q') }}" placeholder="Recherche" aria-label="Recherche" maxlength="80">
    <button aria-label="Rechercher" type="submit"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"></circle><path d="m16 16 5 5"></path></svg></button>
  </form>
  <div class="nav-r">
    <a href="{{ route('favorites.index') }}" class="favlink" aria-label="Mes favoris"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.8 8.8c0 5-8.8 11-8.8 11s-8.8-6-8.8-11A4.8 4.8 0 0 1 12 6.1a4.8 4.8 0 0 1 8.8 2.7Z"></path></svg><b class="cnt">{{ $favCount ? '('.$favCount.')' : '' }}</b></a>
    <a href="{{ route('cart.index') }}" class="cartlink" aria-label="Panier"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 4h2l2.1 12.1a2 2 0 0 0 2 1.7h8.8a2 2 0 0 0 2-1.6L21 8H6"></path><path d="M9 21h.01M18 21h.01"></path></svg><span class="cart-label">Panier</span><b class="cnt">{{ $cartCount }}</b></a>
    <span class="acc">
    @auth
      @if(auth()->user()->isAdmin())<a href="{{ route('admin.dashboard') }}">Administration</a>@else<a href="{{ route('my.orders') }}">Mes commandes</a>@endif
      <form class="inline" method="POST" action="{{ route('logout') }}">@csrf<button class="linkbtn">Déconnexion</button></form>
    @else
      <a href="{{ route('login') }}">Connexion</a>
    @endauth
    </span>
  </div>
  <input type="checkbox" id="menu-t" class="menu-t" aria-hidden="true">
  <label for="menu-t" class="menu-b" aria-label="Menu">☰</label>
  <ul class="mainmenu">
    <li><a href="{{ route('shop.home') }}" @class(['on' => request()->routeIs('shop.home')])>Accueil</a></li>
    <li><a href="{{ route('shop.products') }}" @class(['on' => request()->routeIs('shop.products') && !request()->boolean('promo')])>Tous les produits</a></li>
    @foreach($navCats as $c)<li><a href="{{ route('shop.category', $c) }}" @class(['on' => request()->is('categorie/'.$c->slug)])>{{ $c->name }}</a></li>@endforeach
    <li><a href="{{ route('shop.products', ['promo' => 1]) }}" @class(['on' => request()->boolean('promo')])>Promotions</a></li>
    <li><a href="{{ route('shop.best') }}" @class(['on' => request()->routeIs('shop.best')])>Meilleures ventes</a></li>
    @auth
      <li class="m-only">@if(auth()->user()->isAdmin())<a href="{{ route('admin.dashboard') }}">Administration</a>@else<a href="{{ route('my.orders') }}">Mes commandes</a>@endif</li>
      <li class="m-only"><form method="POST" action="{{ route('logout') }}">@csrf<button class="linkbtn">Déconnexion</button></form></li>
    @else
      <li class="m-only"><a href="{{ route('login') }}">Connexion</a></li>
      <li class="m-only"><a href="{{ route('register') }}">Créer un compte</a></li>
    @endauth
    <li><a href="{{ route('contact') }}" @class(['on' => request()->routeIs('contact')])>Contact</a></li>
  </ul>
</nav>
@include('partials.flash')
@yield('content')
<footer>
  <div class="wrap">
    <div>
      <span class="logo"><img class="logo-img foot" src="{{ $logo }}" onerror="this.onerror=null;this.src='{{ $defaultLogo }}';" alt="Nawartina" width="72" height="72"><span class="logo-t">{{ $set['brand_name'] }}</span></span>
      <p style="margin-top:12px;opacity:.8">{{ $set['footer_text'] }}</p>
      <ul class="contact-l">
        @if($set['contact_phone'])<li><a href="tel:{{ preg_replace('/[^0-9+]/', '', $set['contact_phone']) }}">☎ {{ $set['contact_phone'] }}</a></li>@endif
        @if($wa)<li><a href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener">WhatsApp</a></li>@endif
        @if($set['contact_email'])<li><a href="mailto:{{ $set['contact_email'] }}">✉ {{ $set['contact_email'] }}</a></li>@endif
        @if($set['contact_address'])<li>{{ $set['contact_address'] }}</li>@endif
        @if($set['contact_hours'])<li class="small">{{ $set['contact_hours'] }}</li>@endif
      </ul>
      <div class="social">
        @foreach(['social_instagram' => 'Instagram', 'social_facebook' => 'Facebook', 'social_tiktok' => 'TikTok'] as $k => $n)
          @if($set[$k])<a href="{{ $set[$k] }}" target="_blank" rel="noopener noreferrer">{{ $n }}</a>@endif
        @endforeach
      </div>
    </div>
    <div><h4>Boutique</h4><ul>
      <li><a href="{{ route('shop.products') }}">Tous les produits</a></li>
      @foreach($navCats->take(5) as $c)<li><a href="{{ route('shop.category', $c) }}">{{ $c->name }}</a></li>@endforeach
      <li><a href="{{ route('shop.products', ['promo' => 1]) }}">Promotions</a></li>
      <li><a href="{{ route('shop.best') }}">Meilleures ventes</a></li>
    </ul></div>
    <div><h4>Service client</h4><ul>
      <li><a href="{{ route('contact') }}">Contact</a></li>
      <li><a href="{{ route('track') }}">Suivre ma commande</a></li>
      @foreach($footPages->get('care', collect()) as $pg)<li><a href="{{ route('page.show', $pg) }}">{{ $pg->title }}</a></li>@endforeach
    </ul></div>
    <div><h4>Informations</h4><ul>
      @foreach($footPages->get('about', collect()) as $pg)<li><a href="{{ route('page.show', $pg) }}">{{ $pg->title }}</a></li>@endforeach
      <li><a href="{{ route('login') }}">Mon compte</a></li>
    </ul></div>
  </div>
  <div class="wrap copy">© {{ date('Y') }} {{ $set['brand_name'] }} · Tous droits réservés</div>
</footer>
@if($wa)<a class="wa-float" href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener" aria-label="Discuter sur WhatsApp">WhatsApp</a>@endif
</body>
</html>
