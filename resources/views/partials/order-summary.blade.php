<table style="margin:12px 0">
  <tr><th>Produit</th><th>Prix</th><th>Qté</th></tr>
  @foreach($order->items as $i)<tr><td>{{ $i->name }}@if($i->options)<div class="small">{{ $i->options }}</div>@endif</td><td>{{ \App\Support\Money::fmt($i->price) }}</td><td>{{ $i->qty }}</td></tr>@endforeach
</table>
<dl class="sum">
  <div><dt>Sous-total</dt><dd>{{ \App\Support\Money::fmt($order->subtotal > 0 ? $order->subtotal : $order->total) }}</dd></div>
  @if($order->discount > 0)<div><dt>Réduction @if($order->coupon_code)({{ $order->coupon_code }})@endif</dt><dd>- {{ \App\Support\Money::fmt($order->discount) }}</dd></div>@endif
  <div><dt>Livraison</dt><dd>{{ $order->shipping_fee > 0 ? \App\Support\Money::fmt($order->shipping_fee) : 'Gratuite' }}</dd></div>
  <div class="tot"><dt>Total à payer</dt><dd>{{ \App\Support\Money::fmt($order->total) }}</dd></div>
</dl>
