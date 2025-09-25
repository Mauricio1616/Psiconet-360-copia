<?php

namespace App\Livewire\Adm;

use Livewire\Component;
use App\Models\Consulta;
use App\Models\User;

class ConsultasComponent extends Component
{
    // modal
    public $selectedConsulta = null; // consulta seleccionada para el modal
    public $openModal = false; // controla la visibilidad del modal
     // Formulario de respuesta
    public $respuesta = '';
    public $estadoRespuesta = '';
    public function render()

    {
        $consultas = Consulta::with('user')->get();
        return view('livewire.admin.consultas.index', ['consultas' => $consultas])
            ->layout('layouts.admin')
            ->title('Lista de Consultas - Psiconet 360');
    }

    public function verDetalle($id)
    {
        $this->selectedConsulta = Consulta::find($id);
        $this->openModal = true;

        // Inicializar campos del formulario con valores actuales
        $this->respuesta = $this->selectedConsulta->respuestaConsulta ?? '';
        $this->estadoRespuesta = $this->selectedConsulta->estadoConsulta;
    }
    public function cerrarModal()
    {
        $this->openModal = false;
        $this->selectedConsulta = null;
    }
     public function responderConsulta()
    {
        $this->validate([
            'respuesta' => 'required|string|max:1000',
            'estadoRespuesta' => 'required|in:atendida,pendiente,rechazada',
        ], [
            'respuesta.required' => 'Debe escribir una respuesta.',
            'estadoRespuesta.required' => 'Debe seleccionar un estado.',
            'estadoRespuesta.in' => 'El estado seleccionado no es válido.',
        ]);

        if ($this->selectedConsulta) {
            $this->selectedConsulta->update([
                'respuestaConsulta' => $this->respuesta,
                'estadoConsulta' => $this->estadoRespuesta,
            ]);

            session()->flash('success', 'Respuesta enviada correctamente ✅');

            $this->cerrarModal();
        }
    }
}
