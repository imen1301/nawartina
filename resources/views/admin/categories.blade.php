@extends('layouts.admin')
@section('title', 'Catégories')
@section('content')
<h2 style="margin-bottom:6px">Catégories</h2>
<p class="small" style="margin-bottom:16px">La photo sert sur la page d’accueil (cercle + grande tuile). Le plus petit numéro de position s’affiche en premier ; les 4 premières catégories deviennent les grandes tuiles.</p>
<form class="box" style="max-width:520px;margin-bottom:20px" method="POST" enctype="multipart/form-data" action="{{ route('admin.categories.store') }}">@csrf
  <div class="fld"><label>Nouvelle catégorie</label><input name="name" placeholder="ex. Robes" maxlength="80" required></div>
  <div class="fld"><label>Photo (facultatif)</label><input type="file" name="image" accept="image/jpeg,image/png,image/webp"></div>
  @error('name')<div class="err-t" style="margin-bottom:10px">{{ $message }}</div>@enderror
  @error('image')<div class="err-t" style="margin-bottom:10px">{{ $message }}</div>@enderror
  <button class="btn">Ajouter</button>
</form>
<table>
  <tr><th>Photo</th><th>Nom</th><th>Produits</th><th>Changer la photo / position</th><th></th></tr>
  @foreach($categories as $c)
  <tr>
    <td>@if($c->image)<img class="thumb" src="{{ \App\Support\Media::url($c->image) }}" alt="">@else<span class="thumb"></span>@endif</td>
    <td>{{ $c->name }}</td><td>{{ $c->products_count }}</td>
    <td>
      <form method="POST" enctype="multipart/form-data" action="{{ route('admin.categories.update', $c) }}" style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">@csrf @method('PUT')
        <input type="file" name="image" accept="image/jpeg,image/png,image/webp" style="width:200px">
        <input type="number" name="position" min="0" max="999" value="{{ $c->position }}" style="width:76px;padding:8px" aria-label="Position">
        @if($c->image)<label class="small" style="display:flex;gap:4px;align-items:center"><input type="checkbox" name="remove_image" value="1" style="width:auto"> retirer la photo</label>@endif
        <button class="btn sm">Enregistrer</button>
      </form>
    </td>
    <td><form method="POST" action="{{ route('admin.categories.destroy', $c) }}" onsubmit="return confirm('Supprimer cette catégorie ?')">@csrf @method('DELETE')<button class="btn sm danger">Supprimer</button></form></td>
  </tr>
  @endforeach
</table>
@endsection
