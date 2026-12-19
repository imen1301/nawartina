@extends('layouts.shop')
@section('title', 'Créer un compte · ' . \App\Models\Setting::content()['brand_name'])
@section('content')
<div class="page" style="max-width:440px">
  <form class="box" method="POST" action="{{ route('register') }}">@csrf
    <h2 style="margin-bottom:16px">Créer un compte</h2>
    <div class="fld"><label>Nom complet</label><input name="name" autocomplete="name" value="{{ old('name') }}" maxlength="120" required>@error('name')<div class="err-t">{{ $message }}</div>@enderror</div>
    <div class="fld"><label>E-mail</label><input type="email" name="email" autocomplete="email" inputmode="email" value="{{ old('email') }}" maxlength="190" required>@error('email')<div class="err-t">{{ $message }}</div>@enderror</div>
    <div class="fld"><label>Mot de passe <span class="small">(8 caractères minimum, avec lettres et chiffres)</span></label><input type="password" name="password" autocomplete="new-password" required>@error('password')<div class="err-t">{{ $message }}</div>@enderror</div>
    <div class="fld"><label>Confirmer le mot de passe</label><input type="password" name="password_confirmation" autocomplete="new-password" required></div>
    @include('partials.captcha')
    <button class="btn">Créer mon compte</button>
    <p class="small" style="margin-top:14px">Déjà inscrit(e) ? <a href="{{ route('login') }}" style="text-decoration:underline">Se connecter</a></p>
  </form>
</div>
@endsection
