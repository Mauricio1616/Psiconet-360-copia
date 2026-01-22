<?php

namespace App\Livewire\Public;

use Livewire\Component;
use App\Models\Memoria as MemoriaModel;

class Memoria extends Component
{
    public function render()
    {
        $memorias = MemoriaModel::where('estadoMemoria', 'publicado')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('livewire.public.memoria', compact('memorias'))
            ->layout('layouts.public', ['title' => 'Memorias']);
    }
}
