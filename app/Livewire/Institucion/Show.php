<?php

namespace App\Livewire\Institucion;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Institucion;
use App\Models\Publicacion;

class Show extends Component
{
    use WithFileUploads;

    public $institucion;
    public $contenidoPost;
    public $imagenesPost = [];
    public $newImages = []; // Temporario para permitir adjuntar secuencialmente
    public $openModal = false;

    // COMENTARIOS Y REACCIONES (opcional para reutilizar vistas)
    public $openCommentModal = false;
    public $selectedPost;
    public $comentario = '';

    public function mount($slug)
    {
        $this->institucion = Institucion::where('slug', $slug)->firstOrFail();
    }

    public function toggleFollow()
    {
        $user = auth()->user();
        if ($this->institucion->seguidores()->where('user_id', $user->id)->exists()) {
            $this->institucion->seguidores()->detach($user->id);
        } else {
            $this->institucion->seguidores()->attach($user->id);
        }
    }

    // MODAL METHODS
    public function abrirModal()
    {
        $this->openModal = true;
    }

    public function cerrarModal()
    {
        $this->openModal = false;
        $this->contenidoPost = '';
        $this->imagenesPost = [];
    }

    public function updatedNewImages()
    {
        $this->validate([
            'newImages.*' => 'image|max:5120|mimes:jpeg,png',
        ]);

        foreach ($this->newImages as $image) {
            if (count($this->imagenesPost) < 10) {
                $this->imagenesPost[] = $image;
            }
        }
        
        $this->newImages = []; // Limpiar para el siguiente lote
    }

    public function removerImagen($index)
    {
        if (isset($this->imagenesPost[$index])) {
            unset($this->imagenesPost[$index]);
            $this->imagenesPost = array_values($this->imagenesPost);
        }
    }

    public function createPublicacion()
    {
        $messages = [
            'contenidoPost.required' => 'El contenido del post es obligatorio.',
            'contenidoPost.max' => 'El contenido del post no puede exceder los 1000 caracteres.',
            'imagenesPost.max' => 'No puedes subir más de 10 imágenes.',
            'imagenesPost.*.image' => 'El archivo debe ser una imagen.',
            'imagenesPost.*.max' => 'Cada imagen no puede exceder los 5MB.',
            'imagenesPost.*.mimes' => 'Cada imagen debe ser un archivo de tipo: jpeg, png.',
        ];

        $this->validate(
            [
                'contenidoPost' => 'required|string|max:1000',
                'imagenesPost' => 'nullable|array|max:10',
                'imagenesPost.*' => 'image|max:5120|mimes:jpeg,png',
            ],
            $messages,
        );

        $imagenesPaths = [];

        if (!empty($this->imagenesPost)) {
            Storage::disk('uploads')->makeDirectory('imagenes_posts');
            
            foreach ($this->imagenesPost as $imagen) {
                $extension = $imagen->getClientOriginalExtension();
                $filename = Str::random(20) . '.' . $extension;

                // Simple storage for now
                $tempPath = $imagen->storeAs('imagenes_posts', $filename, 'uploads');
                $imagenesPaths[] = $tempPath;
            }
        }

        // Crear publicación a nombre de la institución
        $publicacion = Publicacion::create([
            'user_id' => auth()->id(),
            'institucion_id' => $this->institucion->id,
            'contenidoPost' => $this->contenidoPost,
            'imagenes' => empty($imagenesPaths) ? null : $imagenesPaths,
        ]);

        // Sincronizar Hashtags
        $tags = \App\Helpers\HashtagHelper::extract($this->contenidoPost);
        \App\Helpers\HashtagHelper::sync($publicacion, $tags);

        $this->contenidoPost = '';
        $this->imagenesPost = [];
        $this->cerrarModal();

        $this->dispatch('alert', [
            'type' => 'success',
            'message' => 'Publicación creada exitosamente.',
        ]);
    }

    // MOCK METHODS FOR REACCIONES/COMENTARIOS to avoid errors if using feed views
    public function reaccionar($publicacionId, $tipo)
    {
        $publicacion = Publicacion::findOrFail($publicacionId);
        $existe = $publicacion->reacciones()->where('user_id', auth()->id())->exists();

        if ($existe) {
            $this->dispatch('alert', ['type' => 'error', 'message' => 'Solo puedes reaccionar una vez.']);
            return;
        }

        $publicacion->reacciones()->create(['user_id' => auth()->id(), 'tipo' => $tipo]);
    }

    public function abrirModalComentario($id)
    {
        $this->selectedPost = Publicacion::with('comentarios.user', 'user')->find($id);
        $this->openCommentModal = true;
    }

    public function cerrarModalComentario()
    {
        $this->openCommentModal = false;
        $this->selectedPost = null;
        $this->comentario = '';
    }

    public function crearComentarioModal()
    {
        $this->validate([
            'comentario' => 'required|string|max:200',
        ]);

        if ($this->selectedPost) {
            $this->selectedPost->comentarios()->create([
                'user_id' => auth()->id(),
                'contenido' => $this->comentario,
            ]);

            $this->comentario = '';
            // Recargar el post seleccionado para ver el nuevo comentario
            $this->selectedPost = Publicacion::with('comentarios.user', 'user')->find($this->selectedPost->id);
            
            $this->dispatch('alert', [
                'type' => 'success',
                'message' => 'Comentario agregado.'
            ]);
        }
    }

    public function togglePin($id)
    {
        $post = Publicacion::findOrFail($id);

        if ($post->user_id === auth()->id()) {
            $post->is_pinned = !$post->is_pinned;
            $post->save();

            $mensaje = $post->is_pinned ? 'Publicación anclada.' : 'Publicación desanclada.';
            session()->flash('success', $mensaje);
        }
    }

    public function render()
    {
        $publicaciones = $this->institucion->publicaciones()
            ->orderBy('is_pinned', 'desc')
            ->latest()
            ->get();

        return view('livewire.institucion.show', [
            'publicaciones' => $publicaciones,
        ])->layout('layouts.feed');
    }
}
