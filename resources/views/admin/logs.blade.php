@extends('layouts.admin')
@section('title', 'Journal d’activité')
@section('content')
<h2 style="margin-bottom:6px">Journal d’activité</h2>
<p class="small" style="margin-bottom:16px">Toutes les modifications faites dans l’administration, avec l’utilisateur, l’adresse IP et l’heure. Les données saisies ne sont pas enregistrées.</p>
<table>
  <tr><th>Date</th><th>Utilisateur</th><th>Action</th><th>Détails</th><th>IP</th></tr>
  @forelse($logs as $l)<tr><td style="white-space:nowrap">{{ $l->created_at->format('d/m/Y H:i:s') }}</td><td>{{ $l->user?->email ?? '—' }}</td><td>{{ $l->action }}</td><td class="small">{{ $l->details }}</td><td class="small">{{ $l->ip }}</td></tr>
  @empty<tr><td colspan="5" class="small">Aucune activité.</td></tr>@endforelse
</table>
<div style="margin-top:14px">{{ $logs->links('partials.pagination') }}</div>
@endsection
