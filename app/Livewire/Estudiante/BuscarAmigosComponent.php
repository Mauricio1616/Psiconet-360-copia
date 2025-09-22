<?php

namespace App\Livewire\Estudiante;

use Livewire\Component;

class BuscarAmigosComponent extends Component
{
    public function render()
    {
        return view('livewire.estudiante.buscarAmigos.index')
            ->layout('layouts.feed')
            ->title('Feed - Psiconet 360');
    }
}
