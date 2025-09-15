<?php

namespace App\Livewire;

use Livewire\Component;

class ReportesComponent extends Component
{
    public function render()
    {
        return view('livewire.reportes-component');
    }
    public function registrarUsuario()
    {
        dd('Registrar Usuario');
    }
}