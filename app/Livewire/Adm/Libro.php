<?php

namespace App\Livewire\Adm;

use Livewire\Component;
use App\Models\Libro as modelLibro;
use Livewire\WithFileUploads;

class Libro extends Component
{
    use WithFileUploads;

    public $archivoLibro, $portadaLibro, $tituloLibro, $autorLibro, $categoriaLibro, $descripcionLibro, $estadoLibro, $areaLibro, $asignaturaLibro;
    public $categorias = [
        'Educación', 'Psicología', 'Pedagogía', 'Tecnología', 'Ciencias Sociales',
        'Lengua y Literatura', 'Matemáticas', 'Historia', 'Cultura y Sociedad',
        'Infantil', 'Salud', 'Desarrollo Personal', 'Investigación', 'Arte y Creatividad',
        'Cuentos y Relatos', 'Manualidades y Recursos Didácticos',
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
            'archivoLibro'     => 'required|file|mimes:pdf|max:10240', // 10 MB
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

        $this->reset([
            'tituloLibro','autorLibro','categoriaLibro','descripcionLibro',
            'estadoLibro','archivoLibro','portadaLibro','areaLibro','asignaturaLibro'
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
