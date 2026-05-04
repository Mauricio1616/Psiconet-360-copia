<?php

namespace App\Livewire\Institucion;

use Livewire\Component;
use App\Models\Institucion;

class Index extends Component
{
    public function deleteInstitucion($id)
    {
        $institucion = Institucion::findOrFail($id);
        
        // Ensure only admin can delete
        if (auth()->user()->hasRole('administrador')) {
            $institucion->delete(); // Soft delete
            session()->flash('success', 'Institución eliminada correctamente.');
        } else {
            session()->flash('error', 'No tienes permiso para eliminar esta institución.');
        }
    }

    public function restoreInstitucion($id)
    {
        $institucion = Institucion::withTrashed()->findOrFail($id);
        
        // Ensure only admin can restore
        if (auth()->user()->hasRole('administrador')) {
            $institucion->restore(); // Restore
            session()->flash('success', 'Institución restaurada correctamente.');
        } else {
            session()->flash('error', 'No tienes permiso para restaurar esta institución.');
        }
    }

    public function render()
    {
        $query = Institucion::latest();

        // Si es admin, mostrar también las eliminadas lógicamente
        if (auth()->user()->hasRole('administrador') || auth()->user()->hasRole('administrativo')) {
            $query->withTrashed();
        }

        $instituciones = $query->paginate(12);
        
        return view('livewire.institucion.index', [
            'instituciones' => $instituciones,
        ])->layout('layouts.feed');
    }
}
