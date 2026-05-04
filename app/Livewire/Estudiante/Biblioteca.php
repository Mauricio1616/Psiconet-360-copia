<?php

namespace App\Livewire\Estudiante;

use Livewire\Component;
use App\Models\Libro as modelLibro;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Biblioteca extends Component
{
    use WithFileUploads;
    use WithPagination;

    public bool $openModal = false;
    public ?modelLibro $libroSeleccionado = null;

    public bool $mostrarPortada = true;
    public bool $mostrarLector  = false;

    public string $search = '';
    public $selectedAsignatura = '';
    public $selectedArea = '';

    public $archivoLibro, $portadaLibro, $tituloLibro, $autorLibro, $categoriaLibro, $descripcionLibro, $estadoLibro, $areaLibro, $asignaturaLibro;

    public $categorias = [
        'Psicología',
        'Otro',
    ];

    protected $queryString = [
        'search' => ['except' => ''],
    ];

    public function mount()
    {
        // Si hay un término de búsqueda, verificar si es un slug exacto para abrir el modal
        if ($this->search) {
            $libro = modelLibro::where('slug', $this->search)->first();
            if ($libro) {
                $this->abrirModal($libro->id);
            }
        }
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingSelectedArea()
    {
        $this->resetPage();
    }

    public function updatingSelectedAsignatura()
    {
        $this->resetPage();
    }

    public function compartir($slug)
    {
        $url = route('estudiante.biblioteca', ['search' => $slug]);
        $this->dispatch('copiarEnlace', $url);
    }

    public function render()
    {
        $query = modelLibro::query()
            ->where('estadoLibro', 'publicado')
            ->when($this->search, function ($q) {
                $q->where(function ($sq) {
                    $sq->where('tituloLibro', 'like', '%' . $this->search . '%')
                        ->orWhere('autorLibro', 'like', '%' . $this->search . '%')
                        ->orWhere('categoriaLibro', 'like', '%' . $this->search . '%')
                        ->orWhere('descripcionLibro', 'like', '%' . $this->search . '%')
                        ->orWhere('slug', $this->search);
                });
            })
            ->when($this->selectedArea, fn($q) => $q->where('areaLibro', $this->selectedArea))
            ->when($this->selectedAsignatura, fn($q) => $q->where('asignaturaLibro', $this->selectedAsignatura))
            ->orderByDesc('created_at');

        $libros = $query->paginate(15);

        $areaLibros = modelLibro::select('areaLibro')
            ->where('estadoLibro', 'publicado')
            ->distinct()
            ->whereNotNull('areaLibro')
            ->get();

        $asignaturaLibros = modelLibro::select('asignaturaLibro')
            ->where('estadoLibro', 'publicado')
            ->distinct()
            ->whereNotNull('asignaturaLibro')
            ->get();

        return view('livewire.estudiante.biblioteca.index', [
            'libros' => $libros,
            'areaLibros' => $areaLibros,
            'asignaturaLibros' => $asignaturaLibros,
        ])
            ->layout('layouts.feed')
            ->title('Biblioteca Digital - Psiconet 360');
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

    public function resetearSelect()
    {
        $this->reset(['selectedArea', 'selectedAsignatura', 'search']);
        $this->resetPage();
    }

    public function subirLibro()
    {
        $this->validate([
            'tituloLibro'      => 'required|string|max:255',
            'autorLibro'       => 'required|string|max:255',
            'categoriaLibro'   => 'required|string|max:255',
            'descripcionLibro' => 'required|string',
            'estadoLibro'      => 'required|in:borrador,publicado,archivado',
            'archivoLibro'     => 'required|file|mimes:pdf|max:30720', // 30 MB
            'portadaLibro'     => 'nullable|image|max:2048',
            'areaLibro'        => 'required|string|max:255',
            'asignaturaLibro'  => 'required|string|max:255',
        ]);

        $pdfPath   = $this->archivoLibro->store('biblioteca/libros', 'uploads');
        $imagePath = $this->portadaLibro ? $this->portadaLibro->store('biblioteca/portadas', 'uploads') : null;

        modelLibro::create([
            'user_id'          => auth()->id(),
            'tituloLibro'      => $this->tituloLibro,
            'autorLibro'       => $this->autorLibro,
            'categoriaLibro'   => $this->categoriaLibro,
            'descripcionLibro' => $this->descripcionLibro,
            'estadoLibro'      => $this->estadoLibro,
            'archivoLibro'     => $pdfPath,
            'portadaLibro'     => $imagePath,
            'areaLibro'        => $this->areaLibro,
            'asignaturaLibro'  => $this->asignaturaLibro,
        ]);

        session()->flash('success', '📚 Libro registrado correctamente.');

        $this->reset([
            'tituloLibro', 'autorLibro', 'categoriaLibro', 'descripcionLibro',
            'estadoLibro', 'archivoLibro', 'portadaLibro', 'areaLibro', 'asignaturaLibro'
        ]);

        $this->dispatch('cerrar-modal-crear');
    }
}
