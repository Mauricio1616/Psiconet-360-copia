<?php

namespace App\Livewire\Estudiante;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Materia;
use App\Models\Gestion;

class Programa extends Component
{
    use WithFileUploads;

    public $searchDocente = '';
    public $selectedDocenteId = null;
    public $selectedDocenteName = null;
    public $showDropdown = false; // Control dropdown visibility

    public function mount()
    {
        $user = auth()->user();
        if ($user->hasRole('docente') && !$user->hasRole('administrador')) {
            $this->selectedDocenteId = $user->id;
        }
    }

    public function updatedSearchDocente()
    {
        // Try to find exact match by name to auto-select
        if (strlen($this->searchDocente) >= 3) {
            $user = \App\Models\User::role('docente')
                ->whereRaw("LOWER(CONCAT(name, ' ', apellido)) LIKE ?", [strtolower($this->searchDocente)])
                ->first();

            if ($user) {
                $this->selectDocente($user->id, $user->name . ' ' . $user->apellido);
            }
        }
    }

    public function selectDocente($id, $name)
    {
        $this->selectedDocenteId = $id;
        $this->selectedDocenteName = $name;
        $this->searchDocente = ''; // Clear search input or keep name? clearer to keep name usually but for custom select logic clearing might be better if we show a "token"
        $this->showDropdown = false;
    }

    public function clearDocenteSelection()
    {
        $this->selectedDocenteId = null;
        $this->selectedDocenteName = null;
        $this->searchDocente = '';
    }

    // Modal State
    public $openModal = false;
    public $activeTab = 'identificacion'; // identificacion, competencias, unidades, evaluacion

    // Programa Model Data
    public $programaId;
    public $materiaId;
    public $materiaNombre; // Display in modal header
    public $facultad = 'Humanidades'; // Default or dynamic? User screenshot shows "Ciencias Empresariales"
    public $carrera = 'Psicología';
    public $semestre; // This refers to the plan semester e.g "2024", not the materia semester
    public $prerrequisitos = 'Ninguno';
    public $justificacion;
    public $competenciaGeneral;
    public $saber;
    public $hacer;
    public $ser;
    public $compartir;
    public $evaluacion;
    public $archivo_pdf;
    public $archivo_pdf_actual;
    public $bibliografia;

    // Unidades Data
    public $unidades = []; // Array of arrays ['id' => null, 'nombre' => '', 'horas' => 0]

    // Seguimiento Modal State (Estudiantes) - REMOVED

    public function handleCardClick($materiaId)
    {
        $user = auth()->user();
        if ($user->hasRole('estudiante') && !$user->hasRole('administrador') && !$user->hasRole('docente')) {
            $this->openSeguimiento($materiaId);
        } else {
            $this->openPrograma($materiaId);
        }
    }

    public function openSeguimiento($materiaId)
    {
        return redirect()->route('estudiante.programa.seguimiento', $materiaId);
    }

    // Modal Solicitudes State (Docentes)
    public $openSolicitudesModal = false;
    public $materiaSolicitudesId = null;

    public function solicitarInscripcion($materiaId)
    {
        $user = auth()->user();
        \App\Models\Inscripcion::firstOrCreate([
            'user_id' => $user->id,
            'materia_id' => $materiaId,
        ], [
            'estado' => true,
            'estado_solicitud' => 'pendiente'
        ]);
        
        session()->flash('message', 'Solicitud enviada correctamente.');
    }

    public function abrirModalSolicitudes($materiaId)
    {
        $this->materiaSolicitudesId = $materiaId;
        $this->openSolicitudesModal = true;
    }

    public function getInscripcionesMateriaProperty()
    {
        if (!$this->materiaSolicitudesId) return collect();
        return \App\Models\Inscripcion::with('user')
            ->where('materia_id', $this->materiaSolicitudesId)
            ->whereIn('estado_solicitud', ['pendiente', 'aceptado'])
            ->get();
    }

    public function aceptarSolicitud($inscripcionId)
    {
        $inscripcion = \App\Models\Inscripcion::find($inscripcionId);
        if ($inscripcion) {
            $inscripcion->update(['estado_solicitud' => 'aceptado']);
        }
    }

