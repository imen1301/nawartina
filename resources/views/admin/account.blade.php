@extends('layouts.admin')
@section('title', 'Mot de passe')
@section('content')
<h2 style="margin-bottom:16px">Changer le mot de passe</h2>
<form class="box" style="max-width:440px" method="POST" action="{{ route('admin.account.update') }}">@csrf @method('PUT')
  <div class="fld"><label>Mot de passe actuel</label><input type="password" name="current_password" autocomplete="current-password" required>@error('current_password')<div class="err-t">{{ $message }}</div>@enderror</div>
  <div class="fld"><label>Nouveau mot de passe (10 caractères minimum, majuscules, minuscules, chiffre)</label><input type="password" name="password" autocomplete="new-password" required>@error('password')<div class="err-t">{{ $message }}</div>@enderror</div>
  <div class="fld"><label>Confirmer le nouveau mot de passe</label><input type="password" name="password_confirmation" autocomplete="new-password" required></div>
  <button class="btn">Enregistrer</button>
</form>
@endsection
