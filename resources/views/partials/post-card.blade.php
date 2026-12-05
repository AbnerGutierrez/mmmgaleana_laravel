<article class="post-card">
    <a href="{{ route('public.blogs.show', $post->slug) }}" tabindex="-1" aria-hidden="true"><img src="{{ $post->cover_path ? Storage::disk('public')->url($post->cover_path) : asset('images/hero-iglesia.png') }}" alt="{{ $post->cover_alt ?: '' }}" loading="lazy"></a>
    <div><p class="eyebrow">REFLEXIONES · {{ $post->published_at->timezone('America/Mexico_City')->format('d/m/Y') }}</p><h3><a href="{{ route('public.blogs.show', $post->slug) }}">{{ $post->title }}</a></h3><p>{{ $post->excerpt }}</p><a class="text-link" href="{{ route('public.blogs.show', $post->slug) }}">Leer artículo <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a></div>
</article>
