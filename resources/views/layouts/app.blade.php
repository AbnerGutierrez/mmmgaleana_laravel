<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <title>{{ trim($__env->yieldContent('title', 'Movimiento Misionero Mundial Galeana')) }}</title>
    <meta name="description" content="{{ trim($__env->yieldContent('description', 'Conoce la Iglesia Cristiana Movimiento Misionero Mundial en Galeana, Morelos. Nuestra historia, pastores, horarios y reflexiones de fe.')) }}">
    @if(request()->routeIs('public.*'))
        <link rel="canonical" href="{{ url()->current() }}">
        <meta property="og:title" content="{{ trim($__env->yieldContent('title', 'Iglesia Cristiana MMM Galeana')) }}">
        <meta property="og:description" content="{{ trim($__env->yieldContent('description', 'Una comunidad de fe en Galeana, Morelos. Conócenos y acompáñanos.')) }}">
        <meta property="og:url" content="{{ url()->current() }}"><meta property="og:type" content="{{ trim($__env->yieldContent('og_type', 'website')) }}">
        <meta property="og:image" content="{{ trim($__env->yieldContent('og_image', asset('og-image.jpg'))) }}">
        <meta name="twitter:card" content="summary_large_image">
    @else
        <meta name="robots" content="noindex, nofollow">
    @endif
    <script src="https://kit.fontawesome.com/936db2940f.js" crossorigin="anonymous"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Rubik:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body @class(['landing-page' => request()->routeIs('public.home')])>
<a class="skip-link" href="#contenido">Saltar al contenido</a>
@include('partials.site-header')
<main id="contenido" tabindex="-1">
    @if(session('status'))<div class="container"><p class="notice" role="status">{{ __(session('status')) }}</p></div>@endif
    @if($errors->any())<div class="container"><div class="error" role="alert"><strong>Revisa los siguientes datos:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div></div>@endif
    @yield('content')
</main>
@include('partials.site-footer')
@livewireScripts
</body>
</html>
