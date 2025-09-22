<?php

namespace App\Livewire\Estudiante;
use Illuminate\Support\Facades\Auth;

use Livewire\Component;

class FeedComponent extends Component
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
