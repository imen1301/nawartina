@extends('layouts.admin')
@section('title', 'Codes promo')
@section('content')
<h2 style="margin-bottom:16px">Codes promo</h2>
<form class="box" style="max-width:640px;margin-bottom:20px" method="POST" action="{{ route('admin.coupons.store') }}">@csrf
  <div class="two">
    <div class="fld"><label>Code (lettres, chiffres, tirets)</label><input name="code" value="{{ old('code') }}" maxlength="40" placeholder="ex. ETE20" required>@error('code')<div class="err-t">{{ $message }}</div>@enderror</div>
    <div class="fld"><label>Type</label><select name="type"><option value="percent" @selected(old('type') === 'percent')>Pourcentage (%)</option><option value="fixed" @selected(old('type') === 'fixed')>Montant fixe (DT)</option></select></div>
    <div class="fld"><label>Valeur</label><input type="number" step="0.01" min="0.01" name="value" value="{{ old('value') }}" required>@error('value')<div class="err-t">{{ $message }}</div>@enderror</div>
    <div class="fld"><label>Commande minimale (DT)</label><input type="number" step="0.01" min="0" name="min_order" value="{{ old('min_order') }}"></div>
    <div class="fld"><label>Utilisations maximum (vide = illimité)</label><input type="number" min="1" name="max_uses" value="{{ old('max_uses') }}"></div>
    <div class="fld"><label>Expire le (vide = jamais)</label><input type="date" name="expires_at" value="{{ old('expires_at') }}"></div>
  </div>
  <button class="btn">Créer le code</button>
</form>
<table>
  <tr><th>Code</th><th>Réduction</th><th>Min.</th><th>Utilisé</th><th>Expire</th><th>Actif</th><th></th></tr>
  @forelse($coupons as $c)<tr><td><b>{{ $c->code }}</b></td><td>{{ $c->label }}</td><td>{{ $c->min_order > 0 ? \App\Support\Money::fmt($c->min_order) : '—' }}</td>
    <td>{{ $c->used }}{{ $c->max_uses ? ' / ' . $c->max_uses : '' }}</td><td>{{ $c->expires_at?->format('d/m/Y') ?? '—' }}</td>
    <td><form method="POST" action="{{ route('admin.coupons.toggle', $c) }}">@csrf @method('PATCH')<button class="btn sm ghost">{{ $c->is_active ? 'Actif ✓' : 'Inactif' }}</button></form></td>
    <td><form method="POST" action="{{ route('admin.coupons.destroy', $c) }}" onsubmit="return confirm('Supprimer ce code ?')">@csrf @method('DELETE')<button class="btn sm danger">Supprimer</button></form></td></tr>
  @empty<tr><td colspan="7" class="small">Aucun code promo.</td></tr>@endforelse
</table>
@endsection
