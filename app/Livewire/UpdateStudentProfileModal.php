<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UpdateStudentProfileModal extends Component
{
    public $showModal = false;
    public $updateComplete = false;
    
    public $numWhatsapp;
    public $numeroCi;
    public $numeroCi_confirmation;
    public $email;
    public $genero;
    public $fechaNacimiento;
    
    public $user;

    public function mount()
    {
        $this->user = Auth::user();
        if ($this->user && $this->user->hasRole('estudiante') && !$this->user->datos_actualizados) {
            $this->showModal = true;
            $this->numWhatsapp = $this->user->numWhatsapp;
            $this->numeroCi = $this->user->numeroCi;
            $this->email = $this->user->email;
            $this->genero = $this->user->genero;
            $this->fechaNacimiento = $this->user->fechaNacimiento;
        }
    }

    public function updateProfile()
    {
        $this->validate([
            'numWhatsapp' => 'required|string|max:255',
            'numeroCi' => ['required', 'string', 'max:255', 'confirmed', Rule::unique('users')->ignore($this->user->id)],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('users')->ignore($this->user->id)],
            'genero' => 'nullable|string|max:255',
            'fechaNacimiento' => 'nullable|date',
        ]);

        $this->user->update([
            'numWhatsapp' => $this->numWhatsapp,
            'numeroCi' => $this->numeroCi,
            'email' => $this->email,
            'genero' => $this->genero,
            'fechaNacimiento' => $this->fechaNacimiento,
            'password' => Hash::make($this->numeroCi),
            'datos_actualizados' => true,
        ]);

        $this->updateComplete = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        return redirect()->route('dashboard'); // O recargar la página
    }

    public function render()
    {
        return view('livewire.update-student-profile-modal');
    }
}
