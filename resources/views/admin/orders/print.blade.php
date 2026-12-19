<!DOCTYPE html>
<html lang="fr"><head><meta charset="utf-8"><title>Bon de livraison n° {{ $order->id }}</title>
<style>body{font:14px/1.5 Arial,sans-serif;margin:30px;color:#111}table{border-collapse:collapse;width:100%;margin:16px 0}th,td{border:1px solid #999;padding:8px;text-align:left}.r{text-align:right}h1{font-size:22px}</style></head>
<body>
<h1>{{ \App\Models\Setting::content()['brand_name'] }} — Bon de livraison n° {{ $order->id }}</h1>
<p><b>{{ $order->name }}</b><br>Tél : {{ $order->phone }}<br>{{ $order->address }}, {{ $order->governorate }}<br>Date : {{ $order->created_at->format('d/m/Y') }}</p>
<table><tr><th>Article</th><th>Options</th><th>Prix</th><th>Qté</th></tr>
@foreach($order->items as $i)<tr><td>{{ $i->name }}</td><td>{{ $i->options }}</td><td>{{ \App\Support\Money::fmt($i->price) }}</td><td>{{ $i->qty }}</td></tr>@endforeach</table>
<p class="r">Sous-total : {{ \App\Support\Money::fmt($order->subtotal > 0 ? $order->subtotal : $order->total) }}<br>@if($order->discount > 0)Réduction : - {{ \App\Support\Money::fmt($order->discount) }}<br>@endif Livraison : {{ \App\Support\Money::fmt($order->shipping_fee) }}<br><b>À encaisser à la livraison : {{ \App\Support\Money::fmt($order->total) }}</b></p>
<script>window.print()</script>
</body></html>
