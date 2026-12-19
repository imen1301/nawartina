@php $fav = \App\Support\Favorites::has($p->id); $img = \App\Support\Media::url($p->image); $soldOut = $p->total_stock <= 0; @endphp
<div class="p">
  <form class="fav" method="POST" action="{{ route('favorites.toggle', $p) }}">@csrf<button type="submit" @class(['on' => $fav]) aria-label="{{ $fav ? 'Retirer des favoris' : 'Ajouter aux favoris' }}">{{ $fav ? '♥' : '♡' }}</button></form>
  <a href="{{ route('shop.product', $p) }}">
    <div class="img">
      @if($img)<img src="{{ $img }}" alt="{{ $p->name }}" loading="lazy">@else<span class="noimg"><img class="ph" src="{{ secure_asset('images/nawartina-logo.jpeg') }}" alt=""></span>@endif
      @if($soldOut)<span class="tag out">Épuisé</span>@elseif($p->on_sale)<span class="tag">-{{ $p->discount_percent }} %</span>@endif
    </div>
    <b>{{ $p->name }}</b>
    <span class="price">{{ \App\Support\Money::fmt($p->price) }} @if($p->on_sale)<s>{{ \App\Support\Money::fmt($p->compare_price) }}</s>@endif</span>
  </a>
</div>
