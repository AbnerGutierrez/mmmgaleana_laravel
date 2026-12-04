@extends('layouts.app')
@php($titles = ['login' => 'Bienvenido de nuevo', 'register' => 'Sé parte de nuestra comunidad', 'forgot-password' => 'Recupera tu acceso', 'reset-password' => 'Crea una nueva contraseña'])
@section('title', $titles[$screen].' · MMM Galeana')
@section('content')
<section class="auth-shell"><div class="auth-intro"><p class="eyebrow">FE. FAMILIA. COMUNIDAD.</p><h1>Tu comunidad,<br><em>más cerca.</em></h1><p>Un espacio para seguir creciendo juntos.</p><a href="{{ route('public.home') }}" class="text-link"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Volver al inicio</a></div><div class="card auth-card"><p class="eyebrow">MMM GALEANA</p><h2>{{ $titles[$screen] }}</h2>
<form method="POST" action="{{ match($screen) { 'login' => route('login.store'), 'register' => route('register.store'), 'forgot-password' => route('password.email'), 'reset-password' => route('password.update') } }}">@csrf
    @if($screen === 'register')<label>Nombre<input name="name" value="{{ old('name') }}" autocomplete="name" required maxlength="120"></label>@endif
    @if($screen === 'reset-password')<input type="hidden" name="token" value="{{ $request->route('token') }}">@endif
    <label>Correo electrónico<input type="email" name="email" value="{{ old('email', $screen === 'reset-password' ? $request->email : '') }}" autocomplete="email" required maxlength="255"></label>
    @if($screen !== 'forgot-password')<label>Contraseña<input type="password" name="password" autocomplete="{{ $screen === 'login' ? 'current-password' : 'new-password' }}" required @if($screen !== 'login') minlength="12" @endif></label>@endif
    @if(in_array($screen, ['register', 'reset-password']))<p class="help">Usa al menos 12 caracteres, incluyendo letras y números.</p><label>Confirma tu contraseña<input type="password" name="password_confirmation" autocomplete="new-password" required minlength="12"></label>@endif
    @if($screen === 'login')<label class="check"><input type="checkbox" name="remember"> Recordarme</label><a class="text-link" href="{{ route('password.request') }}">Olvidé mi contraseña</a>@endif
    <button class="button full" type="submit">{{ match($screen) { 'login' => 'Iniciar sesión', 'register' => 'Crear mi cuenta', 'forgot-password' => 'Enviar enlace de recuperación', 'reset-password' => 'Guardar contraseña' } }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></button>
</form>
@if($screen === 'login')<p class="help">¿Aún no tienes una cuenta? <a href="{{ route('register') }}">Regístrate</a></p>@else<p class="help"><a href="{{ route('login') }}">Volver a iniciar sesión</a></p>@endif
</div></section>
@endsection
