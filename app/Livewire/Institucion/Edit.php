<?php

namespace App\Livewire\Institucion;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Models\Institucion;

class Edit extends Component
{
    use WithFileUploads;

    public $institucion;
    public $nombre;
    public $descripcion;
    public $email;
    public $telefono;
    public $profile_photo;
    public $portada_photo;

    protected function rules()
    {
        return [
            'nombre' => 'required|min:3|max:255',
            'descripcion' => 'nullable|string',
            'email' => 'nullable|email|max:255',
            'telefono' => 'nullable|string|max:50',
            'profile_photo' => 'nullable|image|max:2048',
            'portada_photo' => 'nullable|image|max:4096',
        ];
    }

    public function mount($slug)
    {
        $this->institucion = Institucion::where('slug', $slug)->firstOrFail();
        
        // Solo el creador puede editar
        if (auth()->id() !== $this->institucion->user_id) {
            abort(403);
        }

        $this->nombre = $this->institucion->nombre;
        $this->descripcion = $this->institucion->descripcion;
        $this->email = $this->institucion->email;
        $this->telefono = $this->institucion->telefono;
    }

    public function update()
    {
        $this->validate();

        $slug = $this->institucion->slug;
        if ($this->nombre !== $this->institucion->nombre) {
            $newSlug = Str::slug($this->nombre);
            $count = Institucion::where('slug', 'LIKE', "{$newSlug}%")->where('id', '!=', $this->institucion->id)->count();
            if ($count > 0) {
                $newSlug = $newSlug . '-' . ($count + 1);
            }
            $slug = $newSlug;
        }

        $profilePath = $this->institucion->profile_photo_path;
        if ($this->profile_photo) {
            if ($profilePath) {
                Storage::disk('public')->delete($profilePath);
            }
            $profilePath = $this->profile_photo->store('instituciones/profiles', 'public');
        }

        $portadaPath = $this->institucion->portada_photo_path;
        if ($this->portada_photo) {
            if ($portadaPath) {
                Storage::disk('public')->delete($portadaPath);
            }
            $portadaPath = $this->portada_photo->store('instituciones/portadas', 'public');
        }

        $this->institucion->update([
            'nombre' => $this->nombre,
            'slug' => $slug,
            'descripcion' => $this->descripcion,
            'email' => $this->email,
            'telefono' => $this->telefono,
            'profile_photo_path' => $profilePath,
            'portada_photo_path' => $portadaPath,
        ]);

        return redirect()->route('estudiante.instituciones.show', $this->institucion->slug);
    }

    public function render()
    {
        return view('livewire.institucion.edit')->layout('layouts.feed');
    }
}
