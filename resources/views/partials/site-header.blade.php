<header class="landing-header">
    <div class="container landing-header-inner">
        <a href="{{ route('public.home') }}#heroCarousel" aria-label="MMM Galeana, ir al inicio"><img class="landing-logo" src="{{ asset('images/logo_mmm_2026.png') }}" alt="Movimiento Misionero Mundial" width="240" height="60"></a>
        <div class="menu-col">
            <button class="btn-h" type="button" data-site-menu-open aria-label="Abrir menú principal" aria-expanded="false" aria-controls="content-menu"><span class="line-h line-h-1"></span><span class="line-h line-h-2"></span><span class="line-h line-h-3"></span></button>
            @include('partials.social-links', ['socialClass' => 'hero-social'])
        </div>
    </div>
</header>
<dialog class="menu-panel" id="content-menu" aria-labelledby="site-menu-title">
    <div class="menu-panel-head"><h2 class="menu-panel-title" id="site-menu-title">Menú</h2><button class="menu-close" type="button" data-site-menu-close aria-label="Cerrar menú principal"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button></div>
    <nav aria-label="Navegación principal">@include('partials.navigation')</nav>
    @include('partials.social-links', ['socialClass' => 'hero-social hero-social--panel'])
    <div class="menu-extra">
        <a href="{{ route('public.blogs.index') }}">Nuestro blog <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
        @auth
            <a href="{{ route('user.dashboard') }}">Mi cuenta <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
        @else
            <a href="{{ route('login') }}">Iniciar sesión <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
        @endauth
    </div>
</dialog>
