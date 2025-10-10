<?php

namespace App\Livewire\Adm;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\WithFileUploads;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\UsersImport;

use Livewire\Component;

class Estudiante extends Component
{
    use WithFileUploads;
    // modal
    public $openModal = false;
    // Campos del formulario
    public $name;
    public $apellido;
    public $numWhatsapp;
    public $email;
    public $registroUniversitario;
    public $numeroCi;

    // registro Masivo
    public $openModalMasivo = false;
    public $archivoExcel;
    public $errores = []; // declaras esta propiedad en tu componente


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
    // registro masivo
    public function abrirModalMasivo()
    {
        $this->reset('archivoExcel');
        $this->openModalMasivo = true;
    }
    public function cerrarModalMasivo()
    {
        $this->openModalMasivo = false;
    }
    public function importar()
    {
        $this->validate([
            'archivoExcel' => 'required|mimes:xlsx,xls',
        ]);

        $import = new UsersImport();
        Excel::import($import, $this->archivoExcel->getRealPath());

        // Guardar los errores del import en tu propiedad Livewire
        $this->errores = $import->errores;

        // Mensaje de éxito solo si no hay errores
        if (empty($this->errores)) {
            session()->flash('success', 'Usuarios importados correctamente.');
        }
    }
}
