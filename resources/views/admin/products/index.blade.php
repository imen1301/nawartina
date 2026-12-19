@extends('layouts.admin')
@section('title', 'Produits')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;gap:10px;flex-wrap:wrap"><h2>Produits</h2><a class="btn" href="{{ route('admin.products.create') }}">+ Nouveau produit</a></div>
<form class="filters-bar" method="GET"><input type="search" name="q" value="{{ request('q') }}" placeholder="Rechercher un produit…" aria-label="Recherche"><label class="chk"><input type="checkbox" name="low" value="1" @checked(request()->boolean('low')) onchange="this.form.submit()"> Stock faible (≤ {{ $low }})</label><button class="btn sm">Rechercher</button></form>
<table>
  <tr><th></th><th>Nom</th><th>Catégorie</th><th>Prix</th><th>Stock</th><th>Variantes</th><th>Vedette</th><th></th></tr>
  @forelse($products as $p)
  <tr>
    <td>@if($p->image)<img class="thumb" src="{{ \App\Support\Media::url($p->image) }}" alt="">@else<span class="thumb"></span>@endif</td>
    <td>{{ $p->name }}</td><td>{{ $p->category?->name }}</td>
    <td>{{ \App\Support\Money::fmt($p->price) }}@if($p->on_sale) <s class="small">{{ \App\Support\Money::fmt($p->compare_price) }}</s>@endif</td>
    <td><span class="badge {{ $p->total_stock <= 0 ? 'bad' : ($p->total_stock <= $low ? 'warn' : '') }}">{{ $p->total_stock }}</span></td>
    <td class="small">{{ $p->variants->count() ?: '—' }}</td>
    <td>{{ $p->is_featured ? 'Oui' : '' }}</td>
    <td style="white-space:nowrap">
      <a class="btn sm ghost" href="{{ route('admin.products.edit', $p) }}">Modifier</a>
      <form class="inline" method="POST" action="{{ route('admin.products.destroy', $p) }}" onsubmit="return confirm('Supprimer ce produit ?')">@csrf @method('DELETE')<button class="btn sm danger">Supprimer</button></form>
    </td>
  </tr>
  @empty<tr><td colspan="8" class="small">Aucun produit.</td></tr>@endforelse
</table>
<div style="margin-top:14px">{{ $products->links('partials.pagination') }}</div>
@endsection
