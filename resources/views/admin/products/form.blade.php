@extends('layouts.admin')
@section('title', $product->exists ? 'Modifier le produit' : 'Nouveau produit')
@section('content')
@php $rows = old('variants', $product->exists ? $product->variants->map(fn ($v) => ['id' => $v->id, 'size' => $v->size, 'color' => $v->color, 'stock' => $v->stock])->all() : []); @endphp
<h2 style="margin-bottom:16px">{{ $product->exists ? 'Modifier le produit' : 'Nouveau produit' }}</h2>
<form class="box" style="max-width:720px" method="POST" enctype="multipart/form-data" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}">
  @csrf @if($product->exists) @method('PUT') @endif
  <div class="fld"><label>Nom</label><input name="name" value="{{ old('name', $product->name) }}" maxlength="160" required>@error('name')<div class="err-t">{{ $message }}</div>@enderror</div>
  <div class="fld"><label>Catégorie</label><select name="category_id"><option value="">—</option>@foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id', $product->category_id) == $c->id)>{{ $c->name }}</option>@endforeach</select></div>
  <div class="two">
    <div class="fld"><label>Prix (DT)</label><input type="number" step="0.01" min="0" name="price" value="{{ old('price', $product->price) }}" required>@error('price')<div class="err-t">{{ $message }}</div>@enderror</div>
    <div class="fld"><label>Ancien prix barré (DT, facultatif)</label><input type="number" step="0.01" min="0" name="compare_price" value="{{ old('compare_price', $product->compare_price) }}" placeholder="ex. 120">@error('compare_price')<div class="err-t">{{ $message }}</div>@enderror<span class="small">Si supérieur au prix : le produit apparaît en promotion (-x %).</span></div>
  </div>
  <div class="fld"><label>Description</label><textarea name="description" rows="4" maxlength="5000">{{ old('description', $product->description) }}</textarea></div>

  <div class="fld"><label>Tailles / couleurs (variantes)</label>
    <span class="small" style="display:block;margin-bottom:8px">Ajoutez une ligne par combinaison avec son stock (ex. M · Rose · 5). Sans variante, utilisez le champ « Stock » ci-dessous.</span>
    <div id="variants">
      @foreach($rows as $i => $v)
      <div class="vrow"><input type="hidden" name="variants[{{ $i }}][id]" value="{{ $v['id'] ?? '' }}">
        <input name="variants[{{ $i }}][size]" value="{{ $v['size'] ?? '' }}" placeholder="Taille (S, M, 38…)" maxlength="20" aria-label="Taille">
        <input name="variants[{{ $i }}][color]" value="{{ $v['color'] ?? '' }}" placeholder="Couleur" maxlength="30" aria-label="Couleur">
        <input type="number" min="0" name="variants[{{ $i }}][stock]" value="{{ $v['stock'] ?? 0 }}" placeholder="Stock" aria-label="Stock">
        <button type="button" class="linkbtn rm" aria-label="Supprimer la ligne">✕</button></div>
      @endforeach
    </div>
    <button type="button" class="btn sm ghost" id="addVariant">+ Ajouter une variante</button>
    <template id="vtpl"><div class="vrow"><input type="hidden" name="variants[__i__][id]" value="">
      <input name="variants[__i__][size]" placeholder="Taille (S, M, 38…)" maxlength="20" aria-label="Taille">
      <input name="variants[__i__][color]" placeholder="Couleur" maxlength="30" aria-label="Couleur">
      <input type="number" min="0" name="variants[__i__][stock]" value="0" placeholder="Stock" aria-label="Stock">
      <button type="button" class="linkbtn rm" aria-label="Supprimer la ligne">✕</button></div></template>
    @error('variants.*.stock')<div class="err-t">{{ $message }}</div>@enderror
  </div>
  <div class="fld"><label>Stock (produit sans variantes)</label><input type="number" min="0" name="stock" value="{{ old('stock', $product->stock ?? 0) }}"><span class="small">Ignoré si vous ajoutez des variantes : le stock total est alors la somme des lignes.</span></div>

  <div class="fld"><label>Photos (JPG, PNG, WebP · jusqu’à 8 · la première est la photo principale)</label>
    @if($product->exists && $product->images->isNotEmpty())
    <div class="imgs">@foreach($product->images as $img)<label class="imgbox"><img class="thumb" src="{{ \App\Support\Media::url($img->path) }}" alt=""><span class="small"><input type="checkbox" name="remove_images[]" value="{{ $img->id }}" style="width:auto"> supprimer</span></label>@endforeach</div>
    @endif
    <input type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple>@error('images.*')<div class="err-t">{{ $message }}</div>@enderror @error('images')<div class="err-t">{{ $message }}</div>@enderror</div>
  <div class="fld"><label class="chk" style="color:var(--ink)"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured))> Afficher sur la page d’accueil (coup de cœur)</label></div>
  <button class="btn">Enregistrer</button> <a class="btn ghost" href="{{ route('admin.products.index') }}">Annuler</a>
</form>
<script>
(function(){
  var box=document.getElementById('variants'),tpl=document.getElementById('vtpl'),n=Date.now();
  document.getElementById('addVariant').addEventListener('click',function(){var d=document.createElement('div');d.innerHTML=tpl.innerHTML.replace(/__i__/g,'n'+(n++));box.appendChild(d.firstElementChild);});
  box.addEventListener('click',function(e){if(e.target.classList.contains('rm'))e.target.closest('.vrow').remove();});
})();
</script>
@endsection
