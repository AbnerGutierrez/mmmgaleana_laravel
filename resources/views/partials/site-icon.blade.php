@php
    $paths = [
        'home' => 'm3 10 9-7 9 7M5 9v12h5v-7h4v7h5V9',
        'book' => 'M12 5v16M12 5C9 3 5 3 2 4v15c3-1 7-1 10 2 3-3 7-3 10-2V4c-3-1-7-1-10 1Z',
        'globe' => 'M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0ZM3 12h18M12 3c-5 5-5 13 0 18 5-5 5-13 0-18Z',
        'calendar' => 'M8 2v4M16 2v4M3 10h18M3 5h18v17H3ZM7 14h2m3 0h2m3 0h1M7 18h2m3 0h2',
        'file' => 'M14 2H5v20h14V7ZM14 2v6h5M8 12h8M8 16h8',
        'media' => 'M3 3h18v13H3ZM8 21h8m-4-5v5M10 7l5 3-5 3Z',
        'news' => 'M3 3h15v18H3ZM18 8h4v11a2 2 0 0 1-4 0M6 7h9M6 11h4v5H6ZM13 11h2m-2 4h2M6 19h9',
        'contact' => 'M2 4h20v16H2ZM8 8a2 2 0 1 0 0 4 2 2 0 0 0 0-4ZM5 17c0-4 6-4 6 0m3-8h5m-5 4h5',
        'facebook' => 'M14 22V12h4l1-4h-5V6c0-2 1-2 4-2V1h-3c-4 0-6 2-6 5v2H6v4h3v10',
        'instagram' => 'M7 2h10a5 5 0 0 1 5 5v10a5 5 0 0 1-5 5H7a5 5 0 0 1-5-5V7a5 5 0 0 1 5-5ZM16 12a4 4 0 1 1-8 0 4 4 0 0 1 8 0Zm1-5h.01',
        'tiktok' => 'M14 3v12a5 5 0 1 1-5-5m5-7c1 4 3 5 7 5M10 13a2 2 0 1 0 1 2V3h3',
        'youtube' => 'M3 5c-2 4-2 10 0 14 6 1 12 1 18 0 2-4 2-10 0-14-6-1-12-1-18 0ZM10 8l6 4-6 4Z',
    ];
@endphp
<svg class="site-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="{{ $paths[$icon] ?? $paths['home'] }}" /></svg>
