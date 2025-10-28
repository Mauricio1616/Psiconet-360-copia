<?php

namespace App\Livewire\Adm;

use Livewire\Component;
use App\Models\DocumentoFormal;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

class DocumentosFormales extends Component
{
    use WithFileUploads;

    public $documentoDF, $caratulaDF, $tituloDF, $descripcionDF, $estadoDF;

    // modal
    public $openModalCreate = false;

    public function render()
    {
        $docs = DocumentoFormal::orderBy('created_at', 'desc')->get();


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
            'estadoDF'        => 'required|in:borrador,publicado,archivado',
            'documentoDF'     => 'required|file|mimes:pdf|max:10240', // 10 MB
            'caratulaDF'      => 'nullable|image|max:2048',           // 2 MB
        ]);

        // // 2. Almacenar archivos
        // $pdfPath   = $this->documentoDF->store('documentos_formales', 'public');
        // $imagePath = $this->caratulaDF
        //     ? $this->caratulaDF->store('caratulas', 'public')
        //     : null;

        // Guardar PDF en 'uploads/documentos_formales'
        $pdfPath = $this->documentoDF->store('documentos_formales', 'uploads');

        // Guardar imagen en 'uploads/caratulas' si existe
        $imagePath = $this->caratulaDF
            ? $this->caratulaDF->store('caratulas', 'uploads')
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
        $this->reset(['tituloDF', 'descripcionDF', 'estadoDF', 'documentoDF', 'caratulaDF', 'openModalCreate']);
    }
    public function updateEstado($id)
    {
        $doc = DocumentoFormal::findOrFail($id);
        $doc->estadoDF = $doc->estadoDF === 'publicado' ? 'borrador' : 'publicado';
        $doc->save();

        session()->flash('success', 'Estado del documento actualizado correctamente ✅');
    }
}
