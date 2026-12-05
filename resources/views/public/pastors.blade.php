@extends('layouts.app')
@section('title', 'Nuestros pastores · MMM Galeana')
@section('content')
<section class="section container about-detail">
    <a class="text-link" href="{{ route('public.home') }}#acerca"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Volver a Nosotros</a>
    <div class="section-heading"><div><p class="eyebrow">FE Y SERVICIO</p><h1>Nuestros pastores</h1></div><p>Acompañando a nuestra comunidad<br>en su caminar con Dios.</p></div>
    <div class="pastors-grid">
        @forelse($pastors as $pastor)
            <article class="pastor"><img src="{{ $pastor->image_path ? Storage::disk('public')->url($pastor->image_path) : asset('images/pastores.jpeg') }}" alt="{{ $pastor->image_alt ?: $pastor->name }}" loading="lazy"><div><h2>{{ $pastor->name }}</h2><p class="about-detail-body">{{ $pastor->description }}</p></div></article>
        @empty
            <p>Pronto compartiremos más sobre nuestros pastores.</p>
        @endforelse
    </div>
</section>
@endsection
