@php
    $icons = [
        'home' => 'fa-solid fa-house',
        'book' => 'fa-solid fa-book-open',
        'globe' => 'fa-solid fa-globe',
        'calendar' => 'fa-solid fa-calendar-days',
        'file' => 'fa-solid fa-file-lines',
        'media' => 'fa-solid fa-tv',
        'news' => 'fa-solid fa-newspaper',
        'contact' => 'fa-solid fa-address-book',
        'facebook' => 'fa-brands fa-facebook-f',
        'instagram' => 'fa-brands fa-instagram',
        'tiktok' => 'fa-brands fa-tiktok',
        'youtube' => 'fa-brands fa-youtube',
        'user' => 'fa-solid fa-user',
        'profile' => 'fa-solid fa-user-gear',
        'chart' => 'fa-solid fa-chart-line',
        'plus' => 'fa-solid fa-plus',
        'users' => 'fa-solid fa-users',
        'church' => 'fa-solid fa-church',
        'sections' => 'fa-solid fa-layer-group',
        'pastors' => 'fa-solid fa-user-tie',
        'logout' => 'fa-solid fa-right-from-bracket',
    ];
@endphp
<i class="site-icon {{ $icons[$icon] ?? $icons['home'] }}" aria-hidden="true"></i>
