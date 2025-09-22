<?php

namespace App\Livewire\Estudiante;

use Livewire\Component;

class AmigosComponent extends Component
{
    public function render()
    {
        return view('livewire.estudiante.amigos.index')
            ->layout('layouts.feed')
            ->title('Feed - Psiconet 360');
    }
}
