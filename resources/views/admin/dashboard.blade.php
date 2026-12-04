@extends('layouts.panel')
@section('title', 'Administración · MMM Galeana')
@section('panel')
<p class="eyebrow">ADMINISTRACIÓN</p><h1>El blog de la iglesia</h1><p>Comparte enseñanzas y reflexiones con la comunidad.</p><div class="dashboard-grid"><div class="card statistic"><strong>{{ $published }}</strong><span>Artículos publicados</span></div><div class="card statistic"><strong>{{ $drafts }}</strong><span>Borradores</span></div></div><a class="button" href="{{ route('admin.blogs.create') }}">Crear un artículo <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
@endsection
