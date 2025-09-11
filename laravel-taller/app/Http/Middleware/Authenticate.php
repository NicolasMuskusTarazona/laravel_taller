<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo($request)
    {
        // Para APIs, retornamos error 401 en vez de redirigir
        if ($request->expectsJson()) {
            abort(401, 'Unauthorized');
        }
    }
    
}
