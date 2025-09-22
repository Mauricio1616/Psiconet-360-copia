<?php

namespace App\Livewire\Adm;

use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Spatie\Permission\Models\Role;

use Livewire\Component;

class EstudianteComponent extends Component
{
    public function render()
    {

        $usuarios = User::role('estudiante')->get();


        return view('livewire.admin.estudiante.index', compact('usuarios'))
            ->layout('layouts.admin')
            ->title('Lista de Estudiantes - Psiconet 360');
    }
}
