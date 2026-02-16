<?php

namespace App\Livewire\Adm\Inscripcion;

use App\Models\Inscripcion;
use App\Models\Materia;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class Create extends Component
{
    use WithPagination;

    public $searchStudent = '';
    public $materia;

    public function mount()
    {
        $materiaId = request()->query('materia');
        if ($materiaId) {
            $this->materia = Materia::find($materiaId);
        }

        if (!$this->materia) {
            return redirect()->route('admin.inscripcion');
        }
    }

    public function toggleInscripcion($studentId)
    {
        if (!$this->materia)
            return;

        $inscripcion = Inscripcion::withTrashed()
            ->where('user_id', $studentId)
            ->where('materia_id', $this->materia->id)
            ->first();

        if ($inscripcion) {
            if ($inscripcion->trashed()) {
                $inscripcion->restore();
            } else {
                $inscripcion->delete();
            }
        } else {
            Inscripcion::create([
                'user_id' => $studentId,
                'materia_id' => $this->materia->id,
                'estado' => true,
            ]);
        }
    }

    public function isEnrolled($studentId)
    {
        if (!$this->materia)
            return false;

        return Inscripcion::where('user_id', $studentId)
            ->where('materia_id', $this->materia->id)
            ->exists();
    }

    public function render()
    {
        $students = [];
        if (strlen($this->searchStudent) > 1) {
            $students = User::role('estudiante')
                ->where(function ($query) {
                    $query->where('name', 'like', '%' . $this->searchStudent . '%')
                        ->orWhere('apellido', 'like', '%' . $this->searchStudent . '%')
                        ->orWhere('numeroCi', 'like', '%' . $this->searchStudent . '%')
                        ->orWhere('registroUniversitario', 'like', '%' . $this->searchStudent . '%');
                })
                ->take(20)
                ->get();
        }

        return view('livewire.admin.inscripcion.create', [
            'students' => $students
        ])->layout('layouts.admin');
    }
}
