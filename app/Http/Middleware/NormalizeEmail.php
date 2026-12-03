<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class NormalizeEmail
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->has('email')) {
            $request->validate(['email' => ['nullable', 'string']]);
            if (is_string($request->input('email'))) {
                $request->merge(['email' => mb_strtolower(trim($request->input('email')))]);
            }
        }

        return $next($request);
    }
}
