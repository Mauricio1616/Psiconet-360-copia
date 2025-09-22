<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class LoginResponse implements LoginResponseContract
{
    public function toResponse($request)
    {
        $user = $request->user();

        if ($user->hasRole('administrador')) {
            $home = route('admin.panel'); // Ruta del panel admin
        } elseif ($user->hasRole('estudiante')) {
            $home = route('estudiante.feed'); // Ruta del feed estudiante
        } else {
            $home = 'estudiante.feed'; // fallback
        }

        return redirect()->intended($home);
    }
}
