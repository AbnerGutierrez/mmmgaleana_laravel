@php
    $concilio = $sections->firstWhere('key', 'concilio');
    $fundadores = $sections->firstWhere('key', 'fundadores');
    $pastor = $pastors->first();
    $post = $posts->first();
    $aboutCards = [
        ['Nuestro concilio', 'Una obra de fe', route('public.about.show', 'concilio'), $concilio?->image_path ? Storage::disk('public')->url($concilio->image_path) : asset('images/logo_mmm_2026_02.png'), !$concilio?->image_path],
        ['Nuestros fundadores', 'Nuestras raíces', route('public.about.show', 'fundadores'), $fundadores?->image_path ? Storage::disk('public')->url($fundadores->image_path) : asset('images/fundadores.jpg'), false],
        ['Nuestros pastores', 'Fe y servicio', route('public.pastors'), $pastor?->image_path ? Storage::disk('public')->url($pastor->image_path) : asset('images/pastores.jpeg'), false],
        ['Nuestro blog', 'Palabras para tu camino', route('public.blogs.index'), $post?->cover_path ? Storage::disk('public')->url($post->cover_path) : asset('images/hero-iglesia.png'), false],
    ];
@endphp
<section id="acerca" class="about-topics" aria-labelledby="about-topics-heading">
    <div class="container about-topics-inner">
        <h2 id="about-topics-heading" class="welcome-about-heading">
            <img src="https://mmmoficial.org/wp-content/uploads/2026/01/mmm_oficial_03.png" class="welcome-about-bullet" alt="" width="24" height="36" loading="lazy">
            <span>Nosotros</span>
        </h2>
        <div class="about-topics-grid">
            @foreach($aboutCards as [$title, $subtitle, $href, $image, $logo])
                <a @class(['about-topic', 'about-topic--logo' => $logo]) href="{{ $href }}">
                    <img src="{{ $image }}" alt="" loading="lazy" width="720" height="480">
                    <div class="about-topic-copy"><span>{{ $subtitle }}</span><h3>{{ $title }}</h3><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
