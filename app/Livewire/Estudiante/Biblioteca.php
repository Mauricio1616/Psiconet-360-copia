<?php

namespace App\Livewire\Estudiante;

use Livewire\Component;
use App\Models\Libro as modelLibro;
use Illuminate\Support\Facades\Storage;


class Biblioteca extends Component
{
    public $openModal = false;
    public $libroSeleccionado;

    public $search = '';
    public function render()
    {
        $libros = modelLibro::with('user')
            ->where('tituloLibro', 'like', "%{$this->search}%")
            ->orWhere('autorLibro', 'like', "%{$this->search}%")
            ->orWhere('categoriaLibro', 'like', "%{$this->search}%")
            ->orderBy('created_at', 'desc')
            ->get();

        return view('livewire.estudiante.biblioteca.index', compact('libros'))
        ->layout('layouts.feed')
            ->title('Feed - Psiconet 360');
    }

    public function abrirModal($id)
{
    $this->libroSeleccionado = modelLibro::find($id);
    $this->openModal = true;
    $this->dispatch('mostrarPDF', Storage::url($this->libroSeleccionado->archivoLibro));
}


    public function cerrarModal()
    {
        $this->openModal = false;
        $this->libroSeleccionado = null;
    }
}
