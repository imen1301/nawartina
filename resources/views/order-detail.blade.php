@extends('layouts.shop')
@section('title', 'Commande n° ' . $order->id . ' · ' . \App\Models\Setting::content()['brand_name'])
@section('content')
<div class="page" style="max-width:760px">
  <p class="small"><a href="{{ route('my.orders') }}">‹ Mes commandes</a></p>
  <h1 class="ct">Commande n° {{ $order->id }}</h1>
  <div class="box">
    <p class="small">Passée le {{ $order->created_at->format('d/m/Y à H:i') }} · {{ $order->address }}, {{ $order->governorate }}</p>
    <div style="margin:14px 0">@include('partials.order-status')</div>
    @include('partials.order-summary')
    @if($order->canBeCancelledByCustomer())
    <form method="POST" action="{{ route('my.orders.cancel', $order) }}" onsubmit="return confirm('Annuler cette commande ?')" style="margin-top:14px">@csrf<button class="btn danger sm">Annuler la commande</button></form>
    <p class="small" style="margin-top:6px">Vous pouvez annuler tant que la commande est « En attente ».</p>
    @endif
  </div>
</div>
@endsection
