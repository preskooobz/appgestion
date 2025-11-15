<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

class RateLimitAuth
{
    public function handle(Request $request, Closure $next)
    {
        $key = $request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            return response()->json([
                'error' => "Trop de tentatives. Réessayez dans {$seconds} secondes."
            ], 429);
        }

        RateLimiter::hit($key, 60);

        return $next($request);
    }
}
