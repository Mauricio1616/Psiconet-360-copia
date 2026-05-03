<?php

namespace App\Livewire\Estudiante;

use Illuminate\Support\Facades\Auth;
use App\Models\Publicacion;
use Livewire\WithFileUploads;
use Livewire\Attributes\On;
use Livewire\Component;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;


use Spatie\ImageOptimizer\OptimizerChainFactory;
use Spatie\ImageOptimizer\Optimizers\Jpegoptim;

class Feed extends Component
{
    use WithFileUploads;

    public $contenidoPost;
    public $imagenPost;
    // public $post;
    public $readyToLoad = false;
    public $perPage = 10; // cantidad inicial
    public $loading = false; // prevenir múltiples cargas
    public $hasMore = true; // controlar si hay más posts
    public $openModal = false;

    // reacciones y comentarios
    // public $reaccionTipo; // tipo de reacción (like, love, etc.)
    public $openCommentModal = false;
    public $selectedPost;
    public $comentario = '';

    public function mount()
    {
        if (!Auth::check()) {
            abort(403, 'Acceso denegado. Debes iniciar sesión.');
        }
    }

    #[On('load-more')]
    public function loadMore()
    {
        // Evitar múltiples cargas simultáneas
        if ($this->loading || !$this->hasMore) {
            return;
        }

        $this->loading = true;

        // Obtener el total de posts disponibles
        $totalPosts = Publicacion::count();

        // Si ya hemos cargado todos los posts, no cargar más
        if ($this->perPage >= $totalPosts) {
            $this->hasMore = false;
            $this->loading = false;
            return;
        }

        sleep(1); // Simular carga (remover en producción)
        $this->perPage += 10;

        // Verificar si aún hay más posts después de esta carga
        if ($this->perPage >= $totalPosts) {
            $this->hasMore = false;
        }

        $this->loading = false;
    }

    public function loadPosts()
    {
        sleep(1);
        $this->readyToLoad = true;

        // Verificar si hay posts para mostrar el infinite scroll
        $totalPosts = Publicacion::count();
        $this->hasMore = $totalPosts > $this->perPage;
    }

    public function render()
    {
        $posts = $this->readyToLoad
            ? Publicacion::with(['user', 'institucion', 'comentarios.user', 'reacciones.user'])
            ->where('reportadoPost', 0)
                ->orderBy('is_pinned', 'desc')
                ->latest()
                ->simplePaginate($this->perPage)
            : collect();

        return view('livewire.estudiante.feed.index', compact('posts'))->layout('layouts.feed')->title('Feed - Psiconet 360');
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
        $this->imagenPost = null;
    }

    public function removerImagen()
    {
        $this->imagenPost = null;
    }

    public function createPublicacion()
    {
        $messages = [
            'contenidoPost.required' => 'El contenido del post es obligatorio.',
            'contenidoPost.max' => 'El contenido del post no puede exceder los 500 caracteres.',
            'imagenPost.image' => 'El archivo debe ser una imagen.',
            'imagenPost.max' => 'La imagen no puede exceder los 5MB.',
            'imagenPost.mimes' => 'La imagen debe ser un archivo de tipo: jpeg, png.',
        ];

        $this->validate(
            [
                'contenidoPost' => 'required|string|max:500',
                'imagenPost' => 'nullable|image|max:5120|mimes:jpeg,png',
            ],
            $messages,
        );

        $imagenesPaths = [];

        if ($this->imagenPost) {
            // Crear carpeta si no existe
            Storage::disk('uploads')->makeDirectory('imagenes_posts');

            // Generar nombre aleatorio
            $extension = $this->imagenPost->getClientOriginalExtension();
            $filename = Str::random(20) . '.' . $extension;

            // Crear imagen desde archivo
            $image = imagecreatefromstring(file_get_contents($this->imagenPost->getRealPath()));

            // Si es PNG -> convertir a JPG con fondo blanco
            if (strtolower($extension) === 'png') {
                $jpg = imagecreatetruecolor(imagesx($image), imagesy($image));
                $white = imagecolorallocate($jpg, 255, 255, 255);
                imagefill($jpg, 0, 0, $white);
                imagecopy($jpg, $image, 0, 0, 0, 0, imagesx($image), imagesy($image));
                imagedestroy($image);
                $image = $jpg;
                $filename = pathinfo($filename, PATHINFO_FILENAME) . '.jpg';
            }

            // Guardar temporalmente
            $tempPath = sys_get_temp_dir() . '/' . $filename;
            imagejpeg($image, $tempPath, 75);
            imagedestroy($image);

            // Subir al disco público
            Storage::disk('uploads')->put('imagenes_posts/' . $filename, file_get_contents($tempPath));

            // Eliminar temporal
            unlink($tempPath);

            $imagenesPaths[] = 'imagenes_posts/' . $filename;
        }

        Publicacion::create([
            'user_id' => auth()->id(),
            'contenidoPost' => $this->contenidoPost,
            'imagenes' => empty($imagenesPaths) ? null : $imagenesPaths,
        ]);

        // Resetear formulario
        $this->contenidoPost = '';
        $this->imagenPost = null;
        $this->cerrarModal();

        $this->dispatch('alert', [
            'type' => 'success',
            'message' => 'Publicación creada exitosamente.',
        ]);
    }

