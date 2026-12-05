@extends('layouts.app')
@section('title', $post->title.' · MMM Galeana')
@section('description', $post->excerpt)
@section('og_type', 'article')
@section('og_image', $post->cover_path ? url(Storage::disk('public')->url($post->cover_path)) : asset('images/hero-iglesia.png'))
@section('content')
<article class="section article-container"><a class="text-link" href="{{ route('public.blogs.index') }}"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Volver al blog</a><p class="eyebrow article-meta">{{ $post->published_at->timezone('America/Mexico_City')->format('d/m/Y') }} · {{ $post->author->name }}</p><h1>{{ $post->title }}</h1><p class="article-excerpt">{{ $post->excerpt }}</p>@if($post->cover_path)<img class="article-cover" src="{{ Storage::disk('public')->url($post->cover_path) }}" alt="{{ $post->cover_alt }}">@endif<div class="prose">{!! $post->html() !!}</div></article>
@endsection
