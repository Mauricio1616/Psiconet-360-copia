<?php

namespace App\Livewire\Estudiante;

use Livewire\Component;

class Biblioteca extends Component
{
    public function render()
    {
        return view('livewire.estudiante.biblioteca.index')
         ->layout('layouts.feed')
            ->title('Biblioteca - Psiconet 360');
    }
}
