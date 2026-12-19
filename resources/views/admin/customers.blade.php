@extends('layouts.admin')
@section('title', 'Clients')
@section('content')
<h2 style="margin-bottom:16px">Clients</h2>
<form class="filters-bar" method="GET"><input type="search" name="q" value="{{ request('q') }}" placeholder="Nom ou e-mail…" aria-label="Recherche"><button class="btn sm">Rechercher</button></form>
<table>
  <tr><th>Nom</th><th>E-mail</th><th>Inscrit le</th><th>Commandes</th><th>Total dépensé</th></tr>
  @forelse($customers as $u)<tr><td>{{ $u->name }}</td><td>{{ $u->email }}</td><td>{{ $u->created_at->format('d/m/Y') }}</td><td>{{ $u->orders_count }}</td><td>{{ \App\Support\Money::fmt($u->spent ?? 0) }}</td></tr>
  @empty<tr><td colspan="5" class="small">Aucun client.</td></tr>@endforelse
</table>
<div style="margin-top:14px">{{ $customers->links('partials.pagination') }}</div>
@endsection
