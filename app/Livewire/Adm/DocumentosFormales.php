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
    public function updateEstado($id, $nuevoEstado)
    {
        $doc = DocumentoFormal::findOrFail($id);
        $doc->estadoDF = $nuevoEstado;
        $doc->save();

        session()->flash('success', 'Estado del documento actualizado correctamente ✅');
    }

    public function delete($id)
    {
        \Illuminate\Support\Facades\Log::info('Ejecutando delete para ID: ' . $id);
        
        if (!$id) return;

        try {
            $doc = DocumentoFormal::find($id);

            if (!$doc) {
                session()->flash('error', 'Documento no encontrado.');
                return;
            }

            // Eliminar archivos físicos
            if ($doc->documentoDF && Storage::disk('uploads')->exists($doc->documentoDF)) {
                Storage::disk('uploads')->delete($doc->documentoDF);
            }
            if ($doc->caratulaDF && Storage::disk('uploads')->exists($doc->caratulaDF)) {
                Storage::disk('uploads')->delete($doc->caratulaDF);
            }

            $doc->delete();
            session()->flash('success', 'Documento eliminado correctamente.');
            
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error al eliminar: ' . $e->getMessage());
            session()->flash('error', 'Hubo un error al eliminar el documento.');
        }
    }

}
