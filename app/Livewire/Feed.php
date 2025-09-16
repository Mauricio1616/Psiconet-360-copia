<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Feed extends Component
{
    public function mount()
    {
        // Verificar que el usuario sea estudiante
        if (!Auth::user()->hasRole('estudiante')) {
            abort(403, 'Acceso denegado. Solo los estudiantes pueden acceder al feed.');
        }
    }

    public function render()
    {
        return view('livewire.estudiante.feed.index')
            ->layout('layouts.feed')
            ->title('Feed - Psiconet 360');
    }
}