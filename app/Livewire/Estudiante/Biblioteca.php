<?php

namespace App\Livewire\Estudiante;

use Livewire\Component;
use App\Models\Libro as modelLibro;

class Biblioteca extends Component
{
    public bool $openModal = false;
    public ?modelLibro $libroSeleccionado = null;

    public bool $mostrarPortada = true;
    public bool $mostrarLector  = false;

    public string $search = '';
    public $librosFiltrados; // Variable para almacenar resultados de búsqueda

    public function mount()
    {
        // Inicialmente mostrar todos los libros
        $this->librosFiltrados = modelLibro::with('user')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function render()
    {
        return view('livewire.estudiante.biblioteca.index', [
            'libros' => $this->librosFiltrados
        ])
        ->layout('layouts.feed')
        ->title('Feed - Psiconet 360');
    }

    public function abrirModal($id)
    {
        $this->libroSeleccionado = modelLibro::find($id);
        $this->openModal      = true;
        $this->mostrarPortada = true;
        $this->mostrarLector  = false;
    }

    public function cerrarModal()
    {
        $this->reset([
            'openModal',
            'libroSeleccionado',
            'mostrarPortada',
            'mostrarLector'
        ]);
    }

    public function verPdf()
    {
        $this->mostrarPortada = false;
        $this->mostrarLector  = true;
    }

    // Nuevo método para buscar al presionar botón
    public function buscar()
    {
        $this->librosFiltrados = modelLibro::with('user')
            ->where('tituloLibro', 'like', "%{$this->search}%")
            ->orWhere('autorLibro', 'like', "%{$this->search}%")
            ->orWhere('categoriaLibro', 'like', "%{$this->search}%")
            ->orderBy('created_at', 'desc')
            ->get();
    }
}
