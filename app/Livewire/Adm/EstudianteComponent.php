<?php

namespace App\Livewire\Adm;

use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

use Livewire\Component;

class EstudianteComponent extends Component
{
    // modal
    public $openModal = false;
    // Campos del formulario
    public $name;
    public $apellido;
    public $numWhatsapp;
    public $email;
    public $registroUniversitario;
    public $numeroCi;
    public function render()
    {

        $usuarios = User::role('estudiante')->get();


        return view('livewire.admin.estudiante.index', compact('usuarios'))
            ->layout('layouts.admin')
            ->title('Lista de Estudiantes - Psiconet 360');
    }

    // registrar estudiante
     public function registrarEstudiante()
    {
        // Validaciones
        $this->validate([
            'name' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'numWhatsapp' => 'nullable|string|max:20',
            'email' => 'required|email|unique:users,email',
            'registroUniversitario' => 'required|string|max:20|unique:users,registroUniversitario',
            'numeroCi' => 'required|string|max:20|unique:users,numeroCi',
        ]);

        // Crear usuario
        $usuario = User::create([
            'name' => $this->name,
            'apellido' => $this->apellido,
            'numWhatsapp' => $this->numWhatsapp,
            'email' => $this->email,
            'registroUniversitario' => $this->registroUniversitario,
            'numeroCi' => $this->numeroCi,
            'password' => Hash::make('12345678'), // contraseña por defecto
        ]);

        // Asignar rol de estudiante
        $usuario->assignRole('estudiante');

        // Mensaje de éxito
        session()->flash('success', 'Estudiante registrado correctamente ✅');

        // Resetear campos y cerrar modal
        $this->reset(['name', 'apellido', 'numWhatsapp', 'email', 'registroUniversitario', 'numeroCi', 'openModal']);
    }
}
