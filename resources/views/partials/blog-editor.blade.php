<div class="blog-editor" data-blog-editor>
    <label for="blog-body">Contenido</label>
    <p class="help" id="blog-editor-help">Selecciona un texto para darle formato o elige un estilo antes de escribir.</p>
    <div class="blog-editor-controls" role="group" aria-label="Formato del contenido" hidden>
        <label class="sr-only" for="blog-block-style">Estilo del texto</label>
        <select id="blog-block-style" data-editor-block aria-label="Estilo del texto">
            <option value="paragraph">Texto normal</option>
            <option value="1">Título principal</option>
            <option value="2">Título</option>
            <option value="3">Subtítulo</option>
            <option value="4">Encabezado pequeño</option>
            <option value="5">Encabezado 5</option>
            <option value="6">Encabezado 6</option>
        </select>
        <button type="button" data-editor-action="bold" aria-label="Negrita" title="Negrita (Ctrl+B)" aria-pressed="false"><strong>N</strong></button>
        <button type="button" data-editor-action="italic" aria-label="Cursiva" title="Cursiva (Ctrl+I)" aria-pressed="false"><em>C</em></button>
        <button type="button" data-editor-action="highlight" aria-label="Resaltar palabras" title="Resaltar palabras" aria-pressed="false"><mark>Resaltar</mark></button>
        <button type="button" data-editor-action="bulletList" aria-pressed="false">Lista</button>
        <button type="button" data-editor-action="orderedList" aria-pressed="false">1. Lista</button>
        <button type="button" data-editor-action="blockquote" aria-pressed="false">Cita</button>
        <button type="button" data-editor-action="clear">Quitar formato</button>
        <button type="button" data-editor-action="undo" aria-label="Deshacer"><i class="fa-solid fa-rotate-left" aria-hidden="true"></i></button>
        <button type="button" data-editor-action="redo" aria-label="Rehacer"><i class="fa-solid fa-rotate-right" aria-hidden="true"></i></button>
    </div>
    <textarea id="blog-body" name="body" rows="18" required maxlength="100000" aria-describedby="blog-editor-help">{{ old('body', $post->body ?? '') }}</textarea>
    <div class="blog-editor-surface prose" data-editor-surface hidden></div>
    <p class="error" data-editor-error role="alert" hidden></p>
</div>
