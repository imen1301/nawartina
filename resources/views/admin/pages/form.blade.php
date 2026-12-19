@extends('layouts.admin')
@section('title', $page->exists ? 'Modifier la page' : 'Nouvelle page')
@section('content')
<h2 style="margin-bottom:16px">{{ $page->exists ? 'Modifier la page' : 'Nouvelle page' }}</h2>
<form class="box" style="max-width:760px" method="POST" action="{{ $page->exists ? route('admin.pages.update', $page) : route('admin.pages.store') }}">@csrf @if($page->exists) @method('PUT') @endif
  <div class="fld"><label>Titre</label><input name="title" value="{{ old('title', $page->title) }}" maxlength="120" required>@error('title')<div class="err-t">{{ $message }}</div>@enderror</div>
  <div class="two">
    <div class="fld"><label>Adresse (vide = automatique)</label><input name="slug" value="{{ old('slug', $page->slug) }}" maxlength="80">@error('slug')<div class="err-t">{{ $message }}</div>@enderror</div>
    <div class="fld"><label>Colonne du pied de page</label><select name="footer_group"><option value="">Aucune</option><option value="care" @selected(old('footer_group', $page->footer_group) === 'care')>Service client</option><option value="about" @selected(old('footer_group', $page->footer_group) === 'about')>Informations</option></select></div>
    <div class="fld"><label>Position</label><input type="number" min="0" max="999" name="position" value="{{ old('position', $page->position ?? 0) }}"></div>
  </div>
  <div class="fld"><label>Contenu <span class="small">(Markdown : ## Titre, **gras**, - liste, [lien](https://…))</span></label><textarea name="content" rows="16">{{ old('content', $page->content) }}</textarea>@error('content')<div class="err-t">{{ $message }}</div>@enderror</div>
  <div class="fld"><label class="chk" style="color:var(--ink)"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $page->is_published))> Page publiée</label></div>
  <button class="btn">Enregistrer</button> <a class="btn ghost" href="{{ route('admin.pages.index') }}">Annuler</a>
</form>
@endsection
