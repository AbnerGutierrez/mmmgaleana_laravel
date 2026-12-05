@extends('layouts.panel')
@section('title', ($announcement->exists ? 'Editar anuncio' : 'Crear anuncio').' · MMM Galeana')
@section('panel')
<a class="text-link" href="{{ route('admin.announcements.index') }}"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Anuncios locales</a>
<h1>{{ $announcement->exists ? 'Editar anuncio' : 'Crear anuncio' }}</h1>
<form class="card" method="POST" enctype="multipart/form-data" action="{{ $announcement->exists ? route('admin.announcements.update', $announcement) : route('admin.announcements.store') }}">
    @csrf @if($announcement->exists) @method('PUT') @endif
    <label>Título<input name="title" value="{{ old('title', $announcement->title) }}" required maxlength="255"></label>
    <label>Información del anuncio<textarea name="body" rows="7" required maxlength="10000">{{ old('body', $announcement->body) }}</textarea></label>
    @if($announcement->image_path)<img class="form-image" src="{{ Storage::disk('public')->url($announcement->image_path) }}" alt="{{ $announcement->image_alt }}">@endif
    <label>Imagen opcional (JPEG, PNG o WebP, máximo 5 MB)<input type="file" name="image" accept="image/jpeg,image/png,image/webp"></label>
    <label>Descripción de la imagen<input name="image_alt" value="{{ old('image_alt', $announcement->image_alt) }}" maxlength="255"></label>
    <input type="hidden" name="is_active" value="0">
    <label class="check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $announcement->is_active))>Activo: mostrar en la página principal</label>
    <p class="help">Puedes guardar el anuncio como inactivo y activarlo después desde el listado.</p>
    <button class="button" type="submit"><i class="fa-solid fa-floppy-disk" aria-hidden="true"></i> Guardar anuncio</button>
</form>
@endsection
