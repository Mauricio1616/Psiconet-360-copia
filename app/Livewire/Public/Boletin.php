<?php

namespace App\Livewire\Public;

use Livewire\Component;
use App\Models\Boletin as BoletinModel;

class Boletin extends Component
{
    public function render()
    {
        $boletines = BoletinModel::where('estadoBoletin', 'publicado')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('livewire.public.boletin', compact('boletines'))
            ->layout('layouts.public', ['title' => 'Boletines']);
    }
}
