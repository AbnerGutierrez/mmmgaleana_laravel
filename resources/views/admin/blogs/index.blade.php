@extends('layouts.panel')
@section('title', 'Artículos · MMM Galeana')
@section('panel')
<div class="section-heading"><h1>Artículos</h1><a class="button" href="{{ route('admin.blogs.create') }}">Nuevo artículo <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a></div><div class="table-wrap"><table><thead><tr><th>Título</th><th>Autor</th><th>Estado</th><th>Acciones</th></tr></thead><tbody>@forelse($posts as $post)<tr><td>{{ $post->title }}</td><td>{{ $post->author->name }}</td><td><span class="badge">{{ $post->status->value }}</span></td><td><a href="{{ route('admin.blogs.edit', $post) }}">Editar <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a></td></tr>@empty<tr><td colspan="4">Todavía no hay artículos. Crea el primero para comenzar.</td></tr>@endforelse</tbody></table></div><div class="pagination">{{ $posts->links() }}</div>
@endsection
