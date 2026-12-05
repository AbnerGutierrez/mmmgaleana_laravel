@extends('layouts.app')
@section('title', $section->title.' · MMM Galeana')
@section('description', Illuminate\Support\Str::limit($section->body, 155))
@section('content')
<section class="section container about-detail">
    <a class="text-link" href="{{ route('public.home') }}#acerca"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Volver a Nosotros</a>
    <div class="about-detail-grid">
        <div>
            <p class="eyebrow">{{ $section->key === 'concilio' ? 'NUESTRO CONCILIO' : 'NUESTROS FUNDADORES' }}</p>
            <h1>{{ $section->title }}</h1>
            <div class="about-detail-body">{{ $section->body }}</div>
        </div>
        <img @class(['about-detail-image', 'about-detail-image--logo' => $section->key === 'concilio' && !$section->image_path]) src="{{ $section->image_path ? Storage::disk('public')->url($section->image_path) : asset($section->key === 'concilio' ? 'images/logo_mmm_2026_02.png' : 'images/fundadores.jpg') }}" alt="{{ $section->image_alt ?: $section->title }}">
    </div>
</section>
@endsection
