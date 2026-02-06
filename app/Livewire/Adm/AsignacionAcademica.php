<?php

namespace App\Livewire\Adm;

use App\Models\MateriaDocente;
use App\Models\User;
use App\Models\Materia;
use Livewire\Component;
use Livewire\WithPagination;

class AsignacionAcademica extends Component
{
    use WithPagination;

    public $openModal = false;
    public $asignacion_id;
    public $user_id;
    public $materia_id = []; // Changed to array for multiple selection
    public $mostrarEliminados = false;

    protected $rules = [
        'user_id' => 'required|exists:users,id',
        'materia_id' => 'required|array|min:1',
        'materia_id.*' => 'exists:materias,id',
    ];

    public function render()
    {
        $query = MateriaDocente::with(['user', 'materia']);

        if ($this->mostrarEliminados) {
            $query->onlyTrashed();
        }

        $asignaciones = $query->orderBy('id', 'desc')->get();

        // Load docentes and materias for dropdowns
        $docentes = User::role('docente')->orderBy('name')->get();
        $materias = Materia::orderBy('semestre')
            ->orderBy('grupo')
            ->orderBy('nombre')
            ->get();

        // Get IDs of materias already assigned to docentes
        $materiasAsignadas = MateriaDocente::pluck('materia_id')->toArray();

        return view('livewire.admin.asignacionAcademica.index', compact('asignaciones', 'docentes', 'materias', 'materiasAsignadas'))
            ->layout('layouts.admin');
    }

    // --- Crear nueva asignación ---
    public function abrirModal()
    {
        $this->resetInput();
        $this->openModal = true;
    }

    // --- Editar asignación ---
    public function editar($id)
    {
        $asignacion = MateriaDocente::withTrashed()->findOrFail($id);
        $this->asignacion_id = $asignacion->id;
        $this->user_id = $asignacion->user_id;
        $this->materia_id = [$asignacion->materia_id]; // Set as array for consistency

        $this->openModal = true;
    }

    // --- Guardar o actualizar ---
    public function create()
    {
        $this->validate();

        if ($this->asignacion_id) {
            // Editing existing assignment - single materia update
            $asignacion = MateriaDocente::withTrashed()->find($this->asignacion_id);

            // Check if new combination conflicts with another record
            $exists = MateriaDocente::where('user_id', $this->user_id)
                ->where('materia_id', $this->materia_id[0])
                ->where('id', '!=', $this->asignacion_id)
                ->exists();

            if ($exists) {
                $this->addError('materia_id', 'Este docente ya está asignado a esta materia.');
                return;
            }

            $asignacion->update([
                'user_id' => $this->user_id,
                'materia_id' => $this->materia_id[0],
            ]);

            session()->flash('success', 'Asignación actualizada correctamente.');
        } else {
            // Creating new assignments - multiple materias
            $created = 0;
            $skipped = 0;
            $errors = [];

            foreach ($this->materia_id as $materiaId) {
                // Check if combination already exists
                $exists = MateriaDocente::where('user_id', $this->user_id)
                    ->where('materia_id', $materiaId)
                    ->exists();

                if ($exists) {
                    $skipped++;
                    $materia = Materia::find($materiaId);
                    $errors[] = $materia ? $materia->codigo : "ID: $materiaId";
                } else {
                    MateriaDocente::create([
                        'user_id' => $this->user_id,
                        'materia_id' => $materiaId,
                    ]);
                    $created++;
                }
            }

            // Build success message
            if ($created > 0 && $skipped == 0) {
                session()->flash('success', "Se crearon $created asignación(es) correctamente.");
            } elseif ($created > 0 && $skipped > 0) {
                session()->flash('success', "Se crearon $created asignación(es). $skipped ya existían: " . implode(', ', $errors));
            } else {
                session()->flash('error', 'Todas las asignaciones ya existen: ' . implode(', ', $errors));
                return;
            }
        }

        $this->resetInput();
        $this->openModal = false;
    }

    // --- Eliminar asignación ---
    public function delete($id)
    {
        $asignacion = MateriaDocente::find($id);
        if ($asignacion) {
            $asignacion->delete();
            session()->flash('success', 'Asignación eliminada correctamente.');
        }
    }

    // --- Limpiar campos ---
    private function resetInput()
    {
        $this->reset([
            'asignacion_id',
            'user_id',
            'materia_id',
        ]);
    }

    public function registrosEliminados()
    {
        $this->mostrarEliminados = true;
    }

    public function verActivos()
    {
        $this->mostrarEliminados = false;
    }

    public function restaurar($id)
    {
        $asignacion = MateriaDocente::withTrashed()->find($id);

        if ($asignacion && $asignacion->trashed()) {
            $asignacion->restore();
            session()->flash('success', 'Asignación restaurada correctamente.');
        }
    }

    public function eliminarPermanentemente($id)
    {
        $asignacion = MateriaDocente::withTrashed()->find($id);

        if ($asignacion && $asignacion->trashed()) {
            $asignacion->forceDelete();
            session()->flash('success', 'Asignación eliminada permanentemente.');
        }
    }
}
