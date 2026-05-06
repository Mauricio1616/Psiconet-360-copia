<?php

namespace App\Livewire\Adm;

use Livewire\Component;
use App\Models\Boletin as modelBoletin;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Boletin extends Component
{
    use WithFileUploads;
    use WithPagination;

    protected $listeners = ['resetForm' => 'resetForm'];

    public $tituloBoletin, $descripcionBoletin, $autorBoletin, $imgBoletin, $enlaceBoletin, $pdfBoletin, $estadoBoletin, $staff;
    public $boletinId = null;
    public $isEditing = false;
    public $imgBoletinActual = null;
    public $pdfBoletinActual = null;
    public $tipoContenido = 'pdf'; // 'pdf' or 'enlace'
    public $search = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $boletines = modelBoletin::where('tituloBoletin', 'like', '%' . $this->search . '%')
            ->orWhere('autorBoletin', 'like', '%' . $this->search . '%')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.admin.boletin.index', compact('boletines'))
            ->layout('layouts.admin')
            ->title('Boletines - Psiconet 360');
    }

    public function create()
    {
        // Limpiar el campo que no corresponde al tipo seleccionado
        if ($this->tipoContenido === 'pdf') {
            $this->enlaceBoletin = null;
        } else {
            $this->pdfBoletin = null;
        }

        $this->validate([
            'tituloBoletin' => 'required|string|max:255',
            'descripcionBoletin' => 'required|string',
            'autorBoletin' => 'required|string|max:255',
            'imgBoletin' => 'required|image|max:2048',
            'estadoBoletin' => 'required|in:borrador,publicado,archivado',
            'enlaceBoletin' => 'nullable|string|max:255|required_if:tipoContenido,enlace',
            'pdfBoletin' => 'nullable|file|mimes:pdf|max:20480|required_if:tipoContenido,pdf',
            'staff' => 'nullable|string',
        ]);

        $pdfPath = $this->pdfBoletin ? $this->pdfBoletin->store('boletines/documentos', 'uploads') : null;
        $imagePath = $this->imgBoletin->store('boletines/imagenes', 'uploads');

        modelBoletin::create([
            'tituloBoletin' => $this->tituloBoletin,
            'descripcionBoletin' => $this->descripcionBoletin,
            'autorBoletin' => $this->autorBoletin,
            'imgBoletin' => $imagePath,
            'enlaceBoletin' => $this->enlaceBoletin,
            'pdfBoletin' => $pdfPath,
            'estadoBoletin' => $this->estadoBoletin,
            'staff' => $this->staff,
        ]);

        session()->flash('success', '📰 Boletín registrado correctamente.');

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
            $this->resetValidation(['pdfBoletin', 'enlaceBoletin']);
        }
    }

    public function edit($id)
    {
        $boletin = modelBoletin::findOrFail($id);

        $this->boletinId = $boletin->id;
        $this->isEditing = true;
        $this->tituloBoletin = $boletin->tituloBoletin;
        $this->descripcionBoletin = $boletin->descripcionBoletin;
        $this->autorBoletin = $boletin->autorBoletin;
        $this->enlaceBoletin = $boletin->enlaceBoletin;
        $this->estadoBoletin = $boletin->estadoBoletin;
        $this->staff = $boletin->staff;
        $this->imgBoletinActual = $boletin->imgBoletin;
        $this->pdfBoletinActual = $boletin->pdfBoletin;

        $this->imgBoletin = null;
        $this->pdfBoletin = null;

        // Determinar el tipo de contenido basado en los datos
        if ($boletin->enlaceBoletin) {
            $this->tipoContenido = 'enlace';
        } else {
            $this->tipoContenido = 'pdf';
        }
    }

    public function update()
    {
        // Limpiar para validación
        if ($this->tipoContenido === 'pdf') {
            $this->enlaceBoletin = null;
        } else {
            $this->pdfBoletin = null;
        }

        $rules = [
            'tituloBoletin' => 'required|string|max:255',
            'descripcionBoletin' => 'required|string',
            'autorBoletin' => 'required|string|max:255',
            'imgBoletin' => 'nullable|image|max:2048',
            'estadoBoletin' => 'required|in:borrador,publicado,archivado',
            'enlaceBoletin' => 'nullable|string|max:255|required_if:tipoContenido,enlace',
            'staff' => 'nullable|string',
        ];

        // Validar PDF solo si es necesario
        if ($this->tipoContenido === 'pdf') {
            if ($this->pdfBoletinActual) {
                $rules['pdfBoletin'] = 'nullable|file|mimes:pdf|max:20480';
            } else {
                $rules['pdfBoletin'] = 'required|file|mimes:pdf|max:20480';
            }
        } else {
            $rules['pdfBoletin'] = 'nullable';
        }

        $this->validate($rules);

        $boletin = modelBoletin::findOrFail($this->boletinId);

        // Update Logic for PDF
        $pdfPath = $boletin->pdfBoletin;
        if ($this->tipoContenido === 'pdf') {
            if ($this->pdfBoletin) {
                $pdfPath = $this->pdfBoletin->store('boletines/documentos', 'uploads');
            }
        } else {
            $pdfPath = null;
        }

        $imagePath = $this->imgBoletin
            ? $this->imgBoletin->store('boletines/imagenes', 'uploads')
            : $boletin->imgBoletin;

        $boletin->update([
            'tituloBoletin' => $this->tituloBoletin,
            'descripcionBoletin' => $this->descripcionBoletin,
            'autorBoletin' => $this->autorBoletin,
            'imgBoletin' => $imagePath,
            'enlaceBoletin' => $this->enlaceBoletin,
            'pdfBoletin' => $pdfPath,
            'estadoBoletin' => $this->estadoBoletin,
            'staff' => $this->staff,
        ]);

        session()->flash('success', '📰 Boletín actualizado correctamente.');

        $this->resetForm();
        $this->dispatch('close-modal');
    }


    public function delete($id)
    {
        $boletin = modelBoletin::findOrFail($id);
        $boletin->delete();
        session()->flash('success', 'Boletín eliminado correctamente 🗑️');
    }

    public function resetForm()
    {
        $this->reset([
            'tituloBoletin',
            'descripcionBoletin',
            'autorBoletin',
            'imgBoletin',
            'enlaceBoletin',
            'pdfBoletin',
            'estadoBoletin',
            'boletinId',
            'isEditing',
            'imgBoletinActual',
            'pdfBoletinActual',
            'staff'
        ]);
        $this->tipoContenido = 'pdf'; // Default reset
    }
}
