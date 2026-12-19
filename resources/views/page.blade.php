@extends('layouts.shop')
@section('title', $page->title . ' · ' . \App\Models\Setting::content()['brand_name'])
@section('meta_description', \Illuminate\Support\Str::limit(trim(strip_tags($page->html)), 155))
@section('content')
<div class="page" style="max-width:820px">
  <h1 class="ct">{{ $page->title }}</h1>
  <article class="prose">{!! $page->html !!}</article>
</div>
@endsection
