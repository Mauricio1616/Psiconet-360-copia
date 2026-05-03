<?php

namespace App\Livewire\Institucion;

use Livewire\Component;
use App\Models\Institucion;

class Index extends Component
{
    public function render()
    {
        $instituciones = Institucion::latest()->paginate(12);
        
        return view('livewire.institucion.index', [
            'instituciones' => $instituciones,
        ])->layout('layouts.feed');
    }
}
