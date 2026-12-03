<?php

namespace App\Providers;

use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\EnsureUserIsAdmin;
use App\Http\Middleware\EnsureUserIsSuperAdmin;
use App\Models\ChurchProfile;
use App\Models\LandingSection;
use App\Models\Pastor;
use App\Models\ServiceSchedule;
use App\Policies\ChurchContentPolicy;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        foreach ([ChurchProfile::class, LandingSection::class, Pastor::class, ServiceSchedule::class] as $model) {
            Gate::policy($model, ChurchContentPolicy::class);
        }
        RateLimiter::for('auth-forms', function (Request $request) {
            return $request->isMethod('post') && $request->is('register', 'forgot-password', 'reset-password')
                ? Limit::perMinute(5)->by($request->ip())
                : Limit::none();
        });
        Livewire::addPersistentMiddleware([
            EnsureUserIsActive::class,
            EnsureUserIsAdmin::class,
            EnsureUserIsSuperAdmin::class,
        ]);
        View::composer('layouts.app', function ($view) {
            $view->with('church', ChurchProfile::find(1));
        });
    }
}
