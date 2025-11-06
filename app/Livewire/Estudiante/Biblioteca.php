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
    public $areaLibros;
    public $asignaturaLibros;
    public $selectedAsignatura = '';
    public $selectedArea = '';

    public $archivoLibro, $portadaLibro, $tituloLibro, $autorLibro, $categoriaLibro, $descripcionLibro, $estadoLibro, $areaLibro, $asignaturaLibro;

    public $categorias = [
        'Educación',
        'Psicología',
        'Pedagogía',
        'Tecnología',
        'Ciencias Sociales',
        'Lengua y Literatura',
        'Matemáticas',
        'Historia',
        'Cultura y Sociedad',
        'Infantil',
        'Salud',
        'Desarrollo Personal',
        'Investigación',
        'Arte y Creatividad',
        'Cuentos y Relatos',
        'Manualidades y Recursos Didácticos',
    ];

    public function mount()
    {
        $this->asignaturaLibros = modelLibro::select('asignaturaLibro')->distinct()->get();
        $this->areaLibros = modelLibro::select('areaLibro')->distinct()->get();

        // Inicialmente mostrar todos los libros
        $this->librosFiltrados = modelLibro::with('user')
            ->orderBy('created_at', 'desc')
            ->get();
    }
    public function filtrarLibros()
    {
        // No reiniciamos ningún select, solo filtramos los libros
        $this->librosFiltrados = modelLibro::query()
            ->when($this->selectedArea, fn($q) => $q->where('areaLibro', $this->selectedArea))
            ->when($this->selectedAsignatura, fn($q) => $q->where('asignaturaLibro', $this->selectedAsignatura))
            ->orderByDesc('created_at')
            ->get();
        $this->cargarSelect();
    }
    public function cargarSelect()
    {
        $this->asignaturaLibros = modelLibro::select('asignaturaLibro')->distinct()->get();
        $this->areaLibros = modelLibro::select('areaLibro')->distinct()->get();
    }


    public function render()
    {
        return view('livewire.estudiante.biblioteca.index', [
            'libros' => $this->librosFiltrados,
            'areaLibros' => $this->areaLibros,
            'asignaturaLibros' => $this->asignaturaLibros,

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
        $this->cargarSelect();
    }
    public function resetearSelect()
    {
        $this->selectedArea = '';
        $this->selectedAsignatura = '';
        $this->filtrarLibros();
    }
}
