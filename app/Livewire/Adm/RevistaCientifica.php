<?php

namespace App\Livewire\Adm;

use Livewire\Component;

use Livewire\WithFileUploads;
use Livewire\WithPagination;
use App\Models\RevistaCientifica as modelRevista;

class RevistaCientifica extends Component
{
    use WithFileUploads;
    use WithPagination;

    protected $listeners = ['resetForm' => 'resetForm'];

    public $tituloRevista, $descripcionRevista, $autorRevista, $imgRevista, $enlaceRevista, $pdfRevista, $estadoRevista, $staff;
    public $revistaId = null;
    public $isEditing = false;
    public $imgRevistaActual = null;
    public $pdfRevistaActual = null;
    public $tipoContenido = 'pdf'; // 'pdf' or 'enlace'
    public $search = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $revistas = modelRevista::where('tituloRevista', 'like', '%' . $this->search . '%')
            ->orWhere('autorRevista', 'like', '%' . $this->search . '%')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.admin.revistas.index', compact('revistas'))
            ->layout('layouts.admin')
            ->title('Revistas Científicas - Psiconet 360');
    }

    public function create()
    {
        if ($this->tipoContenido === 'pdf') {
            $this->enlaceRevista = null;
        } else {
            $this->pdfRevista = null;
        }

        $this->validate([
            'tituloRevista' => 'required|string|max:255',
            'descripcionRevista' => 'required|string',
            'autorRevista' => 'required|string|max:255',
            'imgRevista' => 'required|image|max:2048',
            'estadoRevista' => 'required|in:borrador,publicado,archivado',
            'enlaceRevista' => 'nullable|string|max:255|required_if:tipoContenido,enlace',
            'pdfRevista' => 'nullable|file|mimes:pdf|max:20480|required_if:tipoContenido,pdf',
            'staff' => 'nullable|string',
        ]);

        $pdfPath = $this->pdfRevista ? $this->pdfRevista->store('revistas/documentos', 'uploads') : null;
        $imagePath = $this->imgRevista->store('revistas/imagenes', 'uploads');

        modelRevista::create([
            'tituloRevista' => $this->tituloRevista,
            'descripcionRevista' => $this->descripcionRevista,
            'autorRevista' => $this->autorRevista,
            'imgRevista' => $imagePath,
            'enlaceRevista' => $this->enlaceRevista,
            'pdfRevista' => $pdfPath,
            'estadoRevista' => $this->estadoRevista,
            'staff' => $this->staff,
        ]);

        session()->flash('success', '📄 Revista registrada correctamente.');

        $this->resetForm();
        $this->dispatch('close-modal');
    }

    public function updated($propertyName)
    {
        if ($propertyName === 'isEditing' && !$this->isEditing) {
            $this->resetForm();
        }
        if ($propertyName === 'tipoContenido') {
            $this->resetValidation(['pdfRevista', 'enlaceRevista']);
        }
    }

    public function edit($id)
    {
        $revista = modelRevista::findOrFail($id);

        $this->revistaId = $revista->id;
        $this->isEditing = true;
        $this->tituloRevista = $revista->tituloRevista;
        $this->descripcionRevista = $revista->descripcionRevista;
        $this->autorRevista = $revista->autorRevista;
        $this->enlaceRevista = $revista->enlaceRevista;
        $this->estadoRevista = $revista->estadoRevista;
        $this->imgRevistaActual = $revista->imgRevista;
        $this->pdfRevistaActual = $revista->pdfRevista;
        $this->staff = $revista->staff;

        $this->imgRevista = null;
        $this->pdfRevista = null;

        if ($revista->enlaceRevista) {
            $this->tipoContenido = 'enlace';
        } else {
            $this->tipoContenido = 'pdf';
        }
    }

    public function update()
    {
        if ($this->tipoContenido === 'pdf') {
            $this->enlaceRevista = null;
        } else {
            $this->pdfRevista = null;
        }

        $rules = [
            'tituloRevista' => 'required|string|max:255',
            'descripcionRevista' => 'required|string',
            'autorRevista' => 'required|string|max:255',
            'imgRevista' => 'nullable|image|max:2048',
            'estadoRevista' => 'required|in:borrador,publicado,archivado',
            'enlaceRevista' => 'nullable|string|max:255|required_if:tipoContenido,enlace',
            'staff' => 'nullable|string',
        ];

        if ($this->tipoContenido === 'pdf') {
            if ($this->pdfRevistaActual) {
                $rules['pdfRevista'] = 'nullable|file|mimes:pdf|max:20480';
            } else {
                $rules['pdfRevista'] = 'required|file|mimes:pdf|max:20480';
            }
        } else {
            $rules['pdfRevista'] = 'nullable';
        }

        $this->validate($rules);

        $revista = modelRevista::findOrFail($this->revistaId);

        $pdfPath = $revista->pdfRevista;
        if ($this->tipoContenido === 'pdf') {
            if ($this->pdfRevista) {
                $pdfPath = $this->pdfRevista->store('revistas/documentos', 'uploads');
            }
        } else {
            $pdfPath = null;
        }

        $imagePath = $this->imgRevista
            ? $this->imgRevista->store('revistas/imagenes', 'uploads')
            : $revista->imgRevista;

        $revista->update([
            'tituloRevista' => $this->tituloRevista,
            'descripcionRevista' => $this->descripcionRevista,
            'autorRevista' => $this->autorRevista,
            'imgRevista' => $imagePath,
            'enlaceRevista' => $this->enlaceRevista,
            'pdfRevista' => $pdfPath,
            'estadoRevista' => $this->estadoRevista,
            'staff' => $this->staff,
        ]);

        session()->flash('success', '📄 Revista actualizada correctamente.');

        $this->resetForm();
        $this->dispatch('close-modal');
    }

    public function delete($id)
    {
        $revista = modelRevista::findOrFail($id);
        $revista->delete();
        session()->flash('success', 'Revista eliminada correctamente 🗑️');
    }

    public function resetForm()
    {
        $this->reset([
            'tituloRevista',
            'descripcionRevista',
            'autorRevista',
            'imgRevista',
            'enlaceRevista',
            'pdfRevista',
            'estadoRevista',
            'staff',
            'revistaId',
            'isEditing',
            'imgRevistaActual',
            'pdfRevistaActual'
        ]);

        $this->tipoContenido = 'pdf';
        $this->resetValidation();
    }
}
