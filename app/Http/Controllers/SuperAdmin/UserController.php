<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\UserAccessRequest;
use App\Models\ChurchProfile;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    public function index()
    {
        Gate::authorize('viewAny', User::class);

        return view('superadmin.users.index', ['users' => User::orderBy('name')->paginate(20)]);
    }

    public function show(User $usuario)
    {
        Gate::authorize('view', $usuario);

        return view('superadmin.users.show', ['target' => $usuario]);
    }

    public function update(UserAccessRequest $request, User $usuario)
    {
        DB::transaction(function () use ($request, $usuario) {
            // A shared row serializes role changes on MySQL; SQLite serializes writes.
            ChurchProfile::whereKey(1)->lockForUpdate()->firstOrFail();
            $actor = User::whereKey($request->user()->id)->lockForUpdate()->firstOrFail();
            abort_unless($actor->isSuperAdmin() && ! $actor->is($usuario), 403);
            $target = User::whereKey($usuario->id)->lockForUpdate()->firstOrFail();
            if ($target->isSuperAdmin() && ($request->validated('role') !== Role::SuperAdmin->value || ! $request->boolean('is_active')) &&
                User::where('role', Role::SuperAdmin->value)->where('is_active', true)->count() <= 1) {
                throw ValidationException::withMessages(['role' => 'Debe quedar un superadministrador activo.']);
            }
            $target->forceFill($request->validated())->save();
        }, 3);

        return back()->with('status', 'Acceso del usuario actualizado.');
    }
}
