<div class="editor-grid">
    <label>Contenido en Markdown <textarea name="body" rows="18" required maxlength="100000" wire:model.live.debounce.600ms="body">{{ $body }}</textarea></label>
    <section aria-label="Vista previa"><p class="eyebrow">Vista previa</p><div class="prose preview">{!! $html !!}</div></section>
</div>
