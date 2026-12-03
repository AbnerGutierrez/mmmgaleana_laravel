<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\ResetUserPassword;
use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Laravel\Fortify\Fortify;

class FortifyServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Fortify::createUsersUsing(CreateNewUser::class);
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);
        Fortify::loginView(fn () => view('auth.form', ['screen' => 'login']));
        Fortify::registerView(fn () => view('auth.form', ['screen' => 'register']));
        Fortify::requestPasswordResetLinkView(fn () => view('auth.form', ['screen' => 'forgot-password']));
        Fortify::resetPasswordView(fn (Request $request) => view('auth.form', ['screen' => 'reset-password', 'request' => $request]));
        Fortify::verifyEmailView(fn () => view('auth.verify-email'));
        Fortify::confirmPasswordView(fn () => view('auth.confirm-password'));
        Fortify::authenticateUsing(function (Request $request) {
            $user = User::where('email', mb_strtolower(trim($request->input('email', ''))))->first();

            return $user && $user->is_active && Hash::check($request->input('password', ''), $user->password) ? $user : null;
        });
        RateLimiter::for('login', fn (Request $request) => Limit::perMinute(5)->by(mb_strtolower(is_string($request->input('email')) ? $request->input('email') : '').'|'.$request->ip()));
    }
}
