<?php

namespace App\Livewire\Estudiante;

use Livewire\Component;
use App\Models\Boletin as modelBoletin;
use Livewire\WithPagination;

class Boletin extends Component
{
    use WithPagination;

    public $search = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $boletines = modelBoletin::where('estadoBoletin', 'publicado')
            ->where(function ($query) {
                $query->where('tituloBoletin', 'like', '%' . $this->search . '%')
                    ->orWhere('autorBoletin', 'like', '%' . $this->search . '%')
                    ->orWhere('descripcionBoletin', 'like', '%' . $this->search . '%');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('livewire.estudiante.boletin.index', compact('boletines'))
            ->layout('layouts.feed')
            ->title('Boletines - Psiconet 360');
    }
}
