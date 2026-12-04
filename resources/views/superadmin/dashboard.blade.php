@extends('layouts.panel')
@section('title', 'Superadministración · MMM Galeana')
@section('panel')
<p class="eyebrow">SUPERADMINISTRACIÓN</p><h1>Nuestra iglesia, conectada.</h1><p>Administra el sitio y los accesos de tu equipo.</p>
<div class="dashboard-grid">
<a class="card dashboard-link" href="{{ route('superadmin.users.index') }}"><h2>{{ $users }} usuarios <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></h2><p>Revisa cuentas y asigna permisos.</p></a>
<a class="card dashboard-link" href="{{ route('superadmin.iglesia.index') }}"><h2>Información de la iglesia <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></h2><p>Actualiza los datos públicos de la congregación.</p></a>
<a class="card dashboard-link" href="{{ route('superadmin.lema.index') }}"><h2>Lema <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></h2><p>Edita el lema, su contenido y su imagen.</p></a>
</div>
@endsection
