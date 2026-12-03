@extends('layouts.app')
@section('title', 'Verifica tu correo · MMM Galeana')
@section('content')
<section class="section narrow"><div class="card"><p class="eyebrow">UN PASO MÁS</p><h1>Verifica tu correo</h1><p>Enviamos un enlace a {{ auth()->user()->email }}. Ábrelo para activar el acceso a tu cuenta.</p><form method="POST" action="{{ route('verification.send') }}">@csrf<button class="button" type="submit">Reenviar enlace</button></form><form method="POST" action="{{ route('logout') }}">@csrf<button class="text-link" type="submit">Cerrar sesión</button></form></div></section>
@endsection
