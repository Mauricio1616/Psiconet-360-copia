<?php

namespace App\Livewire\Estudiante;

use Livewire\Component;
use App\Models\Materia;
use App\Models\Gestion;

class Programa extends Component
{
    public function render()
    {

        $activeGestion = Gestion::where('estado', true)->latest()->first();
        $user = auth()->user();

        // Get all materias grouped by semester
        // Filter by assignments for the current user and active gestion
        $materias = Materia::whereHas('asignaciones', function ($query) use ($activeGestion, $user) {
            if ($activeGestion) {
                $query->where('gestion_id', $activeGestion->id)
                    ->where('user_id', $user->id);
            } else {
                $query->whereNull('id');
            }
        })
            ->with([
                'asignaciones' => function ($query) use ($activeGestion, $user) {
                    if ($activeGestion) {
                        $query->where('gestion_id', $activeGestion->id)
                            ->where('user_id', $user->id)
                            ->with('user');
                    } else {
                        $query->whereNull('id'); // return nothing if no active gestion
                    }
                }
            ])
            ->orderBy('semestre')
            ->orderBy('grupo')
            ->orderBy('nombre')
            ->get();

        return view('livewire.estudiante.programa.index', compact('materias', 'activeGestion'))
            ->layout('layouts.feed')
            ->title('Programa - Psiconet 360');
    }
}
