@extends('layouts.panel')
@section('title', 'Acceso de usuario · MMM Galeana')
@section('panel')
<a class="text-link" href="{{ route('superadmin.users.index') }}">← Usuarios</a><h1>{{ $target->name }}</h1><p>{{ $target->email }}</p><p>Correo {{ $target->hasVerifiedEmail() ? 'verificado' : 'pendiente de verificar' }} · Registro: {{ $target->created_at->timezone('America/Mexico_City')->format('d/m/Y') }}</p>
@can('update', $target)<form class="card" method="POST" action="{{ route('superadmin.users.update', $target) }}">@csrf @method('PATCH')<label>Rol<select name="role">@foreach(App\Enums\Role::cases() as $role)<option value="{{ $role->value }}" @selected(old('role', $target->role->value) === $role->value)>{{ ucfirst($role->value) }}</option>@endforeach</select></label><label>Estado<select name="is_active"><option value="1" @selected(old('is_active', $target->is_active) == 1)>Activo</option><option value="0" @selected(old('is_active', $target->is_active) == 0)>Suspendido</option></select></label><button class="button" type="submit">Guardar permisos</button></form>@else<p class="notice">Tu propio rol y estado están protegidos.</p>@endcan
@endsection
