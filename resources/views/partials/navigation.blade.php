@php
    $menuLinks = [
        [route('public.home').'#heroCarousel', 'home', 'Inicio', false],
        [route('public.home').'#conocenos', 'book', 'Conócenos', false],
        ['https://mmmoficial.org/paises/', 'globe', 'Países', true],
        [route('public.home').'#servicios', 'calendar', 'Agenda', false],
        [route('public.home').'#lema', 'file', 'Lemas', false],
        ['https://mmmoficial.org/medios/', 'media', 'Medios', true],
        ['https://mmmoficial.org/noticias/', 'news', 'Noticias', true],
        [route('public.home').'#contacto', 'contact', 'Contacto', false],
    ];
@endphp
<ul class="menu-grid">
    @foreach($menuLinks as [$href, $icon, $label, $external])
        <li><a class="menu-card" href="{{ $href }}" @if($external) target="_blank" rel="noopener noreferrer" @endif>
            <span class="icon-circle">@include('partials.site-icon', ['icon' => $icon])</span><span>{{ $label }}</span>
        </a></li>
    @endforeach
</ul>
