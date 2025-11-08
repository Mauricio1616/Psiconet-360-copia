<?php

namespace App\Livewire\Estudiante;

use Livewire\Component;
// consultas
use App\Models\Consulta;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Notifications\NuevaConsulta;

class Consultas extends Component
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
    // modal
    public $selectedConsulta = null; // consulta seleccionada para el modal
    public $openModal = false; // controla la visibilidad del modal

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
        $consultas = Consulta::where('userId', Auth::id())
            ->orderByRaw('CASE WHEN "estadoConsulta" = ? THEN 0 ELSE 1 END', ['pendiente'])
            ->orderBy('created_at', 'desc')
            ->get();


        return view('livewire.estudiante.consultas.index', ['consultas' => $consultas])
            ->layout('layouts.feed')
            ->title('Feed - Psiconet 360');
    }
    public function create()
    {

        $this->validate([
            'semestreActual' => 'required|string|max:255',
            'categoriaConsulta' => 'required|string|max:255',
            'detalleMotivo' => 'required|string|max:1000',
            'confirmarConsulta' => 'required|accepted',
        ], [
            'semestreActual.required' => 'El campo Semestre Actual es obligatorio.',
            'categoriaConsulta.required' => 'El campo Categoría del motivo es obligatorio.',
            'detalleMotivo.required' => 'El campo Detalles del motivo es obligatorio.',
            'confirmarConsulta.required' => 'Debe aceptar que la información proporcionada es correcta.',

        ]);

        $user = Auth::user();
        if ($user) {
            $this->userId = $user->id;
        }

        // Contar cuántas consultas pendientes tiene el usuario
        $pendientes = Consulta::where('userId', $this->userId)
            ->where('estadoConsulta', 'pendiente')
            ->count();

        if ($pendientes >= 3) {
            session()->flash('error', 'No puedes tener más de 3 consultas pendientes.');
            $this->reset(['semestreActual', 'categoriaConsulta', 'detalleMotivo', 'estadoConsulta']);
            return;
        }

        $estadoConsulta = 'pendiente';

        $consulta = Consulta::create([
            'userId' => $this->userId,
            'semestreActual' => $this->semestreActual,
            'categoriaConsulta' => $this->categoriaConsulta,
            'detalleMotivo' => $this->detalleMotivo,
            'estadoConsulta' => $estadoConsulta,
            'respuestaConsulta' => null,
            'confirmarConsulta' => $this->confirmarConsulta,
        ]);
        // ➜➜➜ ENVIAR NOTIFICACIÓN
        // $consulta->user->notify(new NuevaConsulta($consulta));

        User::role(['administrador', 'administrativo'])->each(fn($user) => $user->notify(new NuevaConsulta($consulta)));

        // Reiniciar los campos del formulario después de enviar
        $this->reset(['semestreActual', 'categoriaConsulta', 'detalleMotivo', 'estadoConsulta']);

        session()->flash('success', 'Consulta enviada correctamente ✅');
    }

    public function verDetalle($id)
    {
        $this->selectedConsulta = Consulta::find($id);

        if ($this->selectedConsulta) {
            // Buscar la notificación relacionada con esta consulta
            // Usar whereRaw para PostgreSQL
            // $notification = auth()->user()->unreadNotifications()
            //     ->whereRaw("CAST(data->>'consulta_id' AS INTEGER) = ?", [$id])
            //     ->first();
            $notification = auth()->user()->unreadNotifications()
                ->whereRaw("CAST(data::jsonb->>'consulta_id' AS INTEGER) = ?", [$id])
                ->first();


            if ($notification) {
                $notification->markAsRead(); // marcar como leída
            }

            $this->openModal = true;
        }
    }

    public function cerrarModal()
    {
        $this->openModal = false;
        $this->selectedConsulta = null;
    }
}
