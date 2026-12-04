@extends('layouts.panel')
@section('title', 'Usuarios · MMM Galeana')
@section('panel')
<h1>Usuarios y permisos</h1><p>Las nuevas cuentas se crean desde el registro público.</p><div class="table-wrap"><table><thead><tr><th>Nombre y correo</th><th>Rol</th><th>Estado</th><th>Acciones</th></tr></thead><tbody>@foreach($users as $user)<tr><td>{{ $user->name }}<small>{{ $user->email }}</small></td><td>{{ $user->role->value }}</td><td>{{ $user->is_active ? 'Activo' : 'Suspendido' }} · {{ $user->hasVerifiedEmail() ? 'Verificado' : 'Sin verificar' }}</td><td><a href="{{ route('superadmin.users.show', $user) }}">Consultar <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a></td></tr>@endforeach</tbody></table></div>{{ $users->links() }}
@endsection
