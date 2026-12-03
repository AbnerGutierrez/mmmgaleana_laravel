@extends('layouts.app')
@section('title', 'Confirma tu contraseña · MMM Galeana')
@section('content')
<section class="section narrow"><form class="card" method="POST" action="{{ route('password.confirm.store') }}">@csrf<h1>Confirma tu contraseña</h1><label>Contraseña actual<input type="password" name="password" autocomplete="current-password" required></label><button class="button" type="submit">Confirmar</button></form></section>
@endsection
