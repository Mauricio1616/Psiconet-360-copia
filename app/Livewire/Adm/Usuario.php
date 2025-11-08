<?php

namespace App\Livewire\Adm;

use App\Models\User;
use Livewire\Component;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class Usuario extends Component
{
    public $usuarios = [];
    public $openModal = false;
    public $user_id;
    public $name;
    public $apellido;
    public $numeroCi;
    public $email;
    public $registroUniversitario;
    public $estadoCuenta;
    public $rol;
      public $mostrarEliminados = false;

    protected $rules = [
        'name' => 'required|string|min:3',
        'apellido' => 'required|string|min:2',
        'numeroCi' => 'required|string',
        'email' => 'required|email',
        'registroUniversitario' => 'required|string',
        'rol' => 'required|string',
    ];

    public function render()
    {
        $this->usuarios = User::role(['administrador', 'administrativo', 'docente'])->get();
        $roles = Role::whereIn('name', ['administrador', 'administrativo', 'docente','estudiante'])->pluck('name', 'id');

        return view('livewire.admin.usuario.index', compact('roles'))
            ->layout('layouts.admin');
    }

    // --- Crear nuevo usuario ---
    public function abrirModal()
    {
        $this->resetInput();
        $this->openModal = true;
    }

    // --- Editar usuario ---
    public function editar($id)
    {
        $usuario = User::findOrFail($id);
        $this->user_id = $usuario->id;
        $this->name = $usuario->name;
        $this->apellido = $usuario->apellido;
        $this->numeroCi = $usuario->numeroCi;
        $this->email = $usuario->email;
        $this->registroUniversitario = $usuario->registroUniversitario;
        $this->rol = $usuario->getRoleNames()->first();

        $this->openModal = true;
    }

    // --- Guardar o actualizar ---
    public function create()
    {
        $this->validate();

        $usuario = User::updateOrCreate(
            ['id' => $this->user_id],
            [
                'name' => $this->name,
                'apellido' => $this->apellido,
                'numeroCi' => $this->numeroCi,
                'email' => $this->email,
                'registroUniversitario' => $this->registroUniversitario,
                // 🔐 Contraseña siempre será el número de CI
                'password' => Hash::make($this->numeroCi),
            ]
        );

        // Asignar o actualizar rol
        $usuario->syncRoles([$this->rol]);

        session()->flash('success', $this->user_id
            ? 'Usuario actualizado correctamente.'
            : 'Usuario creado correctamente.');

        $this->resetInput();
        $this->openModal = false;
    }

    // --- Eliminar usuario ---
    public function delete($id)
    {
        $usuario = User::find($id);
        if ($usuario) {
            $usuario->delete();
            session()->flash('success', 'Usuario eliminado correctamente.');
        }
    }

    // --- Limpiar campos ---
    private function resetInput()
    {
        $this->reset([
            'user_id',
            'name',
            'apellido',
            'numeroCi',
            'email',
            'registroUniversitario',
            'rol'
        ]);
    }
    public function updateEstado($id)
    {
        $usuario = User::find($id);
        if ($usuario) {
            $usuario->estadoCuenta = !$usuario->estadoCuenta;
            $usuario->save();
            session()->flash('success', 'Estado de cuenta actualizado correctamente.');
        }
    }

    public function registrosEliminados()
    {
        $this->mostrarEliminados = true;
    }

    public function restaurar($id)
    {
        $user = User::withTrashed()->find($id);

        if ($user && $user->trashed()) {
            $user->restore();
            session()->flash('success', 'Usuario restaurado correctamente.');
        }
        $this->mostrarEliminados = false;
    }
    public function eliminarPermanentemente($id)
    {
        $user = User::withTrashed()->find($id);

        if ($user && $user->trashed()) {
            $user->forceDelete();
            session()->flash('success', 'Usuario eliminado permanentemente.');
        }
    }
}
