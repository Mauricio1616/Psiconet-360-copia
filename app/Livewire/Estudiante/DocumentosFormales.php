<?php

namespace App\Livewire\Estudiante;

use App\Models\DocumentoFormal as ModelDocumentoFormal;
use Illuminate\Support\Facades\Storage;
use Livewire\WithPagination;
use Livewire\Component;

class DocumentosFormales extends Component
{
    use WithPagination;

    public $openModal = false;
    public $pdfUrl = null;
    public $titulo = '';
    public $descripcion = '';
    
    // COMENTARIOS
    public $nuevoComentario = '';
    public $comentarios = [];
    
    // USER
    public $name = '';
    public $apellido = '';
    public $img = '';

    // BUSCADOR
    public $search = '';

    // MODAL PEQUEÑO
    public $verDetalleId = null;

    protected $queryString = [
        'search' => ['except' => ''],
    ];

    public function mount()
    {
        // Si hay un término de búsqueda, verificar si es un slug exacto para abrir el modal
        if ($this->search) {
            $doc = ModelDocumentoFormal::where('slug', $this->search)->first();
            if ($doc) {
                $this->abrirModal($doc->id);
            }
        }
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function togglePin($id)
    {
        if (!auth()->user()->hasAnyRole(['administrador', 'administrativo'])) {
            session()->flash('error', 'No tienes permiso para realizar esta acción.');
            return;
        }

        $doc = ModelDocumentoFormal::findOrFail($id);
        $doc->is_pinned = !$doc->is_pinned;
        $doc->save();

        session()->flash('success', $doc->is_pinned ? 'Documento anclado correctamente.' : 'Documento desanclado.');
    }

    public function render()
    {
        $docs = ModelDocumentoFormal::where('estadoDF', 'publicado')
            ->when($this->search, function($query) {
                $query->where(function($q) {
                    $q->where('tituloDF', 'like', '%' . $this->search . '%')
                      ->orWhere('descripcionDF', 'like', '%' . $this->search . '%')
                      ->orWhere('slug', $this->search);
                });
            })
            ->orderBy('is_pinned', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('livewire.estudiante.documentoFormal.index', compact('docs'))
            ->layout('layouts.feed')
            ->title('Documentos Formales | Plataforma Estudiantes');
    }

    public $selectedDocId = null;

    // modal
    public function abrirModal($id)
    {
        $doc = ModelDocumentoFormal::findOrFail($id);
        $this->selectedDocId = $id;
        $user = $doc->user;
        $this->pdfUrl = $doc->documentoDF;
        // titulo y descripcion
        $this->titulo = $doc->tituloDF;
        $this->descripcion = $doc->descripcionDF;
        $this->name = $user->name;
        $this->apellido = $user->apellido;
        $this->img = $user->profile_photo_path;

        // Cargar comentarios
        $this->comentarios = $doc->comentarios()->latest()->get();
        // LIMPIAR search
        $this->search = '';

        $this->openModal = true;
    }

    public function cerrarModal()
    {
        $this->openModal = false;
        $this->pdfUrl = null;
        $this->selectedDocId = null;
    }

    // COMENTARIOS
    public function guardarComentario()
    {
        if (!$this->selectedDocId) return;

        $this->validate([
            'nuevoComentario' => 'required|string|max:500',
        ]);

        $doc = ModelDocumentoFormal::find($this->selectedDocId);

        if (!$doc) {
             session()->flash('error', 'No se pudo identificar el documento.');
             return;
        }

        $comentario = $doc->comentarios()->create([
            'user_id' => auth()->id(),
            'contenido' => $this->nuevoComentario,
        ]);

        $this->comentarios->prepend($comentario);
        $this->nuevoComentario = '';
        session()->flash('msgComentario', 'Comentario publicado correctamente.');
    }

    public function compartir($slug)
    {
        // Generar la URL basada en el slug
        $url = route('estudiante.documentos.formales', ['search' => $slug]);
        // Alternativamente, si existiera una vista de detalle:
        // $url = route('documentos.show', $slug);

        $this->dispatch('copiarEnlace', $url);
    }
}
