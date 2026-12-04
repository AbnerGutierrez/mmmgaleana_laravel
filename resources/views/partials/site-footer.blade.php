<footer class="landing-footer">
    <div class="container landing-footer-grid">
        <div class="landing-footer-about">
            <a href="{{ route('public.home') }}"><img src="{{ asset('images/logo_mmm_2026_02.png') }}" alt="Movimiento Misionero Mundial" width="150" height="100" loading="lazy"></a>
            <p>El Movimiento Misionero Mundial es un esfuerzo de fe y sacrificio en favor de la obra misionera y la evangelización del mundo.</p>
            @include('partials.social-links', ['socialClass' => 'footer-social'])
        </div>
        <nav aria-label="Enlaces de la iglesia"><ul class="footer-links">
            <li><a href="{{ route('public.home') }}#heroCarousel">Inicio</a></li>
            <li><a href="{{ route('public.home') }}#conocenos">Conócenos</a></li>
            <li><a href="{{ route('public.home') }}#acerca">Nosotros</a></li>
            <li><a href="{{ route('public.about.show', 'concilio') }}">Historia</a></li>
            <li><a href="{{ route('public.home') }}#contacto">Contacto</a></li>
            <li><a href="https://mmmoficial.org/oficiales-internacionales/" target="_blank" rel="noopener noreferrer">Oficiales</a></li>
        </ul></nav>
        <nav aria-label="Información del movimiento"><ul class="footer-links">
            <li><a href="https://mmmoficial.org/doctrina-biblica/" target="_blank" rel="noopener noreferrer">Doctrina bíblica</a></li>
            <li><a href="https://mmmoficial.org/paises/" target="_blank" rel="noopener noreferrer">Países</a></li>
            <li><a href="{{ route('public.home') }}#servicios">Agenda y horarios</a></li>
            <li><a href="{{ route('public.home') }}#lema">Lema</a></li>
            <li><a href="https://mmmoficial.org/medios/" target="_blank" rel="noopener noreferrer">Medios</a></li>
        </ul></nav>
        <nav aria-label="Medios y publicaciones"><ul class="footer-links">
            <li><a href="https://betheltv.tv/" target="_blank" rel="noopener noreferrer">Bethel TV</a></li>
            <li><a href="https://bethelradio.fm/" target="_blank" rel="noopener noreferrer">Bethel Radio</a></li>
            <li><a href="https://impactoevangelistico.net/" target="_blank" rel="noopener noreferrer">Impacto Evangelístico</a></li>
            <li><a href="{{ route('public.blogs.index') }}">Nuestro blog</a></li>
            <li><a href="https://mmmoficial.org/noticias/" target="_blank" rel="noopener noreferrer">Noticias</a></li>
        </ul></nav>
    </div>
    <div class="container landing-footer-bottom">© {{ now()->year }} MMM Galeana · Galeana, Morelos, México</div>
</footer>
