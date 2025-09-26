<?php

namespace App\Livewire\Estudiante;
use App\Models\DocumentoFormal;

use Livewire\Component;

class DocumentoFormalComponent extends Component
{
    public function render()
    {
        // documentos formales con estado 'publicado'

        $docs = DocumentoFormal::where('estadoDF', 'publicado')->latest()->get();
        return view('livewire.estudiante.documentoFormal.index', compact('docs'))
         ->layout('layouts.feed')
            ->title('Documentos Formales | Plataforma Estudiantes');
    }
}
