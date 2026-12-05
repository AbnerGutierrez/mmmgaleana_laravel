@extends('layouts.app')
@section('content')
@php($hero = $sections->firstWhere('key', 'portada'))
<section id="heroCarousel" class="landing-hero" aria-label="Bienvenidos a MMM Galeana">
    <picture>
        @unless($hero?->image_path)
            <source media="(min-width: 768px)" srcset="{{ asset('images/lema_2026.jpg') }}">
        @endunless
        <img src="{{ $hero?->image_path ? Storage::disk('public')->url($hero->image_path) : asset('images/Portada_Pagina_Web_Movil_Familia_2026.jpeg') }}" alt="{{ $hero?->image_alt ?: 'Lema 2026: la familia, diseño de Dios. Iglesia Cristiana MMM Galeana.' }}" fetchpriority="high">
    </picture>
    <h1 class="sr-only">{{ $profile->name }} · {{ $hero?->title ?: 'Bienvenido a casa' }}</h1>
    @if($hero?->body)<p class="sr-only">{{ $hero->body }}</p>@endif
</section>
<div class="welcome-strip"><div class="container"><span>Hay un lugar para ti y tu familia.</span><a href="#ubicacion">Visítanos en Galeana, Morelos <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a></div></div>
@foreach($sections as $section)
    @continue(in_array($section->key, ['portada', 'concilio', 'fundadores']))
    @if($section->key === 'nosotros')
    <section id="conocenos" class="welcome-about" aria-labelledby="welcome-about-heading">
        <span id="nosotros" class="section-anchor" aria-hidden="true"></span>
        <div class="container">
            <h2 id="welcome-about-heading" class="welcome-about-heading">
                <img decoding="async" width="24" height="36" src="https://mmmoficial.org/wp-content/uploads/2026/01/mmm_oficial_03.png" class="welcome-about-bullet" alt="" aria-hidden="true">
                <span>¿Quiénes somos?</span>
            </h2>
            <div class="welcome-about-card">
                <div class="welcome-about-copy">
                    <h3><span>Bienvenido a casa</span><em>{{ $section->title }}</em></h3>
                    <p>{{ $section->body }}</p>
                    <a class="welcome-about-link" href="#acerca">Ver más<span class="sr-only"> sobre nosotros</span></a>
                </div>
                <div class="welcome-about-photo">
                    <img src="{{ $section->image_path ? Storage::disk('public')->url($section->image_path) : asset('images/conocenos.jpeg') }}" alt="{{ $section->image_alt ?: 'Nuestra congregación en Galeana' }}" loading="lazy" width="1280" height="960">
                </div>
            </div>
        </div>
    </section>
    @include('partials.announcements')
    @include('partials.about-cards')
    @elseif($section->key === 'lema')
    <section id="lema" class="motto-section"><div class="container motto-inner"><p class="eyebrow light">NUESTRO LEMA</p><h2>“{{ $profile->motto }}”</h2><h3>{{ $section->title }}</h3><p>{{ $section->body }}</p><picture class="motto-picture">@unless($section->image_path)<source media="(min-width: 768px)" srcset="{{ asset('images/lema_2026.jpg') }}">@endunless<img class="motto-image" src="{{ $section->image_path ? Storage::disk('public')->url($section->image_path) : asset('images/lema.jpeg') }}" alt="{{ $section->image_alt ?: 'Lema 2026 de la Iglesia Cristiana MMM Galeana' }}" loading="lazy"></picture></div></section>
    @include('partials.devotionals')
    @else
    <section id="{{ $section->key }}" class="section container story-row"><p class="eyebrow">{{ $section->key === 'concilio' ? 'NUESTRA HISTORIA' : 'NUESTRAS RAÍCES' }}</p><div><h2>{{ $section->title }}</h2><p class="body-copy">{{ $section->body }}</p></div><img src="{{ $section->image_path ? Storage::disk('public')->url($section->image_path) : asset($section->key === 'concilio' ? 'images/logo_mmm_2026_02.png' : 'images/fundadores.jpg') }}" alt="{{ $section->image_alt ?: $section->title }}" loading="lazy"></section>
    @endif
@endforeach
<section id="servicios" class="section container"><div class="section-heading"><div><p class="eyebrow">NOS REUNIMOS PARA ADORAR</p><h2>Nos vemos en la iglesia</h2></div><p>Ven como eres.<br>Te esperamos con los brazos abiertos.</p></div><div class="schedule-grid">@foreach($schedules as $schedule)<article class="schedule"><span class="eyebrow">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><h3>{{ $schedule->day }}</h3><p>{{ $schedule->description }}</p><strong>{{ substr($schedule->starts_at, 0, 5) }} – {{ substr($schedule->ends_at, 0, 5) }}</strong><small>Hora de Morelos México</small></article>@endforeach</div></section>
<section id="contacto" class="section container contact-grid"><div><p class="eyebrow">ESTAMOS PARA ESCUCHARTE</p><h2>Conversemos</h2><p class="body-copy">Nos alegrará conocerte. Escríbenos si quieres saber más de la iglesia o acompañarnos en un servicio.</p><div class="contact-links"><a href="https://wa.me/{{ preg_replace('/\D/', '', $profile->phone) }}">WhatsApp <span><i class="fa-brands fa-whatsapp" aria-hidden="true"></i></span></a><a href="tel:+{{ $profile->phone }}">+{{ $profile->phone }} <span><i class="fa-solid fa-phone" aria-hidden="true"></i></span></a><a href="mailto:{{ $profile->email }}">{{ $profile->email }} <span><i class="fa-solid fa-envelope" aria-hidden="true"></i></span></a></div></div><form class="card" method="POST" action="{{ route('public.contact') }}">@csrf<h3>Envíanos un mensaje</h3><label>Tu nombre<input name="name" autocomplete="name" value="{{ old('name') }}" required maxlength="120"></label><label>Correo electrónico<input name="email" type="email" autocomplete="email" value="{{ old('email') }}" required maxlength="255"></label><label>¿Cómo podemos ayudarte?<textarea name="message" rows="4" required minlength="10" maxlength="5000">{{ old('message') }}</textarea></label><button class="button" type="submit">Enviar mensaje <i class="fa-solid fa-paper-plane" aria-hidden="true"></i></button></form></section>
<section id="ubicacion" class="location-section"><div class="container location-inner"><div><p class="eyebrow light">VEN A CONOCERNOS</p><h2>Tu próxima visita<br>empieza aquí.</h2></div><div><p>{{ $profile->address }}</p>@if($profile->maps_url)<a class="button gold" href="{{ $profile->maps_url }}" target="_blank" rel="noopener">Abrir en Google Maps <i class="fa-solid fa-location-dot" aria-hidden="true"></i></a>@endif</div></div></section>
@endsection

