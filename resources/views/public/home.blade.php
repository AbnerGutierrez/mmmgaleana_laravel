@extends('layouts.app')
@section('content')
@php($hero = $sections->firstWhere('key', 'portada'))
<section id="heroCarousel" class="landing-hero" aria-label="Bienvenidos a MMM Galeana">
    <picture>
        @unless($hero?->image_path)
            <source media="(min-width: 768px)" srcset="{{ asset('images/lema_2026.jpg') }}">
        @endunless
        <img src="{{ $hero?->image_path ? Storage::url($hero->image_path) : asset('images/Portada_Pagina_Web_Movil_Familia_2026.jpeg') }}" alt="{{ $hero?->image_alt ?: 'Lema 2026: la familia, diseño de Dios. Iglesia Cristiana MMM Galeana.' }}" fetchpriority="high">
    </picture>
    <h1 class="sr-only">{{ $profile->name }} · {{ $hero?->title ?: 'Bienvenido a casa' }}</h1>
    @if($hero?->body)<p class="sr-only">{{ $hero->body }}</p>@endif
</section>
<div class="welcome-strip"><div class="container"><span>Hay un lugar para ti y tu familia.</span><a href="#ubicacion">Visítanos en Galeana, Morelos ↗</a></div></div>
@foreach($sections as $section)
    @continue($section->key === 'portada')
    @if($section->key === 'nosotros')
    <section id="conocenos" class="section container about-grid"><span id="nosotros" class="section-anchor" aria-hidden="true"></span><div class="photo-frame"><img src="{{ $section->image_path ? Storage::url($section->image_path) : asset('images/conocenos.jpeg') }}" alt="{{ $section->image_alt ?: 'Nuestra congregación en Galeana' }}" loading="lazy"><span>Una iglesia. Una familia.</span></div><div><p class="eyebrow">BIENVENIDO A CASA</p><h2>{{ $section->title }}</h2><p class="body-copy">{{ $section->body }}</p><a class="text-link" href="#pastores">Conoce a nuestros pastores ↗</a><div class="small-note">Movimiento Misionero Mundial<br><strong>Firmes en la Palabra. Unidos en el amor.</strong></div></div></section>
    @elseif($section->key === 'lema')
    <section id="lema" class="motto-section"><div class="container motto-inner"><p class="eyebrow light">NUESTRO LEMA</p><h2>“{{ $profile->motto }}”</h2><h3>{{ $section->title }}</h3><p>{{ $section->body }}</p><picture class="motto-picture">@unless($section->image_path)<source media="(min-width: 768px)" srcset="{{ asset('images/lema_2026.jpg') }}">@endunless<img class="motto-image" src="{{ $section->image_path ? Storage::url($section->image_path) : asset('images/lema.jpeg') }}" alt="{{ $section->image_alt ?: 'Lema 2026 de la Iglesia Cristiana MMM Galeana' }}" loading="lazy"></picture></div></section>
    @else
    @if($section->key === 'concilio')<div id="acerca" class="section-anchor" aria-hidden="true"></div>@endif
    <section id="{{ $section->key }}" class="section container story-row"><p class="eyebrow">{{ $section->key === 'concilio' ? 'NUESTRA HISTORIA' : 'NUESTRAS RAÍCES' }}</p><div><h2>{{ $section->title }}</h2><p class="body-copy">{{ $section->body }}</p></div><img src="{{ $section->image_path ? Storage::url($section->image_path) : asset($section->key === 'concilio' ? 'images/logo_mmm_2026_02.png' : 'images/fundadores.jpg') }}" alt="{{ $section->image_alt ?: $section->title }}" loading="lazy"></section>
    @endif
@endforeach
<section id="pastores" class="section soft"><div class="container"><div class="section-heading"><div><p class="eyebrow">FE Y SERVICIO</p><h2>Nuestros pastores</h2></div><p>Acompañando a nuestra comunidad<br>en su caminar con Dios.</p></div><div class="pastors-grid">@foreach($pastors as $pastor)<article class="pastor"><img src="{{ $pastor->image_path ? Storage::url($pastor->image_path) : asset('images/pastores.jpeg') }}" alt="{{ $pastor->image_alt ?: $pastor->name }}" loading="lazy"><div><h3>{{ $pastor->name }}</h3><p>{{ $pastor->description }}</p></div></article>@endforeach</div></div></section>
<section id="servicios" class="section container"><div class="section-heading"><div><p class="eyebrow">NOS REUNIMOS PARA ADORAR</p><h2>Nos vemos en la iglesia</h2></div><p>Ven como eres.<br>Te esperamos con los brazos abiertos.</p></div><div class="schedule-grid">@foreach($schedules as $schedule)<article class="schedule"><span class="eyebrow">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><h3>{{ $schedule->day }}</h3><p>{{ $schedule->description }}</p><strong>{{ substr($schedule->starts_at, 0, 5) }} – {{ substr($schedule->ends_at, 0, 5) }}</strong><small>Hora de Morelos</small></article>@endforeach</div></section>
<section class="section soft"><div class="container"><div class="section-heading"><div><p class="eyebrow">PALABRAS PARA TU CAMINO</p><h2>Fe para cada día</h2></div><a class="text-link" href="{{ route('public.blogs.index') }}">Explorar el blog ↗</a></div><div class="blog-grid">@forelse($posts as $post)@include('partials.post-card')@empty<div class="empty-state"><h3>Pronto compartiremos nuevas reflexiones.</h3><p>Un espacio para aprender, inspirarnos y crecer juntos en la fe.</p></div>@endforelse</div></div></section>
<section id="contacto" class="section container contact-grid"><div><p class="eyebrow">ESTAMOS PARA ESCUCHARTE</p><h2>Conversemos</h2><p class="body-copy">Nos alegrará conocerte. Escríbenos si quieres saber más de la iglesia o acompañarnos en un servicio.</p><div class="contact-links"><a href="https://wa.me/{{ preg_replace('/\D/', '', $profile->phone) }}">WhatsApp <span>↗</span></a><a href="tel:+{{ $profile->phone }}">+{{ $profile->phone }} <span>↗</span></a><a href="mailto:{{ $profile->email }}">{{ $profile->email }} <span>↗</span></a></div></div><form class="card" method="POST" action="{{ route('public.contact') }}">@csrf<h3>Envíanos un mensaje</h3><label>Tu nombre<input name="name" autocomplete="name" value="{{ old('name') }}" required maxlength="120"></label><label>Correo electrónico<input name="email" type="email" autocomplete="email" value="{{ old('email') }}" required maxlength="255"></label><label>¿Cómo podemos ayudarte?<textarea name="message" rows="4" required minlength="10" maxlength="5000">{{ old('message') }}</textarea></label><button class="button" type="submit">Enviar mensaje ↗</button></form></section>
<section id="ubicacion" class="location-section"><div class="container location-inner"><div><p class="eyebrow light">VEN A CONOCERNOS</p><h2>Tu próxima visita<br>empieza aquí.</h2></div><div><p>{{ $profile->address }}</p>@if($profile->maps_url)<a class="button gold" href="{{ $profile->maps_url }}" target="_blank" rel="noopener">Abrir en Google Maps ↗</a>@endif</div></div></section>
@endsection

