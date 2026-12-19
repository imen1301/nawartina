@php $steps = ['pending' => 'Commande reçue', 'confirmed' => 'Confirmée', 'shipped' => 'Expédiée', 'delivered' => 'Livrée']; $idx = array_search($order->status, array_keys($steps)); @endphp
@if($order->status === 'cancelled')
  <p class="badge" style="display:inline-block">Commande annulée</p>
@else
  <ol class="timeline">@foreach($steps as $k => $label)<li @class(['done' => $idx !== false && $loop->index <= $idx])>{{ $label }}</li>@endforeach</ol>
@endif
@if($order->tracking_number)<p style="margin-top:10px"><b>Suivi :</b> {{ $order->carrier ? $order->carrier . ' · ' : '' }}{{ $order->tracking_number }}</p>@endif
