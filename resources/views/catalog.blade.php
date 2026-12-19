@extends('layouts.shop')
@section('title', $title . ' · ' . \App\Models\Setting::content()['brand_name'])
@section('meta_description', 'Découvrez ' . ($category ? 'nos ' . mb_strtolower($category->name) : 'tous nos produits') . ' : mode féminine élégante, livraison dans toute la Tunisie.')
@section('content')
<div class="wrap">
  <div class="crumbs small"><a href="{{ route('shop.home') }}">Accueil</a> › {{ $title }}</div>
  <h1 class="ct">{{ $title }}</h1>
  <div class="catalog">
    <details class="filters" id="filters" open>
      <summary>Filtres</summary>
      <form method="GET" action="{{ url()->current() }}">
        @if(request('q'))<input type="hidden" name="q" value="{{ request('q') }}">@endif
        <input type="hidden" name="sort" value="{{ $sort }}"><input type="hidden" name="per" value="{{ $per }}">
        <h4>Catégories</h4>
        <ul class="flist">
          <li><a href="{{ route('shop.products', request()->only('q')) }}" @class(['on' => !$category])>Tous ({{ $categories->sum('products_count') }})</a></li>
          @foreach($categories as $c)<li><a href="{{ route('shop.category', $c) }}" @class(['on' => $category?->id === $c->id])>{{ $c->name }} ({{ $c->products_count }})</a></li>@endforeach
        </ul>
        <h4>Disponibilité</h4>
        <label class="chk"><input type="checkbox" name="stock[]" value="in" @checked(in_array('in', (array) request('stock', [])))> En stock ({{ $inStock }})</label>
        <label class="chk"><input type="checkbox" name="stock[]" value="out" @checked(in_array('out', (array) request('stock', [])))> En rupture de stock ({{ $outStock }})</label>
        <label class="chk"><input type="checkbox" name="promo" value="1" @checked(request()->boolean('promo'))> En promotion</label>
        <h4>Prix (DT)</h4>
        <div class="prange"><input type="number" name="min" min="0" placeholder="0" value="{{ request('min') }}" aria-label="Prix minimum"><span>à</span><input type="number" name="max" min="0" placeholder="{{ $maxPrice }}" value="{{ request('max') }}" aria-label="Prix maximum"></div>
        <button class="btn" style="width:100%;justify-content:center;margin-top:14px">Appliquer</button>
        @if(request()->hasAny(['stock','min','max','promo']))<a class="small" style="display:block;text-align:center;margin-top:10px;text-decoration:underline" href="{{ url()->current() }}?{{ http_build_query(request()->only('q','sort','per')) }}">Réinitialiser</a>@endif
      </form>
    </details>
    <section>
      <form class="bar" method="GET" action="{{ url()->current() }}">
        @foreach(request()->only('q','min','max','promo') as $k => $v)<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endforeach
        @foreach((array) request('stock', []) as $sv)<input type="hidden" name="stock[]" value="{{ $sv }}">@endforeach
        <span class="small">{{ $products->total() }} article(s)</span>
        <label>Articles par page <select name="per" onchange="this.form.submit()">@foreach([12,24,48] as $n)<option value="{{ $n }}" @selected($per === $n)>{{ $n }}</option>@endforeach</select></label>
        <label>Trier par <select name="sort" onchange="this.form.submit()">
          @foreach(['featured' => 'En vedette', 'new' => 'Nouveautés', 'best' => 'Meilleures ventes', 'price_asc' => 'Prix croissant', 'price_desc' => 'Prix décroissant', 'name' => 'Nom (A-Z)'] as $k => $l)<option value="{{ $k }}" @selected($sort === $k)>{{ $l }}</option>@endforeach
        </select></label>
        <noscript><button class="btn sm">OK</button></noscript>
      </form>
      <div class="products cat-grid">
        @forelse($products as $p) @include('partials.product-card', ['p' => $p]) @empty <p class="small">Aucun produit trouvé.</p> @endforelse
      </div>
      <div style="margin-top:24px">{{ $products->links('partials.pagination') }}</div>
    </section>
  </div>
</div>
<script>if (innerWidth < 900) document.getElementById('filters').removeAttribute('open');</script>
@endsection
