<?php

namespace App\Livewire\Estudiante;

use Livewire\Component;
use App\Models\Memoria as modelMemoria;
use Livewire\WithPagination;

class Memoria extends Component
{
    use WithPagination;

    public $search = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $memorias = modelMemoria::where('estadoMemoria', 'publicado')
            ->where(function ($query) {
                $query->where('tituloMemoria', 'like', '%' . $this->search . '%')
                    ->orWhere('autorMemoria', 'like', '%' . $this->search . '%')
                    ->orWhere('descripcionMemoria', 'like', '%' . $this->search . '%');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('livewire.estudiante.memoria.index', compact('memorias'))
            ->layout('layouts.feed')
            ->title('Memorias - Psiconet 360');
    }
}