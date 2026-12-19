@extends('layouts.shop')
@section('title', 'Suivre ma commande · ' . \App\Models\Setting::content()['brand_name'])
@section('content')
<div class="page" style="max-width:620px">
  <h1 class="ct">Suivre ma commande</h1>
  <form class="box" method="POST" action="{{ route('track.lookup') }}">@csrf
    <div class="fld"><label>Numéro de commande</label><input type="number" name="number" min="1" inputmode="numeric" value="{{ old('number', $order?->id) }}" required>@error('number')<div class="err-t">{{ $message }}</div>@enderror</div>
    <div class="fld"><label>Téléphone utilisé pour la commande</label><input type="tel" inputmode="tel" name="phone" autocomplete="tel" value="{{ old('phone') }}" required>@error('phone')<div class="err-t">{{ $message }}</div>@enderror</div>
    <button class="btn">Rechercher</button>
  </form>
  @if($order)
  <div class="box" style="margin-top:16px">
    <h2 style="font-size:22px;margin-bottom:10px">Commande n° {{ $order->id }}</h2>
    @include('partials.order-status')
    @include('partials.order-summary')
  </div>
  @endif
</div>
@endsection
