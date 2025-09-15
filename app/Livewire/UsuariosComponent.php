<?php

namespace App\Livewire;

use Livewire\Component;

class UsuariosComponent extends Component
{
    public function render()
    {
        return view('livewire.usuarios-component');
    }

    public function registrarUsuario()
    {
        dd('Registrar Usuario2');
    }
}
