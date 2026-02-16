<?php

namespace App\Livewire\Adm;

use App\Models\Inscripcion as InscripcionModel;
use App\Models\Materia;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

use Livewire\Attributes\Layout;

#[Layout('layouts.admin')]
class Inscripcion extends Component
{
  use WithPagination;

  public $search = '';
  public $searchStudent = '';
  public $openModal = false;
  public $selectedMateria = null;

  public function render()
  {
    $activeGestion = \App\Models\Gestion::where('estado', true)->latest()->first();

    $materias = Materia::query()
      ->when($this->search, function ($query) {
        $query->where('nombre', 'like', '%' . $this->search . '%');
      })
      ->with([
        'asignaciones' => function ($query) use ($activeGestion) {
          if ($activeGestion) {
            $query->where('gestion_id', $activeGestion->id);
          }
        },
        'asignaciones.user',
        'inscripciones' // Eager load for count
      ])
      ->get();

    $semesterMap = [
      '1' => 'Primer Semestre',
      '2' => 'Segundo Semestre',
      '3' => 'Tercer Semestre',
      '4' => 'Cuarto Semestre',
      '5' => 'Quinto Semestre',
      '6' => 'Sexto Semestre',
      '7' => 'Séptimo Semestre',
      '8' => 'Octavo Semestre',
      '9' => 'Noveno Semestre',
      '10' => 'Décimo Semestre',
      '11' => 'Electivas',
      '12' => 'Talleres',
    ];

    $grouped = $materias->sortBy(function ($materia) {
      return (int) $materia->semestre;
    })->groupBy(['semestre', 'grupo']);

    $materias = collect();
    foreach ($grouped as $semestreId => $grupos) {
      $name = $semesterMap[$semestreId] ?? 'Semestre ' . $semestreId;
      $materias->put($name, $grupos);
    }

    $students = [];
    if ($this->openModal && strlen($this->searchStudent) > 1) {
      $students = User::role('estudiante')
        ->where(function ($query) {
          $query->where('name', 'like', '%' . $this->searchStudent . '%')
            ->orWhere('apellido', 'like', '%' . $this->searchStudent . '%')
            ->orWhere('numeroCi', 'like', '%' . $this->searchStudent . '%')
            ->orWhere('registroUniversitario', 'like', '%' . $this->searchStudent . '%');
        })
        ->orderBy('name')
        ->take(10)
        ->get();
    }

    return view('livewire.admin.inscripcion.index', compact('materias', 'students'));
  }

  public function getEnrolledStudentsProperty()
  {
    if (!$this->selectedMateria)
      return collect();

    return $this->selectedMateria->inscripciones() // Relation hasMany Inscripcion
      ->with('user') // Eager load user
      ->get()
      ->pluck('user') // Get the User models
      ->sortBy('name');
  }

  public function openInscripcionModal($materiaId)
  {
    $this->selectedMateria = Materia::find($materiaId);
    $this->openModal = true;
    $this->searchStudent = '';
  }

  public function toggleInscripcion($studentId)
  {
    if (!$this->selectedMateria)
      return;

    $inscripcion = InscripcionModel::withTrashed()
      ->where('user_id', $studentId)
      ->where('materia_id', $this->selectedMateria->id)
      ->first();

    if ($inscripcion) {
      if ($inscripcion->trashed()) {
        $inscripcion->restore();
      } else {
        $inscripcion->delete();
      }
    } else {
      InscripcionModel::create([
        'user_id' => $studentId,
        'materia_id' => $this->selectedMateria->id,
        'estado' => true,
      ]);
    }

    // Refresh the selectedMateria to update counts/lists if needed
    $this->selectedMateria->refresh();
  }

  public function isEnrolled($studentId)
  {
    if (!$this->selectedMateria)
      return false;

    return InscripcionModel::where('user_id', $studentId)
      ->where('materia_id', $this->selectedMateria->id)
      ->exists();
  }
}
