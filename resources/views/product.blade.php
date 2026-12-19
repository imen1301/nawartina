@extends('layouts.shop')
@php
  $imgs = $product->images->map(fn ($i) => \App\Support\Media::url($i->path))->filter()->values();
  if ($imgs->isEmpty() && $product->image) $imgs = collect([\App\Support\Media::url($product->image)]);
  $desc = \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags((string) $product->description))) ?: $product->name . ' : mode féminine, livraison en Tunisie.', 155);
  $hasVar = $product->variants->isNotEmpty();
  $stockTotal = $product->total_stock;
  $sizes = $product->variants->pluck('size')->filter()->unique()->values();
  $colors = $product->variants->pluck('color')->filter()->unique()->values();
  $vdata = $product->variants->map(fn ($v) => ['id' => $v->id, 'size' => $v->size ?? '', 'color' => $v->color ?? '', 'stock' => (int) $v->stock])->values();
  $fav = \App\Support\Favorites::has($product->id);
@endphp
@section('title', $product->name . ' · ' . \App\Models\Setting::content()['brand_name'])
@section('meta_description', $desc)
@if($imgs->isNotEmpty())@section('og_image', $imgs->first())@endif
@section('og_type', 'product')
@push('head')
<script type="application/ld+json">{!! json_encode(array_filter([
  '@context' => 'https://schema.org', '@type' => 'Product', 'name' => $product->name, 'description' => $desc,
  'image' => $imgs->all() ?: null, 'category' => $product->category?->name,
  'offers' => ['@type' => 'Offer', 'priceCurrency' => 'TND', 'price' => number_format((float) $product->price, 2, '.', ''),
    'availability' => $stockTotal > 0 ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock', 'url' => request()->url()],
]), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endpush
@section('content')
<div class="page pdp" style="max-width:1000px">
  <div class="crumbs small"><a href="{{ route('shop.home') }}">Accueil</a> › @if($product->category)<a href="{{ route('shop.category', $product->category) }}">{{ $product->category->name }}</a> › @endif{{ $product->name }}</div>
  <div class="detail">
    <div class="gallery">
      <div class="img main">
        @if($imgs->isNotEmpty())<img id="mainimg" src="{{ $imgs->first() }}" alt="{{ $product->name }}">@else<span class="noimg"><img class="ph" src="{{ secure_asset('images/nawartina-logo.jpeg') }}" alt=""></span>@endif
        @if($stockTotal <= 0)<span class="tag out">Épuisé</span>@elseif($product->on_sale)<span class="tag">-{{ $product->discount_percent }} %</span>@endif
      </div>
      @if($imgs->count() > 1)
      <div class="thumbs">@foreach($imgs as $u)<button type="button" class="th" data-src="{{ $u }}" aria-label="Voir la photo {{ $loop->iteration }}"><img src="{{ $u }}" alt="" loading="lazy"></button>@endforeach</div>
      @endif
    </div>
    <div>
      @if($product->category)<span class="small">{{ $product->category->name }}</span>@endif
      <h1 class="ptitle">{{ $product->name }}</h1>
      <p class="pprice">{{ \App\Support\Money::fmt($product->price) }} @if($product->on_sale)<s>{{ \App\Support\Money::fmt($product->compare_price) }}</s>@endif</p>
      @if($product->description)<p style="color:var(--muted);margin:14px 0 20px">{!! nl2br(e($product->description)) !!}</p>@endif

      @if($stockTotal > 0)
      <form class="buy-form" method="POST" action="{{ route('cart.add', $product) }}">@csrf
        @if($hasVar)
          <input type="hidden" name="variant_id" id="variant_id" value="">
          @if($sizes->isNotEmpty())
          <div class="opt"><span class="opt-l">Taille <em id="sizeName"></em></span><div class="pills" id="sizes">@foreach($sizes as $s)<label class="pill"><input type="radio" name="size" value="{{ $s }}"><span>{{ $s }}</span></label>@endforeach</div></div>
          @endif
          @if($colors->isNotEmpty())
          <div class="opt"><span class="opt-l">Couleur <em id="colorName"></em></span><div class="pills" id="colors">@foreach($colors as $c)<label class="pill"><input type="radio" name="color" value="{{ $c }}"><span>{{ $c }}</span></label>@endforeach</div></div>
          @endif
          <p class="small" id="stockMsg"></p>
        @endif
        <div class="buy">
          <input type="number" name="qty" id="qty" value="1" min="1" max="{{ $hasVar ? 1 : $stockTotal }}" inputmode="numeric" aria-label="Quantité">
          <button class="btn" id="addBtn" @disabled($hasVar)>{{ $hasVar ? 'Choisissez vos options' : 'Ajouter au panier' }}</button>
        </div>
      </form>
      @else
        <p class="badge" style="display:inline-block">Épuisé</p>
      @endif

      <div class="pdp-actions">
        <form method="POST" action="{{ route('favorites.toggle', $product) }}">@csrf<button class="btn ghost sm">{{ $fav ? '♥ Retirer des favoris' : '♡ Ajouter aux favoris' }}</button></form>
        <a class="btn ghost sm" target="_blank" rel="noopener" href="https://wa.me/?text={{ rawurlencode($product->name . ' ' . request()->url()) }}">Partager sur WhatsApp</a>
      </div>
      <ul class="pdp-info"><li>Paiement à la livraison</li><li>Livraison dans toute la Tunisie</li><li><a href="{{ route('track') }}" style="text-decoration:underline">Suivre ma commande</a></li></ul>
    </div>
  </div>

  @if($related->isNotEmpty())
  <div class="head"><h2>Vous aimerez aussi</h2></div>
  <div class="products related">@foreach($related as $p) @include('partials.product-card', ['p' => $p]) @endforeach</div>
  @endif
</div>
<script>
(function(){
  document.querySelectorAll('.th').forEach(function(b){b.addEventListener('click',function(){var m=document.getElementById('mainimg');if(m)m.src=b.dataset.src;});});
  var V=@json($vdata); if(!V.length)return;
  var form=document.querySelector('.buy-form'), vid=document.getElementById('variant_id'), btn=document.getElementById('addBtn'), qty=document.getElementById('qty'), msg=document.getElementById('stockMsg');
  var hasS=!!document.getElementById('sizes'), hasC=!!document.getElementById('colors');
  function sel(n){var e=form.querySelector('input[name='+n+']:checked');return e?e.value:'';}
  function match(s,c){return V.filter(function(v){return (!hasS||v.size===s)&&(!hasC||v.color===c);});}
  function refresh(){
    var s=sel('size'), c=sel('color');
    form.querySelectorAll('#sizes .pill').forEach(function(p){var val=p.querySelector('input').value;var ok=V.some(function(v){return v.size===val&&v.stock>0&&(!hasC||!c||v.color===c);});p.classList.toggle('dis',!ok);});
    form.querySelectorAll('#colors .pill').forEach(function(p){var val=p.querySelector('input').value;var ok=V.some(function(v){return v.color===val&&v.stock>0&&(!hasS||!s||v.size===s);});p.classList.toggle('dis',!ok);});
    var sn=document.getElementById('sizeName'),cn=document.getElementById('colorName'); if(sn)sn.textContent=s?'· '+s:''; if(cn)cn.textContent=c?'· '+c:'';
    var ready=(!hasS||s)&&(!hasC||c);
    if(!ready){vid.value='';btn.disabled=true;btn.textContent='Choisissez vos options';msg.textContent='';return;}
    var m=match(s,c)[0];
    if(!m||m.stock<1){vid.value='';btn.disabled=true;btn.textContent='Indisponible';msg.textContent='Cette combinaison est épuisée.';return;}
    vid.value=m.id;btn.disabled=false;btn.textContent='Ajouter au panier';qty.max=m.stock;if(+qty.value>m.stock)qty.value=m.stock;
    msg.textContent=m.stock<=5?'Plus que '+m.stock+' en stock':'';
  }
  form.addEventListener('change',refresh);
  if(V.length===1){var only=V[0];var rs=form.querySelector('input[name=size][value="'+only.size+'"]');var rc=form.querySelector('input[name=color][value="'+only.color+'"]');if(rs)rs.checked=true;if(rc)rc.checked=true;}
  refresh();
})();
</script>
@endsection
