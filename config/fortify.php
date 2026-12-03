<?php

use App\Http\Middleware\NormalizeEmail;
use Laravel\Fortify\Features;

return [
    'guard' => 'web', 'passwords' => 'users', 'username' => 'email', 'email' => 'email',
    'lowercase_usernames' => false, 'home' => '/cuenta', 'prefix' => '', 'domain' => null,
    'middleware' => ['web', 'throttle:auth-forms', NormalizeEmail::class], 'limiters' => ['login' => 'login'], 'views' => true,
    'features' => [Features::registration(), Features::resetPasswords(), Features::emailVerification()],
];
