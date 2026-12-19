@extends('layouts.shop')
@section('title', 'Connexion · ' . \App\Models\Setting::content()['brand_name'])
@section('content')
<div class="page" style="max-width:440px">
  <form class="box" method="POST" action="{{ route('login') }}">@csrf
    <h2 style="margin-bottom:16px">Connexion</h2>
    <div class="fld"><label>E-mail</label><input type="email" name="email" autocomplete="email" inputmode="email" value="{{ old('email') }}" required>@error('email')<div class="err-t">{{ $message }}</div>@enderror</div>
    <div class="fld"><label>Mot de passe</label><input type="password" name="password" autocomplete="current-password" required>@error('password')<div class="err-t">{{ $message }}</div>@enderror</div>
    <label class="chk" style="margin-bottom:14px"><input type="checkbox" name="remember" value="1"> Rester connecté(e)</label>
    <button class="btn">Se connecter</button>
    <p class="small" style="margin-top:14px">Pas encore de compte ? <a href="{{ route('register') }}" style="text-decoration:underline">Créer un compte</a></p>
  </form>
</div>
@endsection
