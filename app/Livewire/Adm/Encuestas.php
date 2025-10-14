<?php

namespace App\Livewire\Adm;

use Livewire\Component;
use App\Models\Encuesta;
use App\Models\OpcionEncuesta;
use Illuminate\Support\Facades\Auth;

class Encuestas extends Component
{
    // Campos del formulario
    public $titulo;
    public $descripcion;
    public $estado = 'borrador';
    public $fecha_inicio;
    public $fecha_fin;
    public $permite_multiple_voto = false;
    public $es_anonima = false;
    
    // Opciones de la encuesta
    public $opciones = [];
    public $nuevaOpcion = '';
    
    // Modal y edición
    public $openModal = false;
    public $encuestaId;
    public $editing = false;
    
    // Lista de encuestas
    public $encuestas;

    public function mount()
    {
        $this->loadEncuestas();
        $this->agregarOpcionVacia();
    }

    public function loadEncuestas()
    {
        $this->encuestas = Encuesta::with(['user', 'opciones'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function render()
    {
        return view('livewire.admin.encuestas.index')
            ->layout('layouts.admin')
            ->title('Gestión de Encuestas - Psiconet 360');
    }

    // Crear nueva encuesta
    public function create()
    {
        $this->resetForm();
        $this->openModal = true;
        $this->editing = false;
    }

    // Editar encuesta existente
    public function edit($id)
    {
        $encuesta = Encuesta::with('opciones')->findOrFail($id);
        
        $this->encuestaId = $encuesta->id;
        $this->titulo = $encuesta->titulo;
        $this->descripcion = $encuesta->descripcion;
        $this->estado = $encuesta->estado;
        $this->fecha_inicio = $encuesta->fecha_inicio ? $encuesta->fecha_inicio->format('Y-m-d\TH:i') : '';
        $this->fecha_fin = $encuesta->fecha_fin ? $encuesta->fecha_fin->format('Y-m-d\TH:i') : '';
        $this->permite_multiple_voto = $encuesta->permite_multiple_voto;
        $this->es_anonima = $encuesta->es_anonima;
        
        $this->opciones = $encuesta->opciones->map(function ($opcion) {
            return ['id' => $opcion->id, 'texto' => $opcion->opcion, 'orden' => $opcion->orden];
        })->toArray();
        
        $this->openModal = true;
        $this->editing = true;
    }

    // Guardar encuesta
    public function save()
    {
        $this->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'estado' => 'required|in:borrador,activa,cerrada',
            'fecha_inicio' => 'nullable|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
            'opciones' => 'required|array|min:2',
            'opciones.*.texto' => 'required|string|max:255'
        ], [
            'titulo.required' => 'El título es obligatorio',
            'opciones.required' => 'Debe agregar al menos 2 opciones',
            'opciones.min' => 'Debe agregar al menos 2 opciones',
            'opciones.*.texto.required' => 'Todas las opciones deben tener texto',
            'fecha_fin.after_or_equal' => 'La fecha de fin debe ser posterior o igual a la fecha de inicio'
        ]);

        try {
            if ($this->editing) {
                $encuesta = Encuesta::findOrFail($this->encuestaId);
                $encuesta->update([
                    'titulo' => $this->titulo,
                    'descripcion' => $this->descripcion,
                    'estado' => $this->estado,
                    'fecha_inicio' => $this->fecha_inicio ?: null,
                    'fecha_fin' => $this->fecha_fin ?: null,
                    'permite_multiple_voto' => $this->permite_multiple_voto,
                    'es_anonima' => $this->es_anonima,
                ]);
                
                // Eliminar opciones existentes
                $encuesta->opciones()->delete();
            } else {
                $encuesta = Encuesta::create([
                    'user_id' => Auth::id(),
                    'titulo' => $this->titulo,
                    'descripcion' => $this->descripcion,
                    'estado' => $this->estado,
                    'fecha_inicio' => $this->fecha_inicio ?: null,
                    'fecha_fin' => $this->fecha_fin ?: null,
                    'permite_multiple_voto' => $this->permite_multiple_voto,
                    'es_anonima' => $this->es_anonima,
                ]);
            }

            // Crear opciones
            foreach ($this->opciones as $index => $opcion) {
                if (!empty($opcion['texto'])) {
                    OpcionEncuesta::create([
                        'encuesta_id' => $encuesta->id,
                        'opcion' => $opcion['texto'],
                        'orden' => $index + 1
                    ]);
                }
            }

            session()->flash('success', $this->editing ? 'Encuesta actualizada correctamente ✅' : 'Encuesta creada correctamente ✅');
            $this->closeModal();
            $this->loadEncuestas();

        } catch (\Exception $e) {
            session()->flash('error', 'Error al guardar la encuesta: ' . $e->getMessage());
        }
    }

    // Eliminar encuesta
    public function delete($id)
    {
        try {
            $encuesta = Encuesta::findOrFail($id);
            $encuesta->delete();
            
            session()->flash('success', 'Encuesta eliminada correctamente ✅');
            $this->loadEncuestas();
        } catch (\Exception $e) {
            session()->flash('error', 'Error al eliminar la encuesta: ' . $e->getMessage());
        }
    }

    // Cambiar estado de la encuesta
    public function toggleEstado($id)
    {
        try {
            $encuesta = Encuesta::findOrFail($id);
            $nuevoEstado = $encuesta->estado === 'activa' ? 'cerrada' : 'activa';
            $encuesta->update(['estado' => $nuevoEstado]);
            
            session()->flash('success', "Estado cambiado a {$nuevoEstado} ✅");
            $this->loadEncuestas();
        } catch (\Exception $e) {
            session()->flash('error', 'Error al cambiar el estado: ' . $e->getMessage());
        }
    }

    // Agregar opción vacía
    public function agregarOpcionVacia()
    {
        $this->opciones[] = ['id' => null, 'texto' => '', 'orden' => count($this->opciones) + 1];
    }

    // Eliminar opción
    public function eliminarOpcion($index)
    {
        if (count($this->opciones) > 2) {
            unset($this->opciones[$index]);
            $this->opciones = array_values($this->opciones);
        }
    }

    // Cerrar modal y resetear
    public function closeModal()
    {
        $this->openModal = false;
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->reset([
            'titulo', 'descripcion', 'estado', 'fecha_inicio', 'fecha_fin',
            'permite_multiple_voto', 'es_anonima', 'encuestaId', 'editing'
        ]);
        $this->opciones = [];
        $this->agregarOpcionVacia();
        $this->agregarOpcionVacia();
    }
}
