<?php

namespace App\Livewire\Estudiante;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

// modelo de publicaciones
use App\Models\Publicacion;
use App\Models\User;
use App\Models\Comentario;
use App\Models\Reaccion;
use Illuminate\Support\Facades\Storage;

class Perfil extends Component
{
    use WithFileUploads;

    public $name;
    public $apellido;
    public $numWhatsapp;
    public $email;
    public $registroUniversitario;
    public $numeroCi;
    public $password;
    public $password_confirmation;
    public $profile_photo;

    public $editMode = false; // ← variable para activar/desactivar edición

    // reacciones y comentarios
    public $comentarioId; // id del post donde se comenta
    public $reaccionTipo; // tipo de reacción (like, love, etc.)
    public $openCommentModal = false;
    public $selectedPost;
    public $comentario = '';

    public function mount()
    {
        $user = Auth::user();
        $this->name = $user->name;
        $this->apellido = $user->apellido;
        $this->numWhatsapp = $user->numWhatsapp;
        $this->email = $user->email;
        $this->registroUniversitario = $user->registroUniversitario;
        $this->numeroCi = $user->numeroCi;
    }

    public function updatedProfilePhoto()
    {
        $this->validate([
            'profile_photo' => 'image|max:2048|mimes:jpeg,png',
        ]);
    }

    public function save()
    {
        $user = Auth::user();

        $this->validate([
            'name' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'numWhatsapp' => 'nullable|string|max:20',
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'registroUniversitario' => ['required', Rule::unique('users')->ignore($user->id)],
            'numeroCi' => ['required', Rule::unique('users')->ignore($user->id)],
            'password' => 'nullable|string|min:6|confirmed',
        ]);
        if ($this->profile_photo) {
            Storage::disk('uploads')->makeDirectory('profile_photos');

            $filename = Str::random(20) . '.jpg'; // salida forzada a JPG

            $path = Storage::disk('uploads')->path('profile_photos/' . $filename);

            // Crear imagen desde el archivo subido
            $src = imagecreatefromstring(file_get_contents($this->profile_photo->getRealPath()));

            // Obtener dimensiones originales
            $width  = imagesx($src);
            $height = imagesy($src);

            // Determinar lado mínimo para hacer el recorte cuadrado
            $minSide = min($width, $height);

            // Calcular coordenadas para recortar al centro
            $srcX = ($width  - $minSide) / 2;
            $srcY = ($height - $minSide) / 2;

            // Crear lienzo 1080x1080
            $dst = imagecreatetruecolor(1080, 1080);

            // Copiar y redimensionar el recorte central
            imagecopyresampled(
                $dst,
                $src,
                0,
                0,           // destino (esquina sup-izq)
                $srcX,
                $srcY,   // origen (recorte centrado)
                1080,
                1080,     // tamaño destino
                $minSide,
                $minSide // tamaño origen
            );

            // --- Compresión (ejemplo calidad 75) ---
            imagejpeg($dst, $path, 50);

            // Liberar memoria
            imagedestroy($src);
            imagedestroy($dst);

            // Guardar ruta relativa
            $user->profile_photo_path = 'profile_photos/' . $filename;
        }


        $user->name = $this->name;
        $user->apellido = $this->apellido;
        $user->numWhatsapp = $this->numWhatsapp;
        $user->email = $this->email;
        $user->registroUniversitario = $this->registroUniversitario;
        $user->numeroCi = $this->numeroCi;

        if ($this->password) {
            $user->password = Hash::make($this->password);
        }

        $user->save();
        $this->editMode = false;

        session()->flash('success', 'Perfil actualizado correctamente.');
    }

    public function render()
    {
        // mostrar las publicaciones del usuario
        $user = Auth::user();
        $publicaciones = Publicacion::with(['user', 'comentarios.user', 'reacciones.user'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return view('livewire.estudiante.perfil.index', compact('publicaciones'))
            ->layout('layouts.feed')
            ->title('Perfil - Psiconet 360');
    }

     // COMENTARIOS---------------------------------

    public function abrirModalComentario($postId)
    {
        $this->selectedPost = Publicacion::with(['user', 'comentarios.user', 'reacciones.user'])
            ->findOrFail($postId);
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

        $comentariosCount = $this->selectedPost->comentarios()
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
        $existe = $publicacion->reacciones()
            ->where('user_id', auth()->id())
            ->exists();

        if ($existe) {
            session()->flash('error', 'Solo puedes reaccionar una vez.');
            return;
        }

        $publicacion->reacciones()->create([
            'user_id' => auth()->id(),
            'tipo' => $tipo,
        ]);

        session()->flash('success', 'Has reaccionado a la publicación.');
    }
}

