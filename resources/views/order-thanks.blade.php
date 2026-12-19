@extends('layouts.shop')
@section('title', 'Merci pour votre commande · ' . \App\Models\Setting::content()['brand_name'])
@section('content')
<div class="page" style="max-width:720px">
  <div class="box">
    <h1 class="ct" style="border:0;margin-bottom:8px">Merci {{ $order->name }} !</h1>
    <p>Votre commande <b>n° {{ $order->id }}</b> a bien été enregistrée. Nous vous contacterons au <b>{{ $order->phone }}</b> pour la confirmer.</p>
    <p class="small" style="margin:8px 0">Livraison à : {{ $order->address }}, {{ $order->governorate }} · Paiement à la livraison.</p>
    @include('partials.order-summary')
    <p class="small">Gardez votre numéro de commande et votre téléphone : ils permettent de <a href="{{ route('track') }}" style="text-decoration:underline">suivre votre commande</a> sans compte.</p>
    <p style="margin-top:16px"><a class="btn" href="{{ route('shop.home') }}">Retour à la boutique</a></p>
  </div>
</div>
@endsection
