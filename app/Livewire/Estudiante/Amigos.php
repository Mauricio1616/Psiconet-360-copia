<?php

namespace App\Livewire\Estudiante;

use Livewire\Component;
use App\Models\User;

class Amigos extends Component
{
    public function render()
    {
        $usuarios = User::where('id', '!=', auth()->user()->id)->get();


        return view('livewire.estudiante.amigos.index', compact('usuarios'))
            ->layout('layouts.feed')
            ->title('Feed - Psiconet 360');
    }
}
