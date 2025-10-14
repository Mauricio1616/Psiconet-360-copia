<?php

namespace App\Livewire\Estudiante;

use Livewire\Component;

class Herramienta extends Component
{
    public function render()
    {
        return view('livewire.estudiante.herramienta.index')
          ->layout('layouts.feed')
            ->title('Herramienta - Psiconet 360');
    }
}
