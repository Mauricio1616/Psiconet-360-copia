<?php

namespace App\Livewire\Estudiante;

use Livewire\Component;

use App\Models\RevistaCientifica as modelRevista;
use Livewire\WithPagination;

class RevistaCientifica extends Component
{
    use WithPagination;

    public $search = '';
    public $selectedRevista = null;
    public $showModal = false;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function openModal($id)
    {
        $this->selectedRevista = modelRevista::find($id);
        if ($this->selectedRevista) {
            $this->showModal = true;
        }
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->selectedRevista = null;
    }

    public function render()
    {
        $revistas = modelRevista::where('estadoRevista', 'publicado')
            ->where(function ($query) {
                $query->where('tituloRevista', 'like', '%' . $this->search . '%')
                    ->orWhere('autorRevista', 'like', '%' . $this->search . '%')
                    ->orWhere('descripcionRevista', 'like', '%' . $this->search . '%');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('livewire.estudiante.revista.index', compact('revistas'))
            ->layout('layouts.feed')
            ->title('Revistas Científicas - Psiconet 360');
    }
}
