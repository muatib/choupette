<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class StrictSecurityHeaders
{
    /**
     * Handle an incoming request.
     *
     * @param Request $request
     * @param Closure $next
     * @return Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Protection contre les attaques XSS
        $response->header('X-XSS-Protection', '1; mode=block');

        // Empêcher le clickjacking
        $response->header('X-Frame-Options', 'SAMEORIGIN');

        // Désactiver le sniffing de type MIME
        $response->header('X-Content-Type-Options', 'nosniff');

        // Politique de sécurité de contenu
        $response->header('Content-Security-Policy', "default-src 'self'; script-src 'self' 'unsafe-inline' 'unsafe-eval'; style-src 'self' 'unsafe-inline'");

        // Référence stricte
        $response->header('Referrer-Policy', 'strict-origin-when-cross-origin');

        return $response;
    }
}
