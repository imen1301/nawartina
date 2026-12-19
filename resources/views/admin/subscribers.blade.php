@extends('layouts.admin')
@section('title', 'Newsletter')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;gap:10px;flex-wrap:wrap"><h2>Newsletter ({{ $total }})</h2><a class="btn" href="{{ route('admin.subscribers.export') }}">Exporter en CSV</a></div>
<table>
  <tr><th>E-mail</th><th>Inscrit le</th><th></th></tr>
  @forelse($subscribers as $s)<tr><td>{{ $s->email }}</td><td>{{ $s->created_at?->format('d/m/Y H:i') }}</td>
    <td><form method="POST" action="{{ route('admin.subscribers.destroy', $s) }}" onsubmit="return confirm('Supprimer cet abonné ?')">@csrf @method('DELETE')<button class="btn sm danger">Supprimer</button></form></td></tr>
  @empty<tr><td colspan="3" class="small">Aucun abonné.</td></tr>@endforelse
</table>
<div style="margin-top:14px">{{ $subscribers->links('partials.pagination') }}</div>
@endsection
