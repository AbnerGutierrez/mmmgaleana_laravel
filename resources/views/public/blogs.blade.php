@extends('layouts.app')
@section('title', 'Blog · MMM Galeana')
@section('content')
<section class="page-heading soft"><div class="container"><p class="eyebrow">EL BLOG DE NUESTRA COMUNIDAD</p><h1>Palabras que<br><em>fortalecen la fe.</em></h1><p>Reflexiones y enseñanzas para acompañarte cada día.</p></div></section>
<section class="section container"><div class="blog-grid">@forelse($posts as $post)@include('partials.post-card')@empty<div class="empty-state"><h2>Este espacio está por florecer.</h2><p>Pronto encontrarás aquí los artículos de nuestra iglesia.</p><a href="{{ route('public.home') }}" class="text-link">Conoce nuestra comunidad <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a></div>@endforelse</div><div class="pagination">{{ $posts->links() }}</div></section>
@endsection
