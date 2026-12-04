@extends('layouts.app')
@section('content')
<div class="container panel-shell">
    <aside class="panel-sidebar" aria-label="Menú del panel">
        <div class="sidebar-heading"><span class="eyebrow">{{ auth()->user()->isAdmin() ? 'Panel de administración' : 'Mi espacio' }}</span><strong>{{ auth()->user()->name }}</strong><small>{{ ucfirst(auth()->user()->role->value) }}</small></div>
        <nav class="panel-nav" aria-label="Navegación del panel">@include('partials.panel-navigation')</nav>
    </aside>
    <div class="panel-mobile-bar"><span>{{ auth()->user()->isAdmin() ? 'Administración' : 'Mi espacio' }}</span><button class="menu-toggle" type="button" data-drawer-open="panel-menu" aria-controls="panel-menu" aria-expanded="false" aria-label="Abrir menú del panel"><span class="hamburger" aria-hidden="true"><span></span><span></span><span></span></span><span>Panel</span></button></div>
    <dialog id="panel-menu" class="drawer drawer-left" aria-labelledby="panel-menu-title">
        <div class="drawer-heading"><h2 id="panel-menu-title">{{ auth()->user()->isAdmin() ? 'Administración' : 'Mi espacio' }}</h2><button class="drawer-close" type="button" data-drawer-close aria-label="Cerrar menú del panel"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button></div>
        <div class="sidebar-heading"><strong>{{ auth()->user()->name }}</strong><small>{{ ucfirst(auth()->user()->role->value) }}</small></div>
        <nav class="panel-nav" aria-label="Navegación móvil del panel">@include('partials.panel-navigation')</nav>
    </dialog>
    <section class="panel-main">@yield('panel')</section>
</div>
@endsection