    public function rechazarSolicitud($inscripcionId)
    {
        $inscripcion = \App\Models\Inscripcion::find($inscripcionId);
        if ($inscripcion) {
            $inscripcion->update(['estado_solicitud' => 'rechazado', 'estado' => false]);
        }
    }

    public function openPrograma($materiaId)
    {
        $this->materiaId = $materiaId;
        $materia = Materia::find($materiaId);
        $this->materiaNombre = $materia->nombre;

        // Find existing Programa or initialize
        $programa = \App\Models\Programa::where('materia_id', $materiaId)->first();

        if ($programa) {
            $this->programaId = $programa->id;
            $this->facultad = $programa->facultad;
            $this->carrera = $programa->carrera;
            $this->semestre = $programa->semestre;
            $this->prerrequisitos = $programa->prerrequisitos;
            $this->justificacion = $programa->justificacion;
            $this->competenciaGeneral = $programa->competenciaGeneral;
            $this->saber = $programa->saber;
            $this->hacer = $programa->hacer;
            $this->ser = $programa->ser;
            $this->compartir = $programa->compartir;
            $this->evaluacion = $programa->evaluacion;
            $this->archivo_pdf_actual = $programa->archivo_pdf;
            $this->archivo_pdf = null;
            $this->bibliografia = $programa->bibliografia;

            // Load Unidades
            $this->unidades = $programa->unidades->map(function ($unidad) {
                return [
                    'id' => $unidad->id,
                    'nombre' => $unidad->nombre,
                    'horas' => $unidad->horas,
                    'contenido' => $unidad->contenido // If needed
                ];
            })->toArray();

        } else {
            // New Programa Defaults
            $this->programaId = null;
            $this->facultad = 'Humanidades'; // Set a reasonable default
            $this->carrera = 'Psicología';
            $this->semestre = date('Y'); // Current year as default
            $this->prerrequisitos = 'Ninguno';
            $this->justificacion = '';
            $this->competenciaGeneral = '';
            $this->saber = '';
            $this->hacer = '';
            $this->ser = '';
            $this->compartir = '';
            $this->evaluacion = '';
            $this->archivo_pdf = null;
            $this->archivo_pdf_actual = null;
            $this->bibliografia = '';
            $this->unidades = [
                ['id' => null, 'nombre' => 'Unidad 1', 'horas' => 10, 'contenido' => '']
            ];
        }

        $this->activeTab = 'identificacion';
        $this->openModal = true;
    }

    public function addUnidad()
    {
        $count = count($this->unidades) + 1;
        $this->unidades[] = [
            'id' => null,
            'nombre' => "Unidad $count",
            'horas' => 10,
            'contenido' => ''
        ];
    }

    public function removeUnidad($index)
    {
        // Mark for deletion if it has an ID? 
        // For simplicity in this logic, if we remove it from array, we should delete it from DB on save.
        // But Livewire arrays can be tricky.
        // A better approach for simple CRUD:
        // If it has an ID, we might need to track "deleted_ids".

        $unidad = $this->unidades[$index];
        if (!empty($unidad['id'])) {
            // We can delete immediately or track. Deleting immediately is risky if user cancels.
            // For now, let's delete immediately for simplicity or add to a $deletedUnidades array.
            // Let's delete immediately to keep state simple, but warn user? No UI for warning defined.
            // Safer: Track IDs to delete.
            $this->deletedUnidades[] = $unidad['id'];
        }

        unset($this->unidades[$index]);
        $this->unidades = array_values($this->unidades); // Reindex
    }

    public $deletedUnidades = [];

