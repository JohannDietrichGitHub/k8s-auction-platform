<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ExtractTokenFromCookie
{
    public function handle(Request $request, Closure $next)
    {
        // Lire le token depuis les cookies
        $token = $request->cookie('auth_token');

        if ($token) {
            // Ajouter le token au header Authorization pour que JWTAuth le lise
            $request->headers->set('Authorization', 'Bearer ' . $token);
        }

        return $next($request);
    }
}
