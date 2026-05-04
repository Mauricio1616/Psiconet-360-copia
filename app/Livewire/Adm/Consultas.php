<?php

namespace App\Livewire\Adm;

use Livewire\Component;
use App\Models\Consulta;
use App\Models\DocumentoFormal;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Notifications\NuevaConsulta;

class Consultas extends Component
{
    // modal
    public $selectedConsulta = null; 
    public $openModal = false; 
    
    // Formulario de respuesta
    public $respuesta = '';
    public $estadoRespuesta = '';
    public $adminResponder = '';
    public $documento_slug = '';

    public function render()
    {
        $consultas = Consulta::with('user')
            ->orderByRaw('CASE WHEN "estadoConsulta" = \'pendiente\' THEN 0 ELSE 1 END')
            ->orderBy('created_at', 'desc')
            ->get();

        $documentos = DocumentoFormal::where('estadoDF', 'publicado')->orderBy('tituloDF')->get();

        return view('livewire.admin.consultas.index', [
            'consultas' => $consultas,
            'documentos' => $documentos
        ])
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
        $this->documento_slug = $this->selectedConsulta->documento_slug ?? '';
    }

    public function cerrarModal()
    {
        $this->openModal = false;
        $this->selectedConsulta = null;
        $this->reset(['respuesta', 'estadoRespuesta', 'documento_slug']);
    }

    public function responderConsulta()
    {
        // usuario logueado
        $user = Auth::user();
        $nombreCompleto = $user->name . ' ' . $user->apellido;

        $this->validate([
            'respuesta' => 'required|string|max:1000',
            'estadoRespuesta' => 'required|in:atendido,rechazado',
            'documento_slug' => 'nullable|string',
        ], [
            'respuesta.required' => 'Debe escribir una respuesta.',
            'estadoRespuesta.required' => 'Debe seleccionar un estado.',
        ]);

        if ($this->selectedConsulta) {
            $this->selectedConsulta->update([
                'respuestaConsulta' => $this->respuesta,
                'estadoConsulta' => $this->estadoRespuesta,
                'adminResponder' => $nombreCompleto,
                'documento_slug' => $this->documento_slug,
            ]);

            session()->flash('success', 'Respuesta enviada correctamente ✅');

            // enviar notificación al estudiante
            $this->selectedConsulta->user->notify(new NuevaConsulta($this->selectedConsulta));

            $this->cerrarModal();
        }
    }
}
