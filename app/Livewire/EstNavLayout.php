<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Models\Consulta;

class EstNavLayout extends Component
{
    public $openDropdown = false;
    public function render()
    {
        $user = Auth::user();
        $unreadNotifications = $user ? $user->unreadNotifications : collect();
        $allNotifications = $user ? $user->notifications : collect();


        return view('livewire.est-nav-layout', [
            'unreadNotifications' => $unreadNotifications,
            'allNotifications' => $allNotifications,
        ]);
    }

    // public function markAsRead()
    // {
    //     Auth::user()->unreadNotifications->markAsRead();
    // }
    public function mostrarRespuesta($notificationId)
    {
        // // marca como leída (opcional)
        $notification = auth()->user()->notifications()->findOrFail($notificationId);
        // $notification->markAsRead();

        // obtené el id de la consulta que guardaste en el payload
        $consultaId = $notification->data['consulta_id'] ?? null;

        if ($consultaId) {
            return redirect()->route('estudiante.consultas');
        }

        session()->flash('error', 'No se pudo cargar la consulta.');
    }
    public function toggleDropdown()
    {
        $this->openDropdown = !$this->openDropdown;
    }
}
