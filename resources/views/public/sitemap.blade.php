{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url><loc>{{ route('public.home') }}</loc></url>
    <url><loc>{{ route('public.blogs.index') }}</loc></url>
    @foreach($posts as $post)
    <url><loc>{{ route('public.blogs.show', $post->slug) }}</loc><lastmod>{{ $post->updated_at->toAtomString() }}</lastmod></url>
    @endforeach
</urlset>
