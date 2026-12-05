@if($devotionals->isNotEmpty())
<section id="devocionales" class="section devotionals-section" aria-labelledby="devotionals-heading">
    <div class="container">
    <div class="section-heading"><div><p class="eyebrow">ALIMENTA TU FE</p><h2 id="devotionals-heading">Devocionales</h2></div><p>Un tiempo para acercarnos a la Palabra de Dios.</p></div>
    <div class="blog-grid">
        @foreach($devotionals as $devotional)
            <article class="devotional-card">
                <a class="devotional-card-link" href="{{ Storage::disk('public')->url($devotional->image_path) }}" data-image-preview data-image-title="{{ $devotional->title }}" aria-label="Ver foto completa: {{ $devotional->title }}" aria-haspopup="dialog" aria-controls="devotional-image-preview">
                    <div class="devotional-photo">
                        <img src="{{ Storage::disk('public')->url($devotional->image_path) }}" alt="{{ $devotional->image_alt }}" loading="lazy" width="720" height="480">
                        <span class="devotional-photo-hint"><i class="fa-solid fa-expand" aria-hidden="true"></i> Ver imagen completa</span>
                    </div>
                    <div class="devotional-copy"><p class="eyebrow"><i class="fa-solid fa-book-bible" aria-hidden="true"></i> Libro principal</p><p>{{ $devotional->main_book }}</p><h3>{{ $devotional->title }}</h3></div>
                </a>
            </article>
        @endforeach
    </div>
    </div>
</section>
<dialog id="devotional-image-preview" class="image-preview" aria-labelledby="image-preview-title">
    <div class="image-preview-heading"><h2 id="image-preview-title">Foto del devocional</h2><button class="image-preview-close" type="button" data-image-preview-close autofocus>Cerrar <i class="fa-solid fa-xmark" aria-hidden="true"></i></button></div>
    <img class="image-preview-photo" alt="">
</dialog>
@endif
