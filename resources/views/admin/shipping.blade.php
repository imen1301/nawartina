@extends('layouts.admin')
@section('title', 'Livraison')
@section('content')
<h2 style="margin-bottom:6px">Livraison</h2>
<p class="small" style="margin-bottom:16px">Tarif par gouvernorat. La livraison devient gratuite au-delà du seuil (calculé après réduction).</p>
<form method="POST" action="{{ route('admin.shipping.update') }}" style="max-width:640px">@csrf @method('PUT')
  <div class="box" style="margin-bottom:16px"><div class="two">
    <div class="fld"><label>Livraison gratuite à partir de (DT, 0 = jamais)</label><input type="number" step="0.01" min="0" name="threshold" value="{{ old('threshold', $threshold) }}" required></div>
    <div class="fld"><label>Tarif par défaut (DT)</label><input type="number" step="0.01" min="0" name="default" value="{{ old('default', $default) }}" required></div>
  </div></div>
  <div class="box"><h3 style="margin-bottom:12px">Tarifs par gouvernorat (DT)</h3>
    <div class="rates">@foreach($rates as $g => $fee)<label class="rate"><span>{{ $g }}</span><input type="number" step="0.01" min="0" name="rates[{{ $g }}]" value="{{ old('rates.'.$g, $fee) }}" required></label>@endforeach</div>
    @error('rates.*')<div class="err-t">{{ $message }}</div>@enderror
  </div>
  <p style="margin-top:14px"><button class="btn">Enregistrer</button></p>
</form>
@endsection
