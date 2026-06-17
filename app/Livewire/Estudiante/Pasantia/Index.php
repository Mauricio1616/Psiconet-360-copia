<?php

namespace App\Livewire\Estudiante\Pasantia;

use Livewire\Component;
use App\Models\Pasantia;

class Index extends Component
{
    public $searchEmpresa = '';
    public $searchCargo = '';
    public $searchUbicacion = '';
    public $searchHorario = '';
    
    public $showModal = false;
    public $selectedPasantia = null;

    public function verDetalles($id)
    {
        $this->selectedPasantia = Pasantia::findOrFail($id);
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->selectedPasantia = null;
    }

    public function render()
    {
        $query = Pasantia::where('estadoPasantia', 'Activa');

        if ($this->searchEmpresa) {
            $query->where('empresaPasantia', 'like', '%' . $this->searchEmpresa . '%');
        }
        if ($this->searchCargo) {
            $query->where('cargoPasantia', 'like', '%' . $this->searchCargo . '%');
        }
        if ($this->searchUbicacion) {
            $query->where('ubicacionPasantia', 'like', '%' . $this->searchUbicacion . '%');
        }
        if ($this->searchHorario) {
            $query->where('horarioPasantia', 'like', '%' . $this->searchHorario . '%');
        }

        $pasantiasList = $query->orderBy('fechaPublicacion', 'desc')->get();

        return view('livewire.estudiante.pasantia.index', compact('pasantiasList'))
            ->layout('layouts.feed') // Cambiado de layouts.app a layouts.feed
            ->title('Pasantías Disponibles');
    }
}
