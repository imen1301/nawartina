@extends('layouts.shop')
@section('title', 'Contact · ' . \App\Models\Setting::content()['brand_name'])
@section('meta_description', 'Contactez-nous : téléphone, WhatsApp, e-mail ou formulaire. Nous répondons rapidement.')
@section('content')
@php $s = \App\Models\Setting::rendered(); $wa = preg_replace('/\D+/', '', (string) $s['contact_whatsapp']); @endphp
<div class="page" style="max-width:900px">
  <h1 class="ct">Contact</h1>
  <div class="contact-grid">
    <div class="box">
      <h2 style="font-size:22px;margin-bottom:12px">Nos coordonnées</h2>
      <ul class="contact-l dark">
        @if($s['contact_phone'])<li><b>Téléphone</b><br><a href="tel:{{ preg_replace('/[^0-9+]/', '', $s['contact_phone']) }}">{{ $s['contact_phone'] }}</a></li>@endif
        @if($wa)<li><b>WhatsApp</b><br><a href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener">Discuter maintenant</a></li>@endif
        @if($s['contact_email'])<li><b>E-mail</b><br><a href="mailto:{{ $s['contact_email'] }}">{{ $s['contact_email'] }}</a></li>@endif
        @if($s['contact_address'])<li><b>Adresse</b><br>{{ $s['contact_address'] }}</li>@endif
        @if($s['contact_hours'])<li><b>Horaires</b><br>{{ $s['contact_hours'] }}</li>@endif
        @foreach(['social_instagram' => 'Instagram', 'social_facebook' => 'Facebook', 'social_tiktok' => 'TikTok'] as $k => $n)@if($s[$k])<li><a href="{{ $s[$k] }}" target="_blank" rel="noopener noreferrer">{{ $n }}</a></li>@endif @endforeach
        @if(!$s['contact_phone'] && !$wa && !$s['contact_email'] && !$s['contact_address'])<li class="small">Utilisez le formulaire pour nous écrire.</li>@endif
      </ul>
    </div>
    <form class="box" method="POST" action="{{ route('contact.send') }}">@csrf
      <h2 style="font-size:22px;margin-bottom:12px">Écrivez-nous</h2>
      <div class="fld"><label>Nom</label><input name="name" value="{{ old('name', auth()->user()?->name) }}" autocomplete="name" maxlength="120" required>@error('name')<div class="err-t">{{ $message }}</div>@enderror</div>
      <div class="fld"><label>E-mail</label><input type="email" name="email" value="{{ old('email', auth()->user()?->email) }}" autocomplete="email" inputmode="email" maxlength="190" required>@error('email')<div class="err-t">{{ $message }}</div>@enderror</div>
      <div class="fld"><label>Téléphone (facultatif)</label><input type="tel" name="phone" value="{{ old('phone') }}" autocomplete="tel" inputmode="tel" maxlength="30">@error('phone')<div class="err-t">{{ $message }}</div>@enderror</div>
      <div class="fld"><label>Message</label><textarea name="message" rows="5" maxlength="2000" required>{{ old('message') }}</textarea>@error('message')<div class="err-t">{{ $message }}</div>@enderror</div>
      @include('partials.captcha')
      <button class="btn">Envoyer</button>
    </form>
  </div>
</div>
@endsection
