<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $user = Auth::user();

        // Administradores y administrativos pasan directo
        if ($user->hasAnyRole(['administrador', 'administrativo','editor', 'documentalista'])) {
            return $next($request);
        }

        // Estudiantes y docentes van al feed con mensaje de bienvenida
        if ($user->hasAnyRole(['estudiante', 'docente'])) {
            return redirect()->route('estudiante.feed')
                ->with('success', '¡Bienvenido a Psiconet✅.');
        }

        // Cualquier otro rol no permitido
        abort(403, 'Acceso denegado.');
    }
}
