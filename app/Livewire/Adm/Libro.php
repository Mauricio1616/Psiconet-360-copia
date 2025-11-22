<?php

namespace App\Livewire\Adm;

use Livewire\Component;
use App\Models\Libro as modelLibro;
use Livewire\WithFileUploads;

class Libro extends Component
{
    use WithFileUploads;

    protected $listeners = ['resetForm' => 'resetForm'];

    public $archivoLibro, $portadaLibro, $tituloLibro, $autorLibro, $categoriaLibro, $descripcionLibro, $estadoLibro, $areaLibro, $asignaturaLibro;
    public $libroId = null;
    public $isEditing = false;
    public $archivoLibroActual = null;
    public $portadaLibroActual = null;
    public $categorias = [
        'Psicología', 'Otro',
    ];

    public function render()
    {
        $libros = modelLibro::with('user')->orderBy('created_at', 'desc')->get();
        return view('livewire.admin.biblioteca.index', compact('libros'))
            ->layout('layouts.admin')
            ->title('Biblioteca - Psiconet 360');
    }

    public function create()
    {
        $this->validate([
            'tituloLibro'      => 'required|string|max:255',
            'autorLibro'       => 'required|string|max:255',
            'categoriaLibro'   => 'nullable|string|max:255',
            'descripcionLibro' => 'nullable|string',
            'estadoLibro'      => 'required|in:borrador,publicado,archivado',
            'archivoLibro'     => 'required|file|mimes:pdf|max:20480', // 20 MB
            'portadaLibro'     => 'nullable|image|max:2048',
            'areaLibro'        => 'nullable|string|max:255',
            'asignaturaLibro'  => 'nullable|string|max:255',
        ]);

        $pdfPath   = $this->archivoLibro->store('biblioteca/libros', 'uploads');
        $imagePath = $this->portadaLibro ? $this->portadaLibro->store('biblioteca/portadas', 'uploads') : null;

        modelLibro::create([
            'user_id'          => auth()->id(),
            'tituloLibro'      => $this->tituloLibro,
            'autorLibro'       => $this->autorLibro,
            'categoriaLibro'   => $this->categoriaLibro,
            'descripcionLibro' => $this->descripcionLibro,
            'estadoLibro'      => $this->estadoLibro,
            'archivoLibro'     => $pdfPath,
            'portadaLibro'     => $imagePath,
            'areaLibro'        => $this->areaLibro,
            'asignaturaLibro'  => $this->asignaturaLibro,
        ]);

        session()->flash('success', '📚 Libro registrado correctamente.');

        $this->resetForm();
        $this->dispatch('close-modal');
    }

    public function updated($propertyName)
    {
        if ($propertyName === 'isEditing' && !$this->isEditing) {
            $this->resetForm();
        }
    }

    public function edit($id)
    {
        $libro = modelLibro::findOrFail($id);

        $this->libroId = $libro->id;
        $this->isEditing = true;
        $this->tituloLibro = $libro->tituloLibro;
        $this->autorLibro = $libro->autorLibro;
        $this->categoriaLibro = $libro->categoriaLibro;
        $this->descripcionLibro = $libro->descripcionLibro;
        $this->estadoLibro = $libro->estadoLibro;
        $this->areaLibro = $libro->areaLibro;
        $this->asignaturaLibro = $libro->asignaturaLibro;
        $this->archivoLibroActual = $libro->archivoLibro;
        $this->portadaLibroActual = $libro->portadaLibro;
        $this->archivoLibro = null;
        $this->portadaLibro = null;
    }

    public function update()
    {
        $this->validate([
            'tituloLibro'      => 'required|string|max:255',
            'autorLibro'       => 'required|string|max:255',
            'categoriaLibro'   => 'nullable|string|max:255',
            'descripcionLibro' => 'nullable|string',
            'estadoLibro'      => 'required|in:borrador,publicado,archivado',
            'archivoLibro'     => 'nullable|file|mimes:pdf|max:20480', // 20 MB - opcional en edición
            'portadaLibro'     => 'nullable|image|max:2048',
            'areaLibro'        => 'nullable|string|max:255',
            'asignaturaLibro'  => 'nullable|string|max:255',
        ]);

        $libro = modelLibro::findOrFail($this->libroId);

        $pdfPath = $this->archivoLibro
            ? $this->archivoLibro->store('biblioteca/libros', 'uploads')
            : $libro->archivoLibro;

        $imagePath = $this->portadaLibro
            ? $this->portadaLibro->store('biblioteca/portadas', 'uploads')
            : $libro->portadaLibro;

        $libro->update([
            'tituloLibro'      => $this->tituloLibro,
            'autorLibro'       => $this->autorLibro,
            'categoriaLibro'  => $this->categoriaLibro,
            'descripcionLibro' => $this->descripcionLibro,
            'estadoLibro'      => $this->estadoLibro,
            'archivoLibro'     => $pdfPath,
            'portadaLibro'     => $imagePath,
            'areaLibro'        => $this->areaLibro,
            'asignaturaLibro'  => $this->asignaturaLibro,
        ]);

        session()->flash('success', '📚 Libro actualizado correctamente.');

        $this->resetForm();
        $this->dispatch('close-modal');
    }

    public function resetForm()
    {
        $this->reset([
            'tituloLibro','autorLibro','categoriaLibro','descripcionLibro',
            'estadoLibro','archivoLibro','portadaLibro','areaLibro','asignaturaLibro',
            'libroId','isEditing','archivoLibroActual','portadaLibroActual'
        ]);
    }

    public function updateEstado($id, $nuevoEstado)
    {
        $libro = modelLibro::findOrFail($id);
        $libro->estadoLibro = $nuevoEstado;
        $libro->save();
        session()->flash('success', 'Estado del libro actualizado correctamente ✅');
    }
    public function delete($id)
    {
        $libro = modelLibro::findOrFail($id);
        $libro->delete();
        session()->flash('success', 'Libro eliminado correctamente 🗑️');
    }

}
