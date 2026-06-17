<?php

namespace App\Livewire\Public\BolsaTrabajo;

use Livewire\Component;
use App\Models\BolsaTrabajo;

class Show extends Component
{
    public $oferta;

    public function mount($uuid)
    {
        $this->oferta = BolsaTrabajo::where('uuid', $uuid)->firstOrFail();
        
        // Si está eliminada o no está activa, podría mostrar un error 404
        if ($this->oferta->trashed() || $this->oferta->estadoTrabajo !== 'Activa') {
            abort(404, 'Esta oferta de trabajo ya no está disponible.');
        }
    }

    public function render()
    {
        return view('livewire.public.bolsa-trabajo.show')
            ->layout('layouts.app') // O el layout público correspondiente
            ->title($this->oferta->cargoTrabajo . ' - Bolsa de Trabajo');
    }
}
