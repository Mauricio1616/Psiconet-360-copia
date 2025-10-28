<?php

namespace App\Livewire\Estudiante;

use App\Models\DocumentoFormal as ModelDocumentoFormal;
use Illuminate\Support\Facades\Storage;

use Livewire\Component;

class DocumentosFormales extends Component
{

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

//    MODAL PEQUEÑO
public $verDetalleId = null;
    public function render()
    {


        // documentos formales con estado 'publicado'

        $docs = ModelDocumentoFormal::where('estadoDF', 'publicado')->latest()->get();
        return view('livewire.estudiante.documentoFormal.index', compact('docs'))
            ->layout('layouts.feed')
            ->title('Documentos Formales | Plataforma Estudiantes');
    }

    // modal
    public function abrirModal($id)
    {
        $doc = ModelDocumentoFormal::findOrFail($id);
        $user = $doc->user;
        $this->pdfUrl = Storage::url($doc->documentoDF);
        // titulo y descripcion
        $this->titulo = $doc->tituloDF;
        $this->descripcion = $doc->descripcionDF;
        $this->name = $user->name;
        $this->apellido = $user->apellido;
        $this->img = $user->profile_photo_path;


        $this->openModal = true;
    }

    public function cerrarModal()
    {
        $this->openModal = false;
        $this->pdfUrl = null;
    }
    // COMENTARIOS
    public function guardarComentario()
    {
        $this->validate([
            'nuevoComentario' => 'required|string|max:500',
        ]);

        $comentario = auth()->user()->comentarios()->create([
            'documento_id' => $this->pdfUrl, // ajusta según tu relación
            'contenido' => $this->nuevoComentario,
        ]);

        $this->comentarios->prepend($comentario);
        $this->nuevoComentario = '';
        session()->flash('msgComentario', 'Comentario publicado correctamente.');
    }
}
