<?php

namespace App\Livewire\Estudiante;

use Illuminate\Support\Facades\Auth;
use App\Models\Publicacion;
use Livewire\WithFileUploads;

use Livewire\Component;

class FeedComponent extends Component
{
    use WithFileUploads;
    public $contenidoPost;
    public $imagenPost;
    public function mount()
    {

        // Verificar que el usuario sea estudiante
        if (!Auth::user()->hasRole('estudiante')) {
            abort(403, 'Acceso denegado. Solo los estudiantes pueden acceder al feed.');
        }
    }

    public function render()
    {
        $posts = Publicacion::with('user')->latest()->get();

        return view('livewire.estudiante.feed.index', compact('posts'))
            ->layout('layouts.feed')
            ->title('Feed - Psiconet 360');
    }
    public function createPublicacion()
    {
        $this->validate([
            'contenidoPost' => 'required|string|max:1000',
            'imagenPost' => 'nullable|image|max:2048'
        ]);
        $imagenPath = $this->imagenPost ? $this->imagenPost->store('imagenes_posts', 'public') : null;

        Publicacion::create([
            'user_id' => auth()->id(),
            'contenidoPost' => $this->contenidoPost,
            'imagenPost' => $imagenPath
        ]);

        $this->contenidoPost = '';
        $this->imagenPost = null;
        session()->flash('message', 'Publicación creada exitosamente.');
    }
}
