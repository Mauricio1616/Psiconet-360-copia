<?php

namespace App\Livewire\Adm;

use App\Models\Materia as MateriaModel;
use Livewire\Component;
use Livewire\WithPagination;

class Materia extends Component
{
    use WithPagination;

    public $openModal = false;
    public $materia_id;
    public $nombre;
    public $codigo;
    public $horas;
    public $turno;
    public $grupo;
    public $semestre;
    public $estado = true;
    public $mostrarEliminados = false;

    protected $rules = [
        'nombre' => 'required|string|min:3',
        'codigo' => 'required|string',
        'horas' => 'required|integer|min:1',
        'turno' => 'nullable|string',
        'grupo' => 'nullable|string',
        'semestre' => 'nullable|string',
        'estado' => 'boolean',
    ];

    public function render()
    {
        $query = MateriaModel::query();

        if ($this->mostrarEliminados) {
            $query->onlyTrashed();
        }

        $materias = $query->orderBy('id', 'desc')->get();

        return view('livewire.admin.materia.index', compact('materias'))
            ->layout('layouts.admin');
    }

    // --- Crear nueva materia ---
    public function abrirModal()
    {
        $this->resetInput();
        $this->openModal = true;
    }

    // --- Editar materia ---
    public function editar($id)
    {
        $materia = MateriaModel::withTrashed()->findOrFail($id);
        $this->materia_id = $materia->id;
        $this->nombre = $materia->nombre;
        $this->codigo = $materia->codigo;
        $this->horas = $materia->horas;
        $this->turno = $materia->turno;
        $this->grupo = $materia->grupo;
        $this->semestre = $materia->semestre;
        $this->estado = $materia->estado;

        $this->openModal = true;
    }

    // --- Guardar o actualizar ---
    public function create()
    {
        $this->validate();

        // Check for codigo uniqueness
        if (!$this->materia_id) {
            $this->validate(['codigo' => 'unique:materias,codigo']);
        } else {
            $this->validate(['codigo' => 'unique:materias,codigo,' . $this->materia_id]);
        }

        if ($this->materia_id) {
            $materia = MateriaModel::withTrashed()->find($this->materia_id);
            $materia->update([
                'nombre' => $this->nombre,
                'codigo' => $this->codigo,
                'horas' => $this->horas,
                'turno' => $this->turno,
                'grupo' => $this->grupo,
                'semestre' => $this->semestre,
                'estado' => $this->estado,
            ]);
        } else {
            MateriaModel::create([
                'nombre' => $this->nombre,
                'codigo' => $this->codigo,
                'horas' => $this->horas,
                'turno' => $this->turno,
                'grupo' => $this->grupo,
                'semestre' => $this->semestre,
                'estado' => $this->estado,
            ]);
        }

        session()->flash('success', $this->materia_id
            ? 'Materia actualizada correctamente.'
            : 'Materia creada correctamente.');

        $this->resetInput();
        $this->openModal = false;
    }

    // --- Eliminar materia ---
    public function delete($id)
    {
        $materia = MateriaModel::find($id);
        if ($materia) {
            $materia->delete();
            session()->flash('success', 'Materia eliminada correctamente.');
        }
    }

    // --- Reset inputs ---
    public function resetInput()
    {
        $this->materia_id = null;
        $this->nombre = '';
        $this->codigo = '';
        $this->horas = '';
        $this->turno = '';
        $this->grupo = '';
        $this->semestre = '';
        $this->estado = true;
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
        $materia = MateriaModel::withTrashed()->find($id);

        if ($materia && $materia->trashed()) {
            $materia->restore();
            session()->flash('success', 'Materia restaurada correctamente.');
        }
    }

    public function eliminarPermanentemente($id)
    {
        $materia = MateriaModel::withTrashed()->find($id);

        if ($materia && $materia->trashed()) {
            $materia->forceDelete();
            session()->flash('success', 'Materia eliminada permanentemente.');
        }
    }
}
