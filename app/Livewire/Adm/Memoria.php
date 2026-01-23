<?php

namespace App\Livewire\Adm;

use Livewire\Component;
use App\Models\Memoria as modelMemoria;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Memoria extends Component
{
    use WithFileUploads;
    use WithPagination;

    protected $listeners = ['resetForm' => 'resetForm'];

    public $tituloMemoria, $descripcionMemoria, $autorMemoria, $imgMemoria, $enlaceMemoria, $pdfMemoria, $estadoMemoria, $staff;
    public $memoriaId = null;
    public $isEditing = false;
    public $imgMemoriaActual = null;
    public $pdfMemoriaActual = null;
    public $tipoContenido = 'pdf'; // 'pdf' or 'enlace'
    public $search = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $memorias = modelMemoria::where('tituloMemoria', 'like', '%' . $this->search . '%')
            ->orWhere('autorMemoria', 'like', '%' . $this->search . '%')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.admin.memoria.index', compact('memorias'))
            ->layout('layouts.admin')
            ->title('Memorias - Psiconet 360');
    }

    public function create()
    {
        // Limpiar el campo que no corresponde al tipo seleccionado
        if ($this->tipoContenido === 'pdf') {
            $this->enlaceMemoria = null;
        } else {
            $this->pdfMemoria = null;
        }

        $this->validate([
            'tituloMemoria' => 'required|string|max:255',
            'descripcionMemoria' => 'required|string',
            'autorMemoria' => 'required|string|max:255',
            'imgMemoria' => 'required|image|max:2048',
            'estadoMemoria' => 'required|in:borrador,publicado,archivado',
            'enlaceMemoria' => 'nullable|string|max:255|required_if:tipoContenido,enlace',
            'pdfMemoria' => 'nullable|file|mimes:pdf|max:20480|required_if:tipoContenido,pdf',
            'staff' => 'nullable|string',
        ]);

        $pdfPath = $this->pdfMemoria ? $this->pdfMemoria->store('memorias/documentos', 'uploads') : null;
        $imagePath = $this->imgMemoria->store('memorias/imagenes', 'uploads');

        modelMemoria::create([
            'tituloMemoria' => $this->tituloMemoria,
            'descripcionMemoria' => $this->descripcionMemoria,
            'autorMemoria' => $this->autorMemoria,
            'imgMemoria' => $imagePath,
            'enlaceMemoria' => $this->enlaceMemoria,
            'pdfMemoria' => $pdfPath,
            'estadoMemoria' => $this->estadoMemoria,
            'staff' => $this->staff,
        ]);

        session()->flash('success', '📜 Memoria registrada correctamente.');

        $this->resetForm();
        $this->dispatch('close-modal');
    }

    public function updated($propertyName)
    {
        if ($propertyName === 'isEditing' && !$this->isEditing) {
            $this->resetForm();
        }
        // Si cambia el tipo de contenido, limpiamos validaciones previas
        if ($propertyName === 'tipoContenido') {
            $this->resetValidation(['pdfMemoria', 'enlaceMemoria']);
        }
    }

    public function edit($id)
    {
        $memoria = modelMemoria::findOrFail($id);

        $this->memoriaId = $memoria->id;
        $this->isEditing = true;
        $this->tituloMemoria = $memoria->tituloMemoria;
        $this->descripcionMemoria = $memoria->descripcionMemoria;
        $this->autorMemoria = $memoria->autorMemoria;
        $this->enlaceMemoria = $memoria->enlaceMemoria;
        $this->estadoMemoria = $memoria->estadoMemoria;
        $this->imgMemoriaActual = $memoria->imgMemoria;
        $this->pdfMemoriaActual = $memoria->pdfMemoria;
        $this->staff = $memoria->staff;

        $this->imgMemoria = null;
        $this->pdfMemoria = null;

        // Determinar el tipo de contenido basado en los datos
        if ($memoria->enlaceMemoria) {
            $this->tipoContenido = 'enlace';
        } else {
            $this->tipoContenido = 'pdf';
        }
    }

    public function update()
    {
        // Limpiar para validación
        if ($this->tipoContenido === 'pdf') {
            $this->enlaceMemoria = null;
        } else {
            $this->pdfMemoria = null;
        }

        $rules = [
            'tituloMemoria' => 'required|string|max:255',
            'descripcionMemoria' => 'required|string',
            'autorMemoria' => 'required|string|max:255',
            'imgMemoria' => 'nullable|image|max:2048',
            'estadoMemoria' => 'required|in:borrador,publicado,archivado',
            'enlaceMemoria' => 'nullable|string|max:255|required_if:tipoContenido,enlace',
            'staff' => 'nullable|string',
        ];

        // Validar PDF solo si es necesario (no existe actual o se quiere cambiar mandatoriamente si no hubiera)
        // Si hay actual, es nulllable. Si no hay actual y el tipo es PDF, es required.
        if ($this->tipoContenido === 'pdf') {
            if ($this->pdfMemoriaActual) {
                $rules['pdfMemoria'] = 'nullable|file|mimes:pdf|max:20480';
            } else {
                $rules['pdfMemoria'] = 'required|file|mimes:pdf|max:20480';
            }
        } else {
            $rules['pdfMemoria'] = 'nullable';
        }

        $this->validate($rules);

        $memoria = modelMemoria::findOrFail($this->memoriaId);

        // Update Logic for PDF
        $pdfPath = $memoria->pdfMemoria;
        if ($this->tipoContenido === 'pdf') {
            if ($this->pdfMemoria) {
                $pdfPath = $this->pdfMemoria->store('memorias/documentos', 'uploads');
            }
        } else {
            $pdfPath = null; // Remove PDF if switching to link
        }

        $imagePath = $this->imgMemoria
            ? $this->imgMemoria->store('memorias/imagenes', 'uploads')
            : $memoria->imgMemoria;

        $memoria->update([
            'tituloMemoria' => $this->tituloMemoria,
            'descripcionMemoria' => $this->descripcionMemoria,
            'autorMemoria' => $this->autorMemoria,
            'imgMemoria' => $imagePath,
            'enlaceMemoria' => $this->enlaceMemoria,
            'pdfMemoria' => $pdfPath,
            'estadoMemoria' => $this->estadoMemoria,
            'staff' => $this->staff,
        ]);

        session()->flash('success', '📜 Memoria actualizada correctamente.');

        $this->resetForm();
        $this->dispatch('close-modal');
    }


    public function delete($id)
    {
        $memoria = modelMemoria::findOrFail($id);
        $memoria->delete();
        session()->flash('success', 'Memoria eliminada correctamente 🗑️');
    }

    public function resetForm()
    {
        $this->reset([
            'tituloMemoria',
            'descripcionMemoria',
            'autorMemoria',
            'imgMemoria',
            'enlaceMemoria',
            'pdfMemoria',
            'estadoMemoria',
            'staff',
            'memoriaId',
            'isEditing',
            'imgMemoriaActual',
            'pdfMemoriaActual'

        ]);

        $this->tipoContenido = 'pdf'; // Default reset
        // resetear validaciones
        $this->resetValidation();
    }
}
