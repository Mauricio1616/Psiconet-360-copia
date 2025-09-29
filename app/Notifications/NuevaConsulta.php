<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class NuevaConsulta extends Notification implements ShouldQueue
{
    use Queueable;

    public $consulta;

    public function __construct($consulta)
    {
        $this->consulta = $consulta;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase($notifiable): array
    {
        return [
            'consulta_id' => $this->consulta->id,
            'titulo'      => 'Nueva consulta registrada',
            'mensaje'     => $this->consulta->categoriaConsulta.' - '.mb_substr($this->consulta->detalleMotivo, 0, 60).'...',
            'url'         => '/consultas/'.$this->consulta->id,
            'fecha'       => now()->toIso8601String(),
        ];
    }

    public function toArray(object $notifiable): array
    {
        return $this->toDatabase($notifiable);
    }
}
