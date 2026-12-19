@extends('layouts.shop')
@section('title', 'Vérification en deux étapes')
@section('content')
<div class="page" style="max-width:440px">
  <form class="box" method="POST" action="{{ route('two-factor') }}">@csrf
    <h2 style="margin-bottom:8px">Vérification en deux étapes</h2>
    <p class="small" style="margin-bottom:14px">Entrez le code à 6 chiffres de votre application d’authentification, ou un code de secours.</p>
    <div class="fld"><label>Code</label><input name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="20" autofocus required>@error('otp')<div class="err-t">{{ $message }}</div>@enderror</div>
    <button class="btn">Valider</button>
  </form>
</div>
@endsection
