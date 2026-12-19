@extends('layouts.admin')
@section('title', 'Double authentification')
@section('content')
<h2 style="margin-bottom:6px">Double authentification (2FA)</h2>
<p class="small" style="margin-bottom:16px">Même si quelqu’un vole votre mot de passe, il ne pourra pas se connecter sans le code de votre téléphone.</p>
@if($codes)
<div class="box" style="max-width:520px;margin-bottom:16px;border:2px solid var(--rose)">
  <h3 style="margin-bottom:8px">Codes de secours — à noter maintenant</h3>
  <p class="small" style="margin-bottom:10px">Chaque code ne sert qu’une fois, si vous perdez votre téléphone. Ils ne seront plus affichés.</p>
  <ul class="codes">@foreach($codes as $c)<li>{{ $c }}</li>@endforeach</ul>
</div>
@endif
@if($enabled)
<form class="box" style="max-width:440px" method="POST" action="{{ route('admin.security.disable') }}">@csrf @method('DELETE')
  <p style="margin-bottom:12px"><b>✓ La double authentification est activée.</b></p>
  <div class="fld"><label>Mot de passe actuel</label><input type="password" name="current_password" autocomplete="current-password" required>@error('current_password')<div class="err-t">{{ $message }}</div>@enderror</div>
  <div class="fld"><label>Code actuel de l’application</label><input name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="10" required>@error('otp')<div class="err-t">{{ $message }}</div>@enderror</div>
  <button class="btn danger">Désactiver</button>
</form>
@else
<form class="box" style="max-width:520px" method="POST" action="{{ route('admin.security.enable') }}">@csrf
  <ol class="steps">
    <li>Installez une application d’authentification (Google Authenticator, Microsoft Authenticator, Authy…).</li>
    <li>Ajoutez un compte <b>« saisir une clé de configuration »</b> et entrez cette clé :<div class="secret">{{ implode(' ', str_split($secret, 4)) }}</div><span class="small">Type : basé sur l’heure. Lien direct (mobile) : <a href="{{ $uri }}" style="text-decoration:underline">ouvrir dans l’application</a></span></li>
    <li>Entrez le code à 6 chiffres affiché pour confirmer :</li>
  </ol>
  <div class="fld"><input name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="10" placeholder="123456" required>@error('otp')<div class="err-t">{{ $message }}</div>@enderror</div>
  <button class="btn">Activer</button>
</form>
@endif
@endsection
