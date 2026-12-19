@extends('layouts.admin')
@section('title', 'Contenu du site')
@section('content')
<h2 style="margin-bottom:6px">Contenu du site</h2>
<p class="small" style="margin-bottom:16px">Tout ce qui s’affiche sur la page d’accueil, la barre d’annonce, le pied de page, les coordonnées et le référencement se modifie ici. Photos des catégories : <a href="{{ route('admin.categories.index') }}" style="text-decoration:underline">Catégories</a>. Pages (livraison, retours, CGV…) : <a href="{{ route('admin.pages.index') }}" style="text-decoration:underline">Pages</a>.</p>
<form method="POST" enctype="multipart/form-data" action="{{ route('admin.settings.update') }}" style="max-width:720px">
  @csrf @method('PUT')
  @foreach($groups as $group => $fields)
  <fieldset class="box" style="border:0;margin-bottom:18px">
    <h3 style="font:500 20px 'Playfair Display',serif;margin-bottom:14px">{{ $group }}</h3>
    @foreach($fields as $key => [$label, $default, $type])
      <div class="fld"><label for="f_{{ $key }}" @if($type === 'checkbox') style="font-weight:600;color:var(--ink)" @endif>{{ $label }}</label>
      @if($type === 'textarea')
        <textarea id="f_{{ $key }}" name="{{ $key }}" rows="3" maxlength="600">{{ old($key, $c[$key]) }}</textarea>
      @elseif($type === 'checkbox')
        <label class="chk" style="color:var(--ink)"><input id="f_{{ $key }}" type="checkbox" name="{{ $key }}" value="1" @checked($c[$key] === '1')> Oui, afficher</label>
      @elseif($type === 'number')
        <input id="f_{{ $key }}" type="number" step="0.01" min="0" name="{{ $key }}" value="{{ old($key, $c[$key]) }}">
      @elseif($type === 'image')
        @if($c[$key])<img class="thumb" style="width:120px;height:120px;margin-bottom:8px" src="{{ \App\Support\Media::url($c[$key]) }}" alt="">
        <label class="small" style="display:flex;gap:6px;align-items:center;margin-bottom:8px"><input type="checkbox" name="remove_{{ $key }}" value="1" style="width:auto"> Supprimer la photo actuelle</label>@endif
        <input id="f_{{ $key }}" type="file" name="{{ $key }}" accept="image/jpeg,image/png,image/webp">
      @else
        <input id="f_{{ $key }}" name="{{ $key }}" maxlength="300" value="{{ old($key, $c[$key]) }}">
      @endif
      @error($key)<div class="err-t">{{ $message }}</div>@enderror</div>
    @endforeach
  </fieldset>
  @endforeach
  <div class="stickybar">
    <button class="btn">Tout enregistrer</button>
    <a class="btn ghost" href="{{ route('shop.home') }}" target="_blank" rel="noopener">Voir le site ↗</a>
  </div>
</form>
<form method="POST" action="{{ route('admin.settings.reset') }}" onsubmit="return confirm('Remettre tous les textes par défaut ? Les photos sont conservées.')" style="margin-top:8px">@csrf @method('DELETE')<button class="btn sm danger">Remettre les textes par défaut</button></form>
@endsection
