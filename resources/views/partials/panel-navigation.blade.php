<p class="eyebrow">Mi espacio</p>
<a href="{{ route('user.dashboard') }}" @if(request()->routeIs('user.dashboard')) aria-current="page" @endif>Mi cuenta</a>
<a href="{{ route('user.profile.edit') }}" @if(request()->routeIs('user.profile.*')) aria-current="page" @endif>Perfil y contraseña</a>
@if(auth()->user()->isAdmin())
    <p class="eyebrow">Administración del blog</p>
    <a href="{{ route('admin.dashboard') }}" @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif>Resumen del blog</a>
    <a href="{{ route('admin.blogs.index') }}" @if(request()->routeIs('admin.blogs.*') && !request()->routeIs('admin.blogs.create')) aria-current="page" @endif>Artículos</a>
    <a href="{{ route('admin.blogs.create') }}" @if(request()->routeIs('admin.blogs.create')) aria-current="page" @endif>Crear artículo <span aria-hidden="true">＋</span></a>
@endif
@if(auth()->user()->isSuperAdmin())
    <p class="eyebrow">Gestión del sitio</p>
    <a href="{{ route('superadmin.dashboard') }}" @if(request()->routeIs('superadmin.dashboard')) aria-current="page" @endif>Resumen general</a>
    <a href="{{ route('superadmin.users.index') }}" @if(request()->routeIs('superadmin.users.*')) aria-current="page" @endif>Usuarios y permisos</a>
    @foreach(App\Support\ChurchContent::definitions() as $kind => $definition)
        <a href="{{ route('superadmin.'.$kind.'.index') }}" @if(request()->routeIs('superadmin.'.$kind.'.*')) aria-current="page" @endif>{{ $definition[1] }}</a>
    @endforeach
@endif
<form method="POST" action="{{ route('logout') }}">@csrf<button class="text-link" type="submit">Cerrar sesión ↗</button></form>
