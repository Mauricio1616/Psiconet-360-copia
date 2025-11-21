<?php

namespace App\Livewire\Adm;

use Livewire\Component;
use App\Models\Publicacion;

class Reportes extends Component
{
    public $reportes = [];

    public $modalOpen = false;
    public $modalContenido = '';
    public $modalReportes = [];
    public $modalImagen = null;
    // datos de la publucacion
    public $userPost,$apellidoPost,$estadoPost;

    public function mount()
    {
        $this->reportes = Publicacion::with('reporte.user')->whereHas('reporte')->orderBy('created_at', 'desc')->get();
    }

    // Abrir modal con detalles de la publicación
    public function verPublicacion($id)
    {
        $post = Publicacion::with('reporte.user')->findOrFail($id);
        $this->modalContenido = $post->contenidoPost;
        $this->modalImagen = $post->imagenPost;
        $this->modalReportes = $post->reporte ?? collect();
        $this->modalOpen = true;

        $this->userPost = $post->user->name;
        $this->apellidoPost = $post->user->apellido;
        $this->estadoPost = $post->reportadoPost;


    }
    public function cerrarModal()
    {
        $this->modalOpen = false;
        $this->modalContenido = '';
        $this->modalReportes = [];
    }

    public function render()
    {
        return view('livewire.admin.reportes.index')->layout('layouts.admin');
    }
    // actualizar estado de reporte o reportar
    public function updateEstado($id)
    {
        $post = Publicacion::findOrFail($id);

        // Cambiar de 1 a 0 o de 0 a 1
        $post->reportadoPost = !$post->reportadoPost;
        $post->save();

        // // Recargar listado de reportes
        $this->reportes = Publicacion::with('reporte.user')->whereHas('reporte')->orderBy('created_at', 'desc')->get();

        session()->flash('success', 'Estado actualizado correctamente.');
    }
}
