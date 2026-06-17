<?php

namespace App\Livewire\Adm\BolsaTrabajo;

use Livewire\Component;
use App\Models\BolsaTrabajo;
use App\Models\Postulacion;
use Illuminate\Support\Facades\Storage;

class Postulantes extends Component
{
    public $oferta;
    public $estadoFilter = '';

    public function mount($ofertaId)
    {
        $this->oferta = BolsaTrabajo::findOrFail($ofertaId);
    }

    public function render()
    {
        $query = $this->oferta->postulaciones()->with('estudiante');

        if ($this->estadoFilter) {
            $query->where('estadoPostulacion', $this->estadoFilter);
        }

        $postulantes = $query->orderBy('created_at', 'desc')->get();

        return view('livewire.adm.bolsa-trabajo.postulantes', compact('postulantes'))
            ->layout('layouts.admin')
            ->title('Postulantes - ' . $this->oferta->cargoTrabajo);
    }

    public function cambiarEstado($postulacionId, $nuevoEstado)
    {
        $postulacion = Postulacion::findOrFail($postulacionId);
        $postulacion->update([
            'estadoPostulacion' => $nuevoEstado
        ]);
        session()->flash('success', 'Estado de postulación actualizado a ' . $nuevoEstado);
    }

    public function descargarCV($postulacionId)
    {
        $postulacion = Postulacion::findOrFail($postulacionId);
        if ($postulacion->curriculum) {
            return Storage::disk('public')->download($postulacion->curriculum);
        }
        session()->flash('error', 'El curriculum no está disponible.');
    }
}
