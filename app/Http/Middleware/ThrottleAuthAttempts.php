<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Cache\RateLimiter;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ThrottleAuthAttempts
{
    protected $limiter;

    public function __construct(RateLimiter $limiter)
    {
        $this->limiter = $limiter;
    }

    public function handle(Request $request, Closure $next)
    {
        $key = Str::lower($request->input('email')).'|'.$request->ip();

        if ($this->limiter->tooManyAttempts($key, 5)) {
            $seconds = $this->limiter->availableIn($key);
            return back()->withErrors([
                'email' => "Trop de tentatives. Réessayez dans $seconds secondes.",
            ]);
        }

        $response = $next($request);

        if ($response->getStatusCode() === 422) {
            $this->limiter->hit($key, 60);
        }

        return $response;
    }
}
