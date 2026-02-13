<?php

namespace App\Livewire\Adm;

use App\Models\Inscripcion as InscripcionModel;
use App\Models\Materia;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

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
        'asignaciones.user'
      ])
      ->orderBy('semestre')
      ->get()
      ->groupBy('semestre');

    $students = [];
    if ($this->openModal) {
      $students = User::role('estudiante')
        ->when($this->searchStudent, function ($query) {
          $query->where(function ($q) {
            $q->where('name', 'like', '%' . $this->searchStudent . '%')
              ->orWhere('apellido', 'like', '%' . $this->searchStudent . '%')
              ->orWhere('numeroCi', 'like', '%' . $this->searchStudent . '%');
          });
        })
        ->orderBy('apellido')
        ->take(20) // Limit results for performance in this specific modal view if needed, or paginate
        ->get();
    }

    return view('livewire.admin.inscripcion.index', compact('materias', 'students'))
      ->layout('layouts.admin');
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
  }

  public function isEnrolled($studentId)
  {
    if (!$this->selectedMateria)
      return false;

    // Check if exists and is not deleted
    return InscripcionModel::where('user_id', $studentId)
      ->where('materia_id', $this->selectedMateria->id)
      ->exists();
  }
}
