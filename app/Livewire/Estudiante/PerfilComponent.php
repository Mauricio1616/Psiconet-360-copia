<?php

namespace App\Livewire\Estudiante;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class PerfilComponent extends Component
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
            'email' => ['required','email', Rule::unique('users')->ignore($user->id)],
            'registroUniversitario' => ['required', Rule::unique('users')->ignore($user->id)],
            'numeroCi' => ['required', Rule::unique('users')->ignore($user->id)],
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        if ($this->profile_photo) {
            $filename = Str::random(20) . '.' . $this->profile_photo->getClientOriginalExtension();
            $path = $this->profile_photo->storeAs('profile_photos', $filename, 'public');
            $user->profile_photo_path = $path;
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

        session()->flash('success', 'Perfil actualizado correctamente.');
    }

    public function render()
    {
        return view('livewire.estudiante.perfil.index')
            ->layout('layouts.feed')
            ->title('Perfil - Psiconet 360');
    }
}
