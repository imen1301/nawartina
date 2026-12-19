@extends('layouts.admin')
@section('title', 'Messages')
@section('content')
<h2 style="margin-bottom:16px">Messages reçus</h2>
@forelse($messages as $m)
<div class="box" style="margin-bottom:12px;{{ $m->read_at ? 'opacity:.75' : 'border-left:4px solid var(--rose)' }}">
  <div style="display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap"><b>{{ $m->name }}</b><span class="small">{{ $m->created_at->format('d/m/Y H:i') }}</span></div>
  <p class="small"><a href="mailto:{{ $m->email }}">{{ $m->email }}</a>@if($m->phone) · <a href="tel:{{ $m->phone }}">{{ $m->phone }}</a>@endif</p>
  <p style="margin:10px 0;white-space:pre-line">{{ $m->message }}</p>
  <form class="inline" method="POST" action="{{ route('admin.messages.read', $m) }}">@csrf @method('PATCH')<button class="btn sm ghost">{{ $m->read_at ? 'Marquer non lu' : 'Marquer comme lu' }}</button></form>
  <form class="inline" method="POST" action="{{ route('admin.messages.destroy', $m) }}" onsubmit="return confirm('Supprimer ce message ?')">@csrf @method('DELETE')<button class="btn sm danger">Supprimer</button></form>
</div>
@empty<p class="small">Aucun message.</p>@endforelse
{{ $messages->links('partials.pagination') }}
@endsection
