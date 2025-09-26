<?php

namespace App\Livewire\Adm;

use Livewire\Component;
use App\Models\DocumentoFormal;
use Livewire\WithFileUploads;
class DocumentosFormalesComponent extends Component
{
    use WithFileUploads;

    public $documentoDF, $caratulaDF, $tituloDF, $descripcionDF, $estadoDF;

    // modal
    public $openModalCreate = false;

    public function render()
    {
        $docs = DocumentoFormal::all();


        return view('livewire.admin.documentoFormal.index', compact('docs'))
            ->layout('layouts.admin')
            ->title('Documentos Formales - Psiconet 360');
    }

   public function create()
{
    // 1. Validar
    $this->validate([
        'tituloDF'        => 'required|string|max:255',
        'descripcionDF'   => 'nullable|string',
        'estadoDF'        => 'in:borrador,publicado,archivado',
        'documentoDF'     => 'required|file|mimes:pdf|max:10240', // 10 MB
        'caratulaDF'      => 'nullable|image|max:2048',           // 2 MB
    ]);

    // 2. Almacenar archivos
    $pdfPath   = $this->documentoDF->store('documentos_formales', 'public');
    $imagePath = $this->caratulaDF
                 ? $this->caratulaDF->store('caratulas', 'public')
                 : null;

    // 3. Crear registro
    DocumentoFormal::create([
        'user_id'        => auth()->id(),
        'tituloDF'       => $this->tituloDF,
        'descripcionDF'  => $this->descripcionDF,
        'estadoDF'       => $this->estadoDF,
        'documentoDF'    => $pdfPath,
        'caratulaDF'     => $imagePath,
    ]);

    // 4. Feedback y cierre
    session()->flash('success', 'Documento formal registrado correctamente ✅');
    $this->reset(['tituloDF','descripcionDF','estadoDF','documentoDF','caratulaDF','openModalCreate']);
}
}
