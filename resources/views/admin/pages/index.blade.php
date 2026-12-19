@extends('layouts.admin')
@section('title', 'Pages')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;gap:10px;flex-wrap:wrap"><h2>Pages (livraison, retours, CGV…)</h2><a class="btn" href="{{ route('admin.pages.create') }}">+ Nouvelle page</a></div>
<table>
  <tr><th>Titre</th><th>Adresse</th><th>Pied de page</th><th>Publiée</th><th></th></tr>
  @foreach($pages as $p)<tr><td>{{ $p->title }}</td><td class="small">/pages/{{ $p->slug }}</td><td>{{ ['care' => 'Service client', 'about' => 'Informations'][$p->footer_group] ?? '—' }}</td><td>{{ $p->is_published ? 'Oui' : 'Non' }}</td>
    <td style="white-space:nowrap"><a class="btn sm ghost" href="{{ route('admin.pages.edit', $p) }}">Modifier</a>
    <form class="inline" method="POST" action="{{ route('admin.pages.destroy', $p) }}" onsubmit="return confirm('Supprimer cette page ?')">@csrf @method('DELETE')<button class="btn sm danger">Supprimer</button></form></td></tr>@endforeach
</table>
@endsection
