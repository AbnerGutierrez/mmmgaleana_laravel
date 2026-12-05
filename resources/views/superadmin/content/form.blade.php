@extends('layouts.panel')
@section('title', $title.' · MMM Galeana')
@section('panel')
<a class="text-link" href="{{ route('superadmin.'.$kind.'.index') }}"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> {{ $title }}</a><h1>{{ $item->exists ? 'Editar' : 'Agregar' }} contenido</h1>
<form class="card" method="POST" enctype="multipart/form-data" action="{{ $item->exists ? route('superadmin.'.$kind.'.update', $item->id) : route('superadmin.'.$kind.'.store') }}">@csrf @if($item->exists) @method('PUT') @endif
@foreach($fields as $name => [$label, $type])
    @php($value = old($name, $item->$name))
    @if($type === 'checkbox')<input type="hidden" name="{{ $name }}" value="0"><label class="check"><input type="checkbox" name="{{ $name }}" value="1" @checked($value ?? true)>{{ $label }}</label>
    @elseif($type === 'textarea')<label>{{ $label }}<textarea name="{{ $name }}" rows="5" required maxlength="10000">{{ $value }}</textarea></label>
    @elseif($type === 'day')<label>{{ $label }}<select name="{{ $name }}">@foreach(['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'] as $day)<option @selected($value === $day)>{{ $day }}</option>@endforeach</select></label>
    @elseif($type === 'file')@if($item->image_path)<img class="form-image" src="{{ Storage::disk('public')->url($item->image_path) }}" alt="{{ $item->image_alt }}">@endif<label>{{ $label }} (JPEG, PNG o WebP, máximo 5 MB)<input type="file" name="{{ $name }}" accept="image/jpeg,image/png,image/webp"></label>
    @else<label>{{ $label }}<input type="{{ $type }}" name="{{ $name }}" value="{{ $type === 'time' ? substr($value ?? '', 0, 5) : ($value ?? ($type === 'number' ? 0 : '')) }}" @if($type === 'number') min="0" max="10000" @elseif($type !== 'time') maxlength="255" @endif @required(!in_array($type, ['url']) && $name !== 'image_alt')></label>
    @endif
@endforeach
<button class="button" type="submit">Guardar contenido</button></form>
@endsection
