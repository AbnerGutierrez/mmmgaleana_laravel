@extends('layouts.app')
@section('title', 'Sitio en preparación · MMM Galeana')
@section('content')
<section class="page-heading soft">
    <div class="container">
        <p class="eyebrow">MMM GALEANA</p>
        <h1>Sitio en preparación</h1>
        <p>Pronto compartiremos aquí la información y las novedades de nuestra comunidad.</p>
        <a class="button" href="{{ route('login') }}">Acceso de administración <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
    </div>
</section>
@endsection
