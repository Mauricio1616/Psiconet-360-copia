<?php

namespace App\Livewire\Institucion;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Str;
use App\Models\Institucion;

class Create extends Component
{
    use WithFileUploads;

    public $nombre;
    public $descripcion;
    public $email;
    public $telefono;
    public $profile_photo;
    public $portada_photo;

    protected $rules = [
        'nombre' => 'required|min:3|max:255',
        'descripcion' => 'nullable|string',
        'email' => 'nullable|email|max:255',
        'telefono' => 'nullable|string|max:50',
        'profile_photo' => 'nullable|image|max:2048',
        'portada_photo' => 'nullable|image|max:4096',
    ];

    public function save()
    {
        $this->validate();

        $slug = Str::slug($this->nombre);
        // Ensure unique slug
        $count = Institucion::where('slug', 'LIKE', "{$slug}%")->count();
        if ($count > 0) {
            $slug = $slug . '-' . ($count + 1);
        }

        $profilePath = null;
        if ($this->profile_photo) {
            $profilePath = $this->profile_photo->store('instituciones/profiles', 'public');
        }

        $portadaPath = null;
        if ($this->portada_photo) {
            $portadaPath = $this->portada_photo->store('instituciones/portadas', 'public');
        }

        $institucion = Institucion::create([
            'nombre' => $this->nombre,
            'slug' => $slug,
            'descripcion' => $this->descripcion,
            'email' => $this->email,
            'telefono' => $this->telefono,
            'profile_photo_path' => $profilePath,
            'portada_photo_path' => $portadaPath,
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('estudiante.instituciones.show', $institucion->slug);
    }

    public function render()
    {
        return view('livewire.institucion.create')->layout('layouts.feed');
    }
}
