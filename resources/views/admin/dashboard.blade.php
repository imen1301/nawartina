@extends('layouts.admin')
@section('title', 'Tableau de bord')
@section('content')
<h2 style="margin-bottom:16px">Tableau de bord</h2>
<div class="stats">
  <div class="stat"><b>{{ $orders }}</b>Commandes</div>
  <div class="stat"><b>{{ $pending }}</b>En attente</div>
  <div class="stat"><b>{{ \App\Support\Money::fmt($revenue) }}</b>Chiffre d’affaires</div>
  <div class="stat"><b>{{ $products }}</b>Produits</div>
  <div class="stat"><b>{{ $clients }}</b>Clients</div>
  <div class="stat"><b>{{ $subscribers }}</b>Abonnés newsletter</div>
  <a class="stat" href="{{ route('admin.messages.index') }}"><b>{{ $unread }}</b>Messages non lus</a>
</div>
@if($lowStock->isNotEmpty())
<div class="box" style="margin:18px 0"><h3 style="margin-bottom:10px">⚠ Stock faible (≤ {{ $low }})</h3>
  <table><tr><th>Produit</th><th>Stock</th><th></th></tr>
  @foreach($lowStock as $p)<tr><td>{{ $p->name }}</td><td><span class="badge {{ $p->total_stock <= 0 ? 'bad' : '' }}">{{ $p->total_stock <= 0 ? 'Épuisé' : $p->total_stock }}</span></td><td><a href="{{ route('admin.products.edit', $p) }}" style="text-decoration:underline">Modifier</a></td></tr>@endforeach</table>
</div>
@endif
<h3 style="margin:18px 0 10px">Dernières commandes</h3>
<table>
  <tr><th>N°</th><th>Client</th><th>Total</th><th>Statut</th><th></th></tr>
  @forelse($latest as $o)<tr><td>{{ $o->id }}</td><td>{{ $o->name }}</td><td>{{ \App\Support\Money::fmt($o->total) }}</td><td><span class="badge">{{ $o->status_label }}</span></td><td><a href="{{ route('admin.orders.show', $o) }}" style="text-decoration:underline">Ouvrir</a></td></tr>
  @empty<tr><td colspan="5" class="small">Aucune commande pour le moment.</td></tr>@endforelse
</table>
@endsection
