@if($announcements->isNotEmpty())
<section id="anuncios" class="local-announcements" aria-labelledby="announcements-heading">
    <div class="container">
        <div class="announcements-heading"><span class="announcements-mark"><i class="fa-solid fa-bullhorn" aria-hidden="true"></i></span><div><p class="eyebrow">EN NUESTRA COMUNIDAD</p><h2 id="announcements-heading">Anuncios locales</h2></div></div>
        <div class="announcements-grid">
            @foreach($announcements as $announcement)
                <article class="announcement-card">
                    @if($announcement->image_path)<img class="announcement-image" src="{{ Storage::disk('public')->url($announcement->image_path) }}" alt="{{ $announcement->image_alt }}" loading="lazy">@endif
                    <div class="announcement-copy"><span class="announcement-label"><i class="fa-solid fa-circle-info" aria-hidden="true"></i> Para nuestra comunidad</span><h3>{{ $announcement->title }}</h3><p>{{ $announcement->body }}</p></div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif
