@extends('layouts.admin')
@section('title', 'Commandes')
@section('content')
<h2 style="margin-bottom:16px">Commandes</h2>
<form class="filters-bar" method="GET">
  <input type="search" name="q" value="{{ request('q') }}" placeholder="N°, nom ou téléphone…" aria-label="Recherche">
  <select name="status" onchange="this.form.submit()" aria-label="Statut"><option value="">Tous les statuts</option>@foreach(\App\Models\Order::LABELS as $k => $l)<option value="{{ $k }}" @selected(request('status') === $k)>{{ $l }}</option>@endforeach</select>
  <button class="btn sm">Filtrer</button>
</form>
<table>
  <tr><th>N°</th><th>Date</th><th>Client</th><th>Téléphone</th><th>Gouvernorat</th><th>Total</th><th>Statut</th><th></th></tr>
  @forelse($orders as $o)
  <tr><td>{{ $o->id }}</td><td>{{ $o->created_at->format('d/m/Y H:i') }}</td><td>{{ $o->name }}</td><td>{{ $o->phone }}</td><td>{{ $o->governorate }}</td>
  <td>{{ \App\Support\Money::fmt($o->total) }}</td><td><span class="badge">{{ $o->status_label }}</span></td>
  <td><a href="{{ route('admin.orders.show', $o) }}" style="text-decoration:underline">Ouvrir</a></td></tr>
  @empty<tr><td colspan="8" class="small">Aucune commande.</td></tr>@endforelse
</table>
<div style="margin-top:14px">{{ $orders->links('partials.pagination') }}</div>
@endsection
