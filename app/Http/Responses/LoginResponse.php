<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class LoginResponse implements LoginResponseContract
{
    public function toResponse($request)
    {
        $user = $request->user();

        $home = match (true) {
            $user->hasRole('administrador') => route('admin.panel'),
            $user->hasRole('administrativo') => route('admin.panel'),
            $user->hasRole('editor') => route('admin.panel'),
            $user->hasRole('documentalista') => route('admin.panel'),
            $user->hasRole('docente')       => route('estudiante.feed'),
            $user->hasRole('estudiante')    => route('estudiante.feed'),
            default                         => route('estudiante.feed'),
        };

        return redirect()->intended($home);
    }
}
