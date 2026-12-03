@php
    $socialLinks = [
        [$church?->facebook_url ?: 'https://www.facebook.com/MovimientoMisioneroMundialOficial', 'facebook', 'Facebook'],
        [$church?->instagram_url ?: 'https://www.instagram.com/mmm.internacional', 'instagram', 'Instagram'],
        ['https://www.tiktok.com/@mmm.internacional', 'tiktok', 'TikTok'],
        ['https://www.youtube.com/@mmm.internacional', 'youtube', 'YouTube'],
    ];
@endphp
<ul class="{{ $socialClass }}">
    @foreach($socialLinks as [$href, $icon, $label])
        <li><a class="hero-social-btn" href="{{ $href }}" aria-label="{{ $label }}" target="_blank" rel="noopener noreferrer">@include('partials.site-icon', ['icon' => $icon])</a></li>
    @endforeach
</ul>
