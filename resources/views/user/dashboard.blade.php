@extends('layouts.panel')
@section('title', 'Mi cuenta · MMM Galeana')
@section('panel')
<p class="eyebrow">BIENVENIDO A TU COMUNIDAD</p><h1>Hola, {{ auth()->user()->name }}.</h1><p>Nos alegra que seas parte de MMM Galeana.</p><div class="dashboard-grid"><a class="card dashboard-link" href="{{ route('user.profile.edit') }}"><h2>Tu perfil <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></h2><p>Actualiza tus datos y tu contraseña.</p></a><a class="card dashboard-link" href="{{ route('public.blogs.index') }}"><h2>Nuestro blog <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></h2><p>Encuentra palabras para acompañar tu camino.</p></a></div>
@endsection
