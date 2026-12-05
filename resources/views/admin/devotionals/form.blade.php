@extends('layouts.panel')
@section('title', ($devotional->exists ? 'Editar devocional' : 'Crear devocional').' · MMM Galeana')
@section('panel')
<a class="text-link" href="{{ route('admin.devotionals.index') }}"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Devocionales</a>
<h1>{{ $devotional->exists ? 'Editar devocional' : 'Crear devocional' }}</h1>
<form class="card" method="POST" enctype="multipart/form-data" action="{{ $devotional->exists ? route('admin.devotionals.update', $devotional) : route('admin.devotionals.store') }}">
    @csrf @if($devotional->exists) @method('PUT') @endif
    <label>Título<input name="title" value="{{ old('title', $devotional->title) }}" required maxlength="255"></label>
    <label>Libro principal<input name="main_book" value="{{ old('main_book', $devotional->main_book) }}" required maxlength="255" placeholder="Por ejemplo: Salmos 23"></label>
    @if($devotional->image_path)<img class="form-image" src="{{ Storage::disk('public')->url($devotional->image_path) }}" alt="{{ $devotional->image_alt }}">@endif
    <label>Foto (JPEG, PNG o WebP, máximo 5 MB)<input type="file" name="image" accept="image/jpeg,image/png,image/webp" @required(!$devotional->image_path)></label>
    @if($devotional->image_path)<p class="help">Puedes elegir otra foto para reemplazar la actual.</p>@endif
    <label>Descripción de la foto<input name="image_alt" value="{{ old('image_alt', $devotional->image_alt) }}" required maxlength="255"></label>
    <input type="hidden" name="is_active" value="0">
    <label class="check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $devotional->is_active))>Activo: mostrar en la página principal</label>
    <p class="help">Puedes guardar el devocional como inactivo y activarlo después desde el listado.</p>
    <button class="button" type="submit"><i class="fa-solid fa-floppy-disk" aria-hidden="true"></i> Guardar devocional</button>
</form>
@endsection