    public function eliminarPost($id)
    {
        $post = Publicacion::findOrFail($id);
        // Eliminar imágenes si existen
        if (is_array($post->imagenes) && count($post->imagenes) > 0) {
            foreach ($post->imagenes as $imagen) {
                Storage::disk('uploads')->delete($imagen);
            }
        }
        $post->delete();

        session()->flash('success', 'Publicación eliminada exitosamente.');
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

    // COMENTARIOS---------------------------------

    public function abrirModalComentario($postId)
    {
        $this->selectedPost = Publicacion::with(['user', 'comentarios.user', 'reacciones.user'])->findOrFail($postId);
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

        $comentariosCount = $this->selectedPost
            ->comentarios()
            ->where('user_id', auth()->id())
            ->count();

        if ($comentariosCount >= 2) {
            session()->flash('error', 'Solo puedes comentar 2 veces por publicación.');
            return;
        }

        $this->selectedPost->comentarios()->create([
            'user_id' => auth()->id(),
            'contenido' => $this->comentario,
        ]);

        $this->comentario = '';
        $this->selectedPost->load('comentarios.user'); // actualizar comentarios en tiempo real
    }
    // REACCIONES ---------------------------------

    public function reaccionar($publicacionId, $tipo)
    {
        $publicacion = Publicacion::findOrFail($publicacionId);

        // Verificar si el usuario ya reaccionó
        $existe = $publicacion
            ->reacciones()
            ->where('user_id', auth()->id())
            ->exists();

        if ($existe) {
            $this->dispatch('alert', [
                'type' => 'error',
                'message' => 'Solo puedes reaccionar una vez.',
            ]);
            return;
        }

        $publicacion->reacciones()->create([
            'user_id' => auth()->id(),
            'tipo' => $tipo,
        ]);

        $this->dispatch('alert', [
                'type' => 'success',
                'message' => '👌',
            ]);
    }

    public function compartir($postId)
    {
        $post = Publicacion::find($postId);

        // Generar un enlace único (ejemplo con slug o id encriptado)
        $url = route('posts.show', $post->id);

        // Si quieres copiar al portapapeles desde Livewire, emite un evento JS
        $this->dispatch('copiarEnlace', $url);
    }
    public function show(Publicacion $post)
    {
        return view('livewire.estudiante.feed.show', compact('post'));
    }
    // REPORTAR ---------------------------------
    public function reportar($id, $motivo = null)
    {
        $post = Publicacion::findOrFail($id);
        $user = auth()->user();

        if ($post->isReportedBy($user)) {
            $this->dispatch('alert', [
                'type' => 'warning',
                'message' => 'Ya has reportado esta publicación.',
            ]);
            return;
        }
        $post->report($user, $motivo);
        $this->dispatch('alert', [
            'type' => 'success',
            'message' => 'Publicación reportada exitosamente.',
        ]);
    }
}
