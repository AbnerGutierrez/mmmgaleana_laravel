@extends('layouts.panel')
@section('title', 'Anuncios locales · MMM Galeana')
@section('panel')
<div class="section-heading"><h1>Anuncios locales</h1><a class="button" href="{{ route('admin.announcements.create') }}"><i class="fa-solid fa-plus" aria-hidden="true"></i> Crear anuncio</a></div>
<p>Los anuncios activos aparecen en la página principal. Desactívalos cuando ya no estén vigentes.</p>
<div class="table-wrap"><table>
    <thead><tr><th>Anuncio</th><th>Estado</th><th>Acciones</th></tr></thead>
    <tbody>
    @forelse($announcements as $announcement)
        <tr>
            <td>{{ $announcement->title }}</td>
            <td><span class="badge">{{ $announcement->is_active ? 'Activo' : 'Inactivo' }}</span></td>
            <td><div class="actions">
                <a class="text-link" href="{{ route('admin.announcements.edit', $announcement) }}"><i class="fa-solid fa-pen" aria-hidden="true"></i> Editar</a>
                <form method="POST" action="{{ route('admin.announcements.status', $announcement) }}">@csrf @method('PATCH')<input type="hidden" name="is_active" value="{{ $announcement->is_active ? 0 : 1 }}"><button class="text-link" type="submit">{{ $announcement->is_active ? 'Desactivar' : 'Activar' }}<span class="sr-only"> {{ $announcement->title }}</span></button></form>
                <form method="POST" action="{{ route('admin.announcements.destroy', $announcement) }}" data-confirm="¿Eliminar este anuncio? Dejará de aparecer en la página principal.">@csrf @method('DELETE')<button class="text-link danger-text" type="submit"><i class="fa-solid fa-trash" aria-hidden="true"></i> Eliminar<span class="sr-only"> {{ $announcement->title }}</span></button></form>
            </div></td>
        </tr>
    @empty
        <tr><td colspan="3">Todavía no hay anuncios locales. Crea el primero para compartirlo con la comunidad.</td></tr>
    @endforelse
    </tbody>
</table></div>
<div class="pagination">{{ $announcements->links() }}</div>
@endsection
