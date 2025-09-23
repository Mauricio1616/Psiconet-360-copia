<?php

namespace App\Livewire\Estudiante;

use Livewire\Component;
// consultas
use App\Models\Consulta;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ConsultasComponent extends Component
{
    public $userId;
    public $semestreActual;
    public $categoriaConsulta;
    public $detalleMotivo;
    public $confirmarConsulta = false;
    public $estadoConsulta = 'pendiente';
    public $respuestaConsulta;

    // usuario
    public $nombreCompleto;
    public $registroUniversitario;
    public $numWhatsapp;

     public function mount()
    {
        $user = Auth::user();
        if ($user) {
            $this->nombreCompleto = $user->name . ' ' . $user->apellido;
            $this->registroUniversitario = $user->registroUniversitario;
            $this->numWhatsapp = $user->numWhatsapp;
        }
    }


    public function render()
    {

        return view('livewire.estudiante.consultas.index')
            ->layout('layouts.feed')
            ->title('Feed - Psiconet 360');
    }
    public function create()
    {

        $this->validate([
            'semestreActual' => 'required|string|max:255',
            'categoriaConsulta' => 'required|string|max:255',
            'detalleMotivo' => 'required|string|max:1000',
            'estadoConsulta' => 'required',
        ], [
            'semestreActual.required' => 'El campo Semestre Actual es obligatorio.',
            'categoriaConsulta.required' => 'El campo Categoría del motivo es obligatorio.',
            'detalleMotivo.required' => 'El campo Detalles del motivo es obligatorio.',
            'estadoConsulta.required' => 'Debe aceptar que la información proporcionada es correcta.',
        ]);

        $user = Auth::user();
        if ($user) {
            $this->userId = $user->id;
        }

        Consulta::create([
            'userId' => $this->userId,
            'semestreActual' => $this->semestreActual,
            'categoriaConsulta' => $this->categoriaConsulta,
            'detalleMotivo' => $this->detalleMotivo,
            'estadoConsulta' => 'pendiente',
            'respuestaConsulta' => null,
        ]);

        // Reiniciar los campos del formulario después de enviar
        $this->reset(['semestreActual', 'categoriaConsulta', 'detalleMotivo', 'estadoConsulta']);

        // Emitir un evento para mostrar la notificación
        dd('Consulta creada exitosamente.');
    }
}
