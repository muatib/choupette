<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     *
     * @param Request $request
     * @return string|null
     */
    protected function redirectTo(Request $request): ?string
    {
        // Redirige les utilisateurs non authentifiés vers la page de login
        // Si la requête attend du JSON (API), retourne null
        return $request->expectsJson() ? null : route('login');
    }
}
