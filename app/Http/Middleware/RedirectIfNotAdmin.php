<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfNotAdmin
{
    public function handle(Request $request, Closure $next)
    {
        // Reemplaza 'admin' por el rol que corresponda
        if (! $request->user() || ! $request->user()->hasAnyRole(['administrador', 'administrativo'])) {
            // Redirige al feed con un mensaje
            return redirect()->route('feed')->with('error', 'No tienes permisos para acceder a esta página.gg');
        }

        return $next($request);
    }
}
