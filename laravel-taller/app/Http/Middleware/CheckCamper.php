<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Camper;

class CheckCamper
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        // Ojo: el parámetro en apiResource es 'camper', no 'id'
        $id = $request->route('camper');

        if ($id && !Camper::find($id)) {
            return response()->json([
                'error' => 'Camper no encontrado'
            ], 404);
        }

        return $next($request);
    }
}
