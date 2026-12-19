@extends('layouts.shop')
@section('title', 'Mes commandes · ' . \App\Models\Setting::content()['brand_name'])
@section('content')
<div class="page">
  <h1 class="ct">Mes commandes</h1>
  @forelse($orders as $o)
    <a class="box order-row" href="{{ route('my.orders.show', $o) }}">
      <span><b>Commande n° {{ $o->id }}</b><span class="small"> · {{ $o->created_at->format('d/m/Y') }}</span></span>
      <span class="badge">{{ $o->status_label }}</span><b>{{ \App\Support\Money::fmt($o->total) }}</b>
    </a>
  @empty
    <div class="box"><p>Vous n’avez pas encore passé de commande.</p><p style="margin-top:12px"><a class="btn" href="{{ route('shop.products') }}">Voir les produits</a></p></div>
  @endforelse
  <div style="margin-top:16px">{{ $orders->links('partials.pagination') }}</div>
</div>
@endsection
