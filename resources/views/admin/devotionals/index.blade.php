@extends('layouts.panel')
@section('title', 'Devocionales · MMM Galeana')
@section('panel')
<div class="section-heading"><h1>Devocionales</h1><a class="button" href="{{ route('admin.devotionals.create') }}"><i class="fa-solid fa-plus" aria-hidden="true"></i> Crear devocional</a></div>
<p>Los devocionales activos aparecen debajo del lema en la página principal. Desactívalos cuando ya no estén vigentes.</p>
<div class="table-wrap"><table>
    <thead><tr><th>Devocional</th><th>Libro principal</th><th>Estado</th><th>Acciones</th></tr></thead>
    <tbody>
    @forelse($devotionals as $devotional)
        <tr>
            <td>{{ $devotional->title }}</td>
            <td>{{ $devotional->main_book }}</td>
            <td><span class="badge">{{ $devotional->is_active ? 'Activo' : 'Inactivo' }}</span></td>
            <td><div class="actions">
                <a class="text-link" href="{{ route('admin.devotionals.edit', $devotional) }}"><i class="fa-solid fa-pen" aria-hidden="true"></i> Editar</a>
                <form method="POST" action="{{ route('admin.devotionals.status', $devotional) }}">@csrf @method('PATCH')<input type="hidden" name="is_active" value="{{ $devotional->is_active ? 0 : 1 }}"><button class="text-link" type="submit">{{ $devotional->is_active ? 'Desactivar' : 'Activar' }}<span class="sr-only"> {{ $devotional->title }}</span></button></form>
                <form method="POST" action="{{ route('admin.devotionals.destroy', $devotional) }}" data-confirm="¿Eliminar este devocional? Dejará de aparecer en la página principal.">@csrf @method('DELETE')<button class="text-link danger-text" type="submit"><i class="fa-solid fa-trash" aria-hidden="true"></i> Eliminar<span class="sr-only"> {{ $devotional->title }}</span></button></form>
            </div></td>
        </tr>
    @empty
        <tr><td colspan="4">Todavía no hay devocionales. Crea el primero para compartirlo con la comunidad.</td></tr>
    @endforelse
    </tbody>
</table></div>
<div class="pagination">{{ $devotionals->links() }}</div>
@endsection
