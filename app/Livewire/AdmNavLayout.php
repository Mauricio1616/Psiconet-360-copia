<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Models\Consulta;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Routing\Route;

class AdmNavLayout extends Component
{
    public $unread = [];
    public $read;
    public $title = 'Panel de Administrador';

    public function mount()
    {
        $this->cargarNotificaciones();
    }

    public function cargarNotificaciones(): void
    {
        /*
        $user = Auth::user();
        if (!$user) {
            $this->unread = collect();
            $this->read = collect();
            return;
        }
        */

        $allUnread = $user->unreadNotifications;
        $allRead = $user->readNotifications;

        // Juntar todos los IDs de consultas para evitar múltiples queries
        $consultaIds = collect($allUnread)->merge($allRead)->map(fn($n) => $n->data['consulta_id'] ?? null)->filter()->unique()->all();

        $consultas = Consulta::whereIn('id', $consultaIds)->get()->keyBy('id');

        // Mostrar consultas pendientes Y notificaciones sin consulta asociada
        $this->unread = $allUnread->filter(function ($n) use ($consultas) {
            $consultaId = $n->data['consulta_id'] ?? null;
            if (!$consultaId) {
                return true; // mostrar notificaciones sin consulta asociada
            }
            $consulta = $consultas->get($consultaId);
            return $consulta && $consulta->estadoConsulta === 'pendiente';
        });

        $this->read = $allRead->filter(function ($n) use ($consultas) {
            $consultaId = $n->data['consulta_id'] ?? null;
            if (!$consultaId) {
                return true;
            }
            $consulta = $consultas->get($consultaId);
            return $consulta && $consulta->estadoConsulta === 'pendiente';
        });
    }

    public function marcarComoLeida($notificationId)
    {
        // quiero que me lleve a la ruta admin/consultas

        return redirect()->route('admin.consultas');


        // $user = Auth::user();
        // if (!$user) {
        //     return;
        // }

        // $notification = $user->unreadNotifications()->find($notificationId);
        // if ($notification) {
        //     $notification->markAsRead();
        // }

        // // Recargar notificaciones
        // $this->cargarNotificaciones();
    }

    public function render()
    {
        return view('livewire.adm-nav-layout', [
            'unread' => $this->unread,
            'read' => $this->read,
        ]);
    }
}
