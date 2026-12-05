<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\SuperAdmin;
use App\Http\Controllers\User;
use Illuminate\Support\Facades\Route;

Route::name('public.')->group(function () {
    Route::get('/', HomeController::class)->name('home');
    Route::get('/nosotros/pastores', [AboutController::class, 'pastors'])->name('pastors');
    Route::get('/nosotros/{section}', [AboutController::class, 'show'])->whereIn('section', ['concilio', 'fundadores'])->name('about.show');
    Route::get('/blogs', [BlogController::class, 'index'])->name('blogs.index');
    Route::get('/blogs/{slug}', [BlogController::class, 'show'])->name('blogs.show');
    Route::post('/contacto', ContactController::class)->middleware('throttle:3,1')->name('contact');
    Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
    Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');
});
Route::middleware(['auth', 'active', 'verified'])->group(function () {
    Route::prefix('cuenta')->name('user.')->group(function () {
        Route::get('/', User\DashboardController::class)->name('dashboard');
        Route::get('/perfil', [User\ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/perfil', [User\ProfileController::class, 'update'])->name('profile.update');
        Route::put('/password', [User\PasswordController::class, 'update'])->middleware('throttle:5,1')->name('password.update');
    });
    Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
        Route::get('/', Admin\DashboardController::class)->name('dashboard');
        Route::resource('devocionales', Admin\DevotionalController::class)->except('show')->parameters(['devocionales' => 'devotional'])->names('devotionals');
        Route::patch('/devocionales/{devotional}/estado', [Admin\DevotionalController::class, 'status'])->name('devotionals.status');
        Route::resource('anuncios', Admin\AnnouncementController::class)->except('show')->parameters(['anuncios' => 'announcement'])->names('announcements');
        Route::patch('/anuncios/{announcement}/estado', [Admin\AnnouncementController::class, 'status'])->name('announcements.status');
        Route::resource('blogs', Admin\BlogController::class)->except('show');
        Route::post('/blogs/{blog}/publicar', [Admin\BlogPublicationController::class, 'store'])->name('blogs.publish');
        Route::post('/blogs/{blog}/retirar', [Admin\BlogPublicationController::class, 'destroy'])->name('blogs.unpublish');
    });
    Route::prefix('superadmin')->name('superadmin.')->middleware('superadmin')->group(function () {
        Route::get('/', SuperAdmin\DashboardController::class)->name('dashboard');
        Route::get('/usuarios', [SuperAdmin\UserController::class, 'index'])->name('users.index');
        Route::get('/usuarios/{usuario}', [SuperAdmin\UserController::class, 'show'])->name('users.show');
        Route::patch('/usuarios/{usuario}', [SuperAdmin\UserController::class, 'update'])->name('users.update');
        foreach ([
            'iglesia' => SuperAdmin\ChurchProfileController::class,
            'lema' => SuperAdmin\MottoController::class,
            'secciones' => SuperAdmin\LandingSectionController::class,
            'pastores' => SuperAdmin\PastorController::class,
            'horarios' => SuperAdmin\ServiceScheduleController::class,
        ] as $uri => $controller) {
            Route::get('/'.$uri, [$controller, 'index'])->name($uri.'.index');
            if (in_array($uri, ['pastores', 'horarios'])) {
                Route::get('/'.$uri.'/crear', [$controller, 'create'])->name($uri.'.create');
                Route::post('/'.$uri, [$controller, 'store'])->name($uri.'.store');
                Route::delete('/'.$uri.'/{id}', [$controller, 'destroy'])->whereNumber('id')->name($uri.'.destroy');
            }
            Route::get('/'.$uri.'/{id}/editar', [$controller, 'edit'])->whereNumber('id')->name($uri.'.edit');
            Route::put('/'.$uri.'/{id}', [$controller, 'update'])->whereNumber('id')->name($uri.'.update');
        }
    });
});
