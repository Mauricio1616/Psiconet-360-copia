<?php

namespace App\Livewire\Estudiante;

use Livewire\Component;

class ConsultasComponent extends Component
{
    public function render()
    {
        return view('livewire.estudiante.consultas.index')
            ->layout('layouts.feed')
            ->title('Feed - Psiconet 360');
    }
}
