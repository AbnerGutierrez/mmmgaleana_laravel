@extends('layouts.panel')
@section('title', $title.' · MMM Galeana')
@section('panel')
<div class="section-heading"><h1>{{ $title }}</h1>@if(in_array($kind, ['pastores', 'horarios']))<a class="button" href="{{ route('superadmin.'.$kind.'.create') }}">Agregar <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>@endif</div>
<div class="table-wrap"><table><thead><tr><th>Contenido</th><th>Acciones</th></tr></thead><tbody>@forelse($items as $item)<tr><td>{{ $item->name ?? $item->title ?? ($item->day.' · '.substr($item->starts_at, 0, 5)) }}</td><td><a href="{{ route('superadmin.'.$kind.'.edit', $item->id) }}">Editar <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>@if(in_array($kind, ['pastores', 'horarios']))<form method="POST" action="{{ route('superadmin.'.$kind.'.destroy', $item->id) }}" data-confirm="¿Eliminar este elemento de la página?">@csrf @method('DELETE')<button class="text-link danger-text" type="submit">Eliminar</button></form>@endif</td></tr>@empty<tr><td colspan="2">No hay elementos.</td></tr>@endforelse</tbody></table></div>
@endsection