    public function savePrograma()
    {
        $this->validate([
            'facultad' => 'required|string',
            'materiaId' => 'required|exists:materias,id',
            'archivo_pdf' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx|max:10240',
            // Add other validations as needed
        ]);

        $programa = \App\Models\Programa::updateOrCreate(
            ['materia_id' => $this->materiaId],
            [
                'facultad' => $this->facultad,
                'carrera' => $this->carrera,
                'semestre' => $this->semestre,
                'prerrequisitos' => $this->prerrequisitos,
                'justificacion' => $this->justificacion,
                'competenciaGeneral' => $this->competenciaGeneral,
                'saber' => $this->saber,
                'hacer' => $this->hacer,
                'ser' => $this->ser,
                'compartir' => $this->compartir,
                'evaluacion' => $this->evaluacion,
                'bibliografia' => $this->bibliografia,
                'estado' => true
            ]
        );

        if ($this->archivo_pdf) {
            $path = $this->archivo_pdf->store('programas', 'public');
            $programa->update(['archivo_pdf' => $path]);
        }

        // Save Unidades
        foreach ($this->unidades as $location => $data) {
            if (!empty($data['id'])) {
                $unidad = \App\Models\Unidad::find($data['id']);
                if ($unidad) {
                    $unidad->update([
                        'nombre' => $data['nombre'],
                        'horas' => $data['horas'],
                        'contenido' => $data['contenido'] ?? ''
                    ]);
                }
            } else {
                $programa->unidades()->create([
                    'nombre' => $data['nombre'],
                    'horas' => $data['horas'],
                    'contenido' => $data['contenido'] ?? ''
                ]);
            }
        }

        // Process deletions
        if (!empty($this->deletedUnidades)) {
            \App\Models\Unidad::destroy($this->deletedUnidades);
            $this->deletedUnidades = [];
        }

        $this->openModal = false;

        // Optional: Notify user
        // session()->flash('message', 'Programa guardado correctamente.');
    }

    public function render()
    {
        $activeGestion = Gestion::where('estado', true)->latest()->first();
        $user = auth()->user();

        // Search Docentes for AutoComplete (Only for Admin)
        $docentes = [];
        if ($user->hasRole('administrador') && strlen($this->searchDocente) >= 1) { // Changed to 1 char for responsiveness
            $term = strtolower($this->searchDocente);
            $docentes = \App\Models\User::role('docente')
                ->where(function ($q) use ($term) {
                    $q->whereRaw('LOWER(name) LIKE ?', ['%' . $term . '%'])
                        ->orWhereRaw('LOWER(apellido) LIKE ?', ['%' . $term . '%']);
                })
                ->take(5)
                ->get();
        }

        // Base Query
        $query = Materia::query();

        // Filter by Active Gestion (Active assignments)
        // Only include materias that have assignments in the active gestion
        // If a specific docente is selected (or logged in as docente), filter by that user

        $filterUserId = $this->selectedDocenteId;



        // REFACTOR: The above enforces "Must have assignment". 
        // We want: IF filterUserId is set -> Must have assignment for that user.
        // ELSE -> Show all materias (even if unassigned).

        if ($filterUserId) {
            $query->whereHas('asignaciones', function ($q) use ($activeGestion, $filterUserId) {
                if ($activeGestion) {
                    $q->where('gestion_id', $activeGestion->id)
                        ->where('user_id', $filterUserId);
                } else {
                    $q->whereNull('id');
                }
            });
        } elseif ($user->hasRole('estudiante') && !$user->hasRole('administrador') && !$user->hasRole('docente')) {
            // Mostrar todas las materias de la gestión activa que tengan asignaciones
            $query->whereHas('asignaciones', function ($q) use ($activeGestion) {
                if ($activeGestion) {
                    $q->where('gestion_id', $activeGestion->id);
                } else {
                    $q->whereNull('id');
                }
            });
        }

        // Eager Load Relations (Always, filtered by current gestion)
        $query->with([
            'programas',
            'inscripciones' => function($q) use ($user) {
                 if ($user->hasRole('estudiante') && !$user->hasRole('administrador') && !$user->hasRole('docente')) {
                     $q->where('user_id', $user->id);
                 } else {
                     // For teacher, load all enrolled students and pending requests
                     $q->whereIn('estado_solicitud', ['pendiente', 'aceptado'])->with('user');
                 }
            },
            'asignaciones' => function ($q) use ($activeGestion, $filterUserId) {
                if ($activeGestion) {
                    $q->where('gestion_id', $activeGestion->id);
                    if ($filterUserId) {
                        $q->where('user_id', $filterUserId);
                    }
                    $q->with('user');
                }
            }
        ]);

        $materias = $query->orderBy('semestre')
            ->orderBy('grupo')
            ->orderBy('nombre')
            ->get();

        return view('livewire.estudiante.programa.index', compact('materias', 'activeGestion', 'docentes'))
            ->layout('layouts.feed')
            ->title('Programa - Psiconet 360');
    }
}
