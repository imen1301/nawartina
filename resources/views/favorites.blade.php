@extends('layouts.shop')
@section('title', 'Mes favoris · ' . \App\Models\Setting::content()['brand_name'])
@section('content')
<div class="wrap">
  <h1 class="ct">Mes favoris</h1>
  <div class="products cat-grid">
    @forelse($products as $p) @include('partials.product-card', ['p' => $p]) @empty <p class="small">Vous n’avez pas encore de favoris. Touchez le cœur ♡ sur un produit pour l’ajouter ici.</p> @endforelse
  </div>
  @guest<p class="small" style="margin-top:20px"><a href="{{ route('login') }}" style="text-decoration:underline">Connectez-vous</a> pour retrouver vos favoris sur tous vos appareils.</p>@endguest
</div>
@endsection
