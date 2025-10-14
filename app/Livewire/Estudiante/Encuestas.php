<?php

namespace App\Livewire\Estudiante;

use Livewire\Component;
use App\Models\Encuesta;
use App\Models\OpcionEncuesta;
use App\Models\VotoEncuesta;
use Illuminate\Support\Facades\Auth;

class Encuestas extends Component
{
    public $encuestas;
    public $encuestaSeleccionada;
    public $openModal = false;
    public $votoSeleccionado = null;
    public $votosMultiples = [];

    public function mount()
    {
        $this->loadEncuestas();
    }

    public function loadEncuestas()
    {
        $this->encuestas = Encuesta::with(['opciones', 'votos' => function($query) {
                $query->where('user_id', Auth::id());
            }])
            ->whereIn('estado', ['activa', 'cerrada'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->filter(function($encuesta) {
                // Mostrar encuestas activas o cerradas que tengan votos (para ver resultados)
                return $encuesta->estaActiva() || ($encuesta->estado === 'cerrada' && $encuesta->total_votos > 0);
            });
    }

    public function render()
    {
        return view('livewire.estudiante.encuestas.index')
            ->layout('layouts.feed')
            ->title('Encuestas - Psiconet 360');
    }

    // Ver detalles de una encuesta
    public function verEncuesta($id)
    {
        $this->encuestaSeleccionada = Encuesta::with(['opciones', 'votos' => function($query) {
                $query->where('user_id', Auth::id());
            }])->findOrFail($id);
        
        // Verificar si el usuario ya votó
        $votoExistente = $this->encuestaSeleccionada->votos->first();
        if ($votoExistente) {
            $this->votoSeleccionado = $votoExistente->opcion_id;
        }
        
        $this->openModal = true;
    }

    // Cerrar modal
    public function cerrarModal()
    {
        $this->openModal = false;
        $this->encuestaSeleccionada = null;
        $this->votoSeleccionado = null;
        $this->votosMultiples = [];
    }

    // Votar en una encuesta
    public function votar()
    {
        if (!$this->encuestaSeleccionada) {
            session()->flash('error', 'No se encontró la encuesta');
            return;
        }

        // Verificar si ya votó
        if ($this->encuestaSeleccionada->usuarioYaVoto(Auth::id())) {
            session()->flash('error', 'Ya has votado en esta encuesta');
            return;
        }

        // Validar voto
        if ($this->encuestaSeleccionada->permite_multiple_voto) {
            if (empty($this->votosMultiples)) {
                session()->flash('error', 'Debes seleccionar al menos una opción');
                return;
            }
        } else {
            if (!$this->votoSeleccionado) {
                session()->flash('error', 'Debes seleccionar una opción');
                return;
            }
        }

        try {
            if ($this->encuestaSeleccionada->permite_multiple_voto) {
                // Voto múltiple
                foreach ($this->votosMultiples as $opcionId) {
                    VotoEncuesta::create([
                        'encuesta_id' => $this->encuestaSeleccionada->id,
                        'opcion_id' => $opcionId,
                        'user_id' => Auth::id()
                    ]);

                    // Actualizar contador de votos en la opción
                    $opcion = OpcionEncuesta::find($opcionId);
                    $opcion->increment('votos');
                }
            } else {
                // Voto único
                VotoEncuesta::create([
                    'encuesta_id' => $this->encuestaSeleccionada->id,
                    'opcion_id' => $this->votoSeleccionado,
                    'user_id' => Auth::id()
                ]);

                // Actualizar contador de votos en la opción
                $opcion = OpcionEncuesta::find($this->votoSeleccionado);
                $opcion->increment('votos');
            }

            // Actualizar total de votos de la encuesta
            $this->encuestaSeleccionada->increment('total_votos');

            session()->flash('success', '¡Voto registrado correctamente! ✅');
            $this->loadEncuestas();
            $this->cerrarModal();

        } catch (\Exception $e) {
            session()->flash('error', 'Error al registrar el voto: ' . $e->getMessage());
        }
    }

    // Seleccionar opción para voto único
    public function seleccionarOpcion($opcionId)
    {
        $this->votoSeleccionado = $opcionId;
    }

    // Seleccionar/deseleccionar opción para voto múltiple
    public function toggleOpcionMultiple($opcionId)
    {
        $index = array_search($opcionId, $this->votosMultiples);
        if ($index !== false) {
            unset($this->votosMultiples[$index]);
            $this->votosMultiples = array_values($this->votosMultiples);
        } else {
            $this->votosMultiples[] = $opcionId;
        }
    }
}
