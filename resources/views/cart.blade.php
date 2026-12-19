@extends('layouts.shop')
@section('title', 'Mon panier · ' . \App\Models\Setting::content()['brand_name'])
@section('content')
<div class="page">
  <h1 class="ct">Mon panier</h1>
  @if($lines->isEmpty())
    <div class="box"><p>Votre panier est vide.</p><p style="margin-top:14px"><a class="btn" href="{{ route('shop.products') }}">Continuer mes achats</a></p></div>
  @else
  <table class="cart-t">
    <tr><th></th><th>Produit</th><th>Prix</th><th>Quantité</th><th>Total</th><th></th></tr>
    @foreach($lines as $l)
    @php $p = $l['product']; $img = \App\Support\Media::url($p->image); @endphp
    <tr>
      <td class="c-img">@if($img)<img class="thumb" src="{{ $img }}" alt="">@else<span class="thumb"></span>@endif</td>
      <td class="c-name"><a href="{{ route('shop.product', $p) }}">{{ $p->name }}</a>@if($l['label'])<div class="small">{{ $l['label'] }}</div>@endif @unless($l['ok'])<div class="err-t">Stock insuffisant (max {{ $l['max'] }})</div>@endunless</td>
      <td>{{ \App\Support\Money::fmt($l['unit']) }}</td>
      <td class="c-qty"><form method="POST" action="{{ route('cart.update', $l['key']) }}" style="display:flex;gap:6px">@csrf @method('PATCH')
        <input type="number" name="qty" value="{{ $l['qty'] }}" min="1" max="{{ max(1, $l['max']) }}" inputmode="numeric" style="width:70px;padding:8px" aria-label="Quantité"><button class="btn sm ghost">OK</button></form></td>
      <td class="c-total">{{ \App\Support\Money::fmt($l['total']) }}</td>
      <td><form method="POST" action="{{ route('cart.remove', $l['key']) }}">@csrf @method('DELETE')<button class="linkbtn" aria-label="Retirer">✕</button></form></td>
    </tr>
    @endforeach
  </table>

  <div class="cart-grid">
    <div>
      <form class="box" method="POST" action="{{ route('checkout') }}" id="checkoutForm">@csrf
        <h2 style="font-size:22px;margin-bottom:14px">Livraison</h2>
        <div class="fld"><label>Nom complet</label><input name="name" autocomplete="name" value="{{ old('name', auth()->user()?->name) }}" required maxlength="120">@error('name')<div class="err-t">{{ $message }}</div>@enderror</div>
        <div class="fld"><label>Téléphone</label><input type="tel" inputmode="tel" autocomplete="tel" name="phone" maxlength="30" value="{{ old('phone') }}" required>@error('phone')<div class="err-t">{{ $message }}</div>@enderror</div>
        <div class="fld"><label>Gouvernorat</label>
          <select name="governorate" id="gov" required><option value="">Choisir…</option>@foreach($rates as $g => $fee)<option value="{{ $g }}" @selected(old('governorate') === $g)>{{ $g }}</option>@endforeach</select>@error('governorate')<div class="err-t">{{ $message }}</div>@enderror</div>
        <div class="fld"><label>Adresse complète</label><input name="address" autocomplete="street-address" value="{{ old('address') }}" required maxlength="255">@error('address')<div class="err-t">{{ $message }}</div>@enderror</div>
        <p class="small" style="margin-bottom:12px">Paiement en espèces à la livraison.</p>
        <button class="btn place">Confirmer la commande</button>
      </form>
    </div>
    <div>
      <div class="box">
        <h2 style="font-size:22px;margin-bottom:14px">Récapitulatif</h2>
        @if($coupon)
          <form class="coupon-on" method="POST" action="{{ route('cart.coupon.remove') }}">@csrf @method('DELETE')<span>Code <b>{{ $coupon->code }}</b> ({{ $coupon->label }})</span><button class="linkbtn" style="text-decoration:underline">Retirer</button></form>
        @else
          <form class="coupon" method="POST" action="{{ route('cart.coupon') }}">@csrf<input name="code" placeholder="Code promo" maxlength="40" aria-label="Code promo"><button class="btn sm">Appliquer</button></form>
        @endif
        <dl class="sum">
          <div><dt>Sous-total</dt><dd>{{ \App\Support\Money::fmt($subtotal) }}</dd></div>
          @if($discount > 0)<div><dt>Réduction</dt><dd>- {{ \App\Support\Money::fmt($discount) }}</dd></div>@endif
          <div><dt>Livraison</dt><dd id="shipLine">{{ $free ? 'Gratuite' : 'Choisissez un gouvernorat' }}</dd></div>
          <div class="tot"><dt>Total</dt><dd id="totLine">{{ \App\Support\Money::fmt($subtotal - $discount) }}</dd></div>
        </dl>
        @if($threshold > 0 && !$free)<p class="small" id="freeHint">Plus que {{ \App\Support\Money::fmt($threshold - ($subtotal - $discount)) }} pour la livraison gratuite.</p>@endif
      </div>
    </div>
  </div>
  <script>
  (function(){
    var rates=@json($rates), net={{ round($subtotal - $discount, 2) }}, free={{ $free ? 'true' : 'false' }};
    function fmt(v){var n=Math.round(v*100)/100;return (n%1===0?n.toFixed(0):n.toFixed(2)).replace('.',',').replace(/\B(?=(\d{3})+(?!\d))/g,' ')+' DT';}
    var g=document.getElementById('gov'),s=document.getElementById('shipLine'),t=document.getElementById('totLine');
    function upd(){var fee=free?0:(g.value&&rates[g.value]!==undefined?rates[g.value]:null);
      if(fee===null){s.textContent='Choisissez un gouvernorat';t.textContent=fmt(net);return;}
      s.textContent=fee===0?'Gratuite':fmt(fee);t.textContent=fmt(net+fee);}
    g.addEventListener('change',upd);upd();
  })();
  </script>
  @endif
</div>
@endsection
