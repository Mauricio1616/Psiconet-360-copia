<?php

namespace App\Livewire\Adm;

use Livewire\Component;

class ConsultasComponent extends Component
{
    public function render()
    {
         return view('livewire.admin.consultas.index')
            ->layout('layouts.admin')
            ->title('Lista de Consultas - Psiconet 360');
    }
}
