@extends('layouts.panel')
@section('title', 'Superadministración · MMM Galeana')
@section('panel')
<p class="eyebrow">SUPERADMINISTRACIÓN</p><h1>Nuestra iglesia, conectada.</h1><p>Administra el sitio y los accesos de tu equipo.</p><div class="dashboard-grid"><a class="card dashboard-link" href="{{ route('superadmin.users.index') }}"><h2>{{ $users }} usuarios ↗</h2><p>Revisa cuentas y asigna permisos.</p></a><a class="card dashboard-link" href="{{ route('superadmin.iglesia.index') }}"><h2>Información de la iglesia ↗</h2><p>Actualiza los datos públicos de la congregación.</p></a></div>
@endsection
