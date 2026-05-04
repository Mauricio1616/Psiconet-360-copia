<?php

namespace App\Livewire\Estudiante;

use Livewire\Component;
use App\Models\Herramienta as modelHerramienta;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Herramienta extends Component
{
    use WithFileUploads;
    use WithPagination;

    public bool $openModal = false;
    public ?modelHerramienta $herramientaSeleccionada = null;

    public string $search = '';
    
    // Formulario de registro
    public $nombreHerramienta, $descripcion, $enlace, $estado = 'publicado', $portada, $autor;

    protected $queryString = [
        'search' => ['except' => ''],
    ];

    public function mount()
    {
        if ($this->search) {
            $h = modelHerramienta::where('slug', $this->search)->first();
            if ($h) {
                $this->abrirModal($h->id);
            }
        }
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $herramientas = modelHerramienta::where('estado', 'publicado')
            ->when($this->search, function ($q) {
                $q->where(function ($sq) {
                    $sq->where('nombreHerramienta', 'like', '%' . $this->search . '%')
                        ->orWhere('descripcion', 'like', '%' . $this->search . '%')
                        ->orWhere('autor', 'like', '%' . $this->search . '%')
                        ->orWhere('slug', $this->search);
                });
            })
            ->orderByDesc('created_at')
            ->paginate(12);

        return view('livewire.estudiante.herramienta.index', [
            'herramientas' => $herramientas
        ])
        ->layout('layouts.feed')
        ->title('Herramientas Académicas - Psiconet 360');
    }

    public function abrirModal($id)
    {
        $this->herramientaSeleccionada = modelHerramienta::find($id);
        $this->openModal = true;
    }

    public function cerrarModal()
    {
        $this->reset(['openModal', 'herramientaSeleccionada']);
    }

    public function compartir($slug)
    {
        $url = route('estudiante.herramienta', ['search' => $slug]);
        $this->dispatch('copiarEnlace', $url);
    }

    public function registrarHerramienta()
    {
        $this->validate([
            'nombreHerramienta' => 'required|string|max:255',
            'descripcion'       => 'nullable|string',
            'enlace'            => 'nullable|url',
            'autor'             => 'nullable|string|max:255',
            'portada'           => 'nullable|image|max:2048',
        ]);

        $portadaPath = $this->portada ? $this->portada->store('herramientas/portadas', 'uploads') : null;

        modelHerramienta::create([
            'user_id'           => auth()->id(),
            'nombreHerramienta' => $this->nombreHerramienta,
            'descripcion'       => $this->descripcion,
            'enlace'            => $this->enlace,
            'estado'            => $this->estado,
            'autor'             => $this->autor,
            'portada'           => $portadaPath,
        ]);

        session()->flash('success', '🛠️ Herramienta registrada correctamente.');

        $this->reset(['nombreHerramienta', 'descripcion', 'enlace', 'autor', 'portada']);
        $this->dispatch('cerrar-modal-crear');
    }
}
