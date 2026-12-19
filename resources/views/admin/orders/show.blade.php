@extends('layouts.admin')
@section('title', 'Commande n° ' . $order->id)
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;gap:10px;flex-wrap:wrap"><h2>Commande n° {{ $order->id }}</h2><a class="btn ghost sm" target="_blank" href="{{ route('admin.orders.print', $order) }}">Imprimer le bon de livraison</a></div>
<div class="box" style="max-width:680px">
  <p><b>{{ $order->name }}</b> · <a href="tel:{{ $order->phone }}">{{ $order->phone }}</a><br><span class="small">{{ $order->address }}, {{ $order->governorate }}<br>Passée le {{ $order->created_at->format('d/m/Y à H:i') }}</span></p>
  <div style="margin:16px 0">@include('partials.order-summary')</div>
  <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="fld-grid">@csrf @method('PATCH')
    <div class="fld"><label>Statut</label><select name="status">@foreach(\App\Models\Order::LABELS as $k => $l)<option value="{{ $k }}" @selected($order->status === $k)>{{ $l }}</option>@endforeach</select></div>
    <div class="fld"><label>Transporteur</label><input name="carrier" value="{{ old('carrier', $order->carrier) }}" maxlength="80" placeholder="ex. Aramex, Rapid Poste"></div>
    <div class="fld"><label>N° de suivi</label><input name="tracking_number" value="{{ old('tracking_number', $order->tracking_number) }}" maxlength="80"></div>
    <div><button class="btn">Enregistrer</button></div>
  </form>
  <p class="small" style="margin-top:8px">Passer à « Annulée » remet automatiquement les articles en stock (action définitive).</p>
</div>
@endsection
