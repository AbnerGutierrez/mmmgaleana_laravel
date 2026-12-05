<p class="eyebrow">Mi espacio</p>
<a href="{{ route('user.dashboard') }}" @if(request()->routeIs('user.dashboard')) aria-current="page" @endif>Mi cuenta @include('partials.site-icon', ['icon' => 'user'])</a>
<a href="{{ route('user.profile.edit') }}" @if(request()->routeIs('user.profile.*')) aria-current="page" @endif>Perfil y contraseña @include('partials.site-icon', ['icon' => 'profile'])</a>
@if(auth()->user()->isAdmin())
    <p class="eyebrow">Comunidad local</p>
    <a href="{{ route('admin.announcements.index') }}" @if(request()->routeIs('admin.announcements.*')) aria-current="page" @endif>Anuncios locales <i class="fa-solid fa-bullhorn" aria-hidden="true"></i></a>
    <a href="{{ route('admin.devotionals.index') }}" @if(request()->routeIs('admin.devotionals.*')) aria-current="page" @endif>Devocionales <i class="fa-solid fa-book-bible" aria-hidden="true"></i></a>
    <p class="eyebrow">Administración del blog</p>
    <a href="{{ route('admin.dashboard') }}" @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif>Resumen del blog @include('partials.site-icon', ['icon' => 'chart'])</a>
    <a href="{{ route('admin.blogs.index') }}" @if(request()->routeIs('admin.blogs.*') && !request()->routeIs('admin.blogs.create')) aria-current="page" @endif>Artículos @include('partials.site-icon', ['icon' => 'news'])</a>
    <a href="{{ route('admin.blogs.create') }}" @if(request()->routeIs('admin.blogs.create')) aria-current="page" @endif>Crear artículo @include('partials.site-icon', ['icon' => 'plus'])</a>
@endif
@if(auth()->user()->isSuperAdmin())
    <p class="eyebrow">Gestión del sitio</p>
    <a href="{{ route('superadmin.dashboard') }}" @if(request()->routeIs('superadmin.dashboard')) aria-current="page" @endif>Resumen general @include('partials.site-icon', ['icon' => 'chart'])</a>
    <a href="{{ route('superadmin.users.index') }}" @if(request()->routeIs('superadmin.users.*')) aria-current="page" @endif>Usuarios y permisos @include('partials.site-icon', ['icon' => 'users'])</a>
    @foreach(App\Support\ChurchContent::definitions() as $kind => $definition)
        <a href="{{ route('superadmin.'.$kind.'.index') }}" @if(request()->routeIs('superadmin.'.$kind.'.*')) aria-current="page" @endif>{{ $definition[1] }} @include('partials.site-icon', ['icon' => match($kind) { 'iglesia' => 'church', 'lema' => 'file', 'secciones' => 'sections', 'pastores' => 'pastors', 'horarios' => 'calendar', default => 'file' }])</a>
    @endforeach
@endif
<form method="POST" action="{{ route('logout') }}">@csrf<button class="text-link" type="submit">Cerrar sesión <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i></button></form>
