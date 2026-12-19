@extends('layouts.shop')
@section('title', \App\Models\Setting::content()['brand_name'] . ' · Mode féminine en Tunisie')
@section('content')
@php $s = \App\Models\Setting::rendered(); $nl = fn ($t) => nl2br(e($t)); $heroImg = \App\Support\Media::url($s['hero_image']); $newsImg = \App\Support\Media::url($s['news_image']); @endphp
<header class="hero">
  <div>
    @if($s['hero_eyebrow'])<span class="small">{{ $s['hero_eyebrow'] }}</span>@endif
    <h1>{!! $nl($s['hero_title']) !!}</h1>
    <p>{{ $s['hero_text'] }}</p>
    @if($s['hero_button'])<a class="btn" href="#picks">{{ $s['hero_button'] }}</a>@endif
    <div class="perks">@foreach([1,2,3] as $i)@if($s["perk{$i}_title"])<span><b>{{ $s["perk{$i}_title"] }}</b>{{ $s["perk{$i}_text"] }}</span>@endif @endforeach</div>
  </div>
  <div class="hero-img">
    @if($heroImg)<img src="{{ $heroImg }}" alt="{{ $s['hero_title'] }}">@endif
    @if($s['hero_caption'])<div @class(['cap' => $heroImg])>{!! $nl($s['hero_caption']) !!}</div>@endif
  </div>
</header>

<div class="cats">
  @foreach($categories as $c)
    <a class="cat" href="{{ route('shop.category', $c) }}"><i>@if($c->image)<img src="{{ \App\Support\Media::url($c->image) }}" alt="">@else{{ mb_substr($c->name, 0, 1) }}@endif</i>{{ $c->name }}</a>
  @endforeach
  @if($s['sale_label'])<a class="cat sale" href="{{ route('shop.products', ['promo' => 1]) }}"><i>%</i>{{ $s['sale_label'] }}</a>@endif
</div>

<main class="wrap">
  <div class="head"><h2>{!! $nl($s['styles_title']) !!}</h2><a class="small" href="{{ route('shop.products') }}">{{ $s['styles_link'] }}</a></div>
  <div class="grid4">
    @foreach($categories->take(4) as $i => $c)
    <a @class(['col', 'c'.($i + 1), 'has-img' => $c->image]) href="{{ route('shop.category', $c) }}">
      @if($c->image)<img src="{{ \App\Support\Media::url($c->image) }}" alt="">@endif
      <b>{{ $c->name }}</b><span>{{ $s['tile_cta'] }}</span>
    </a>
    @endforeach
  </div>

  @php $promos = collect([1, 2])->filter(fn ($i) => ($s["promo{$i}_show"] ?? '1') === '1'); @endphp
  @if($promos->isNotEmpty())
  <div @class(['promos', 'one' => $promos->count() === 1])>
    @foreach($promos as $i)
    <div class="promo"><span class="small">{{ $s["promo{$i}_eyebrow"] }}</span><h2>{!! $nl($s["promo{$i}_title"]) !!}</h2>@if($s["promo{$i}_button"])<a class="btn" href="{{ $i === 1 ? route('shop.products', ['promo' => 1]) : route('shop.products', ['sort' => 'new']) }}">{{ $s["promo{$i}_button"] }}</a>@endif</div>
    @endforeach
  </div>
  @endif

  <div class="head" id="picks"><h2>{{ $s['picks_title'] }}</h2><a class="small" href="{{ route('shop.products') }}">{{ $s['picks_link'] }}</a></div>
  <div class="products">
    @forelse($products as $p) @include('partials.product-card', ['p' => $p]) @empty <p class="small">Aucun produit pour le moment.</p> @endforelse
  </div>

  <div class="trust">@foreach([1,2,3,4] as $i)@if($s["trust{$i}_title"])<span><b>{{ $s["trust{$i}_title"] }}</b>{{ $s["trust{$i}_text"] }}</span>@endif @endforeach</div>

  <section class="news">
    <div class="pic">@if($newsImg)<img src="{{ $newsImg }}" alt="">@endif</div>
    <form method="POST" action="{{ route('subscribe') }}">@csrf
      <span class="small">{{ $s['news_eyebrow'] }}</span>
      <h2>{{ $s['news_title'] }}</h2>
      <p class="small">{{ $s['news_text'] }}</p>
      <div class="row"><input type="email" name="email" placeholder="{{ $s['news_placeholder'] }}" aria-label="E-mail" maxlength="190" required><button class="btn">{{ $s['news_button'] }}</button></div>
      @error('email')<div class="err-t">{{ $message }}</div>@enderror
    </form>
  </section>
</main>
@endsection
