<?php

namespace App\Livewire\Adm;

use Livewire\Component;
use App\Models\Consulta;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Notifications\NuevaConsulta;

class ConsultasComponent extends Component
{
    // modal
    public $selectedConsulta = null; // consulta seleccionada para el modal
    public $openModal = false; // controla la visibilidad del modal
    // Formulario de respuesta
    public $respuesta = '';
    public $estadoRespuesta = '';
    public $adminResponder = '';
    public function render()

    {
        $consultas = Consulta::with('user')
            ->orderByRaw("CASE WHEN estadoConsulta = 'pendiente' THEN 0 ELSE 1 END")
            ->orderBy('created_at', 'desc')
            ->get();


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
        $this->adminResponder = $this->selectedConsulta->adminResponder;
    }
    public function cerrarModal()
    {
        $this->openModal = false;
        $this->selectedConsulta = null;
    }
    public function responderConsulta()
    {
        // usuario logueado
        $user = Auth::user();
        $name = $user->name;
        $apellido = $user->apellido;
        $apellido = $user->apellido;
        $nombreCompleto = $name . ' ' . $apellido;

        $this->validate([
            'respuesta' => 'required|string|max:1000',
            'estadoRespuesta' => 'required|in:atendido,rechazado',
        ], [
            'respuesta.required' => 'Debe escribir una respuesta.',
            'estadoRespuesta.required' => 'Debe seleccionar un estado.',
            'estadoRespuesta.in' => 'El estado seleccionado no es válido.',
        ]);

        if ($this->selectedConsulta) {
            $this->selectedConsulta->update([
                'respuestaConsulta' => $this->respuesta,
                'estadoConsulta' => $this->estadoRespuesta,
                'adminResponder' => $nombreCompleto,
            ]);

            session()->flash('success', 'Respuesta enviada correctamente ✅');


            // enviar notificación únicamente al estudiante que realizó la consulta
            $this->selectedConsulta->user->notify(new NuevaConsulta($this->selectedConsulta));
            // enviar notificación al usuario que realizó la consulta
            $this->selectedConsulta->user->notify(new NuevaConsulta($this->selectedConsulta));
        




            // Reiniciar los campos del formulario después de enviar
            $this->reset(['respuesta', 'estadoRespuesta']);


            $this->cerrarModal();
        }
    }
}
