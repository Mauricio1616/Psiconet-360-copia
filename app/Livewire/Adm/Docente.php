<?php

namespace App\Livewire\Adm;

use App\Models\User;
use Livewire\Component;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Livewire\WithPagination;

class Docente extends Component
{
    use WithPagination;

    public $openModal = false;
    public $user_id;
    public $name;
    public $apellido;
    public $numeroCi;
    public $email;
    public $registroUniversitario;
    public $estadoCuenta;
    public $mostrarEliminados = false;

    // Search functionality if needed later, but keeping simple for now to match Usuario

    protected $rules = [
        'name' => 'required|string|min:3',
        'apellido' => 'required|string|min:2',
        'numeroCi' => 'required|string',
        'email' => 'required|email',
        'registroUniversitario' => 'required|string',
    ];

    public function render()
    {
        // Filter users who have the role 'docente'
        $query = User::role('docente')->with('materias');

        if ($this->mostrarEliminados) {
            $query->onlyTrashed();
        }

        $usuarios = $query->orderBy('id', 'desc')->get();

        return view('livewire.admin.docente.index', compact('usuarios'))
            ->layout('layouts.admin');
    }

    // --- Crear nuevo docente ---
    public function abrirModal()
    {
        $this->resetInput();
        $this->openModal = true;
    }

    // --- Editar docente ---
    public function editar($id)
    {
        $usuario = User::withTrashed()->findOrFail($id);
        $this->user_id = $usuario->id;
        $this->name = $usuario->name;
        $this->apellido = $usuario->apellido;
        $this->numeroCi = $usuario->numeroCi;
        $this->email = $usuario->email;
        $this->registroUniversitario = $usuario->registroUniversitario;

        $this->openModal = true;
    }

    // --- Guardar o actualizar ---
    public function create()
    {
        $this->validate();

        // Check for email uniqueness
        if (!$this->user_id) {
            $this->validate(['email' => 'unique:users,email']);
        } else {
            $this->validate(['email' => 'unique:users,email,' . $this->user_id]);
        }

        if ($this->user_id) {
            $usuario = User::withTrashed()->find($this->user_id);
            $usuario->update([
                'name' => $this->name,
                'apellido' => $this->apellido,
                'numeroCi' => $this->numeroCi,
                'email' => $this->email,
                'registroUniversitario' => $this->registroUniversitario,
            ]);
            $usuario->assignRole('docente'); // Ensure role is maintained
        } else {
            // 1. Check if user exists by CI (including trashed)
            $existingUserByCi = User::withTrashed()->where('numeroCi', $this->numeroCi)->first();

            // 2. Check if user exists by Registro Universitario (including trashed)
            $existingUserByRegistro = User::withTrashed()->where('registroUniversitario', $this->registroUniversitario)->first();

            // Collision Logic
            if ($existingUserByCi) {
                // If we found a user by CI, we prioritize this match as "the same person"

                // However, we must ensure that the NEW registroUniversitario they provided 
                // doesn't belong to *someone else* (unless it's the same user ID, which is implied if they matched both... 
                // but here we are checking if $existingUserByRegistro is DIFFERENT from $existingUserByCi)

                if ($existingUserByRegistro && $existingUserByRegistro->id !== $existingUserByCi->id) {
                    $this->addError('registroUniversitario', 'El Registro Universitario ya pertenece a otro usuario.');
                    return;
                }

                if ($existingUserByCi->trashed()) {
                    // Restore and update
                    $existingUserByCi->restore();
                    $existingUserByCi->update([
                        'name' => $this->name,
                        'apellido' => $this->apellido,
                        'email' => $this->email,
                        'registroUniversitario' => $this->registroUniversitario,
                        'password' => Hash::make($this->numeroCi),
                    ]);
                    $existingUserByCi->assignRole('docente');

                    session()->flash('success', 'El docente estaba en la papelera y ha sido restaurado exitosamente.');
                    $this->resetInput();
                    $this->openModal = false;
                    return;
                } else {
                    // User active, duplicate error
                    $this->addError('numeroCi', 'Ya existe un usuario con este C.I.');
                    return;
                }
            }

            // If Not found by CI...
            if ($existingUserByRegistro) {
                // We found someone by Register, but not by CI. 
                // This implies the Register is taken by someone else (active or trashed).
                $this->addError('registroUniversitario', 'El Registro Universitario ya pertenece a otro usuario.');
                return;
            }

            // If not exists by either unique key, create new
            $usuario = User::create([
                'name' => $this->name,
                'apellido' => $this->apellido,
                'numeroCi' => $this->numeroCi,
                'email' => $this->email,
                'registroUniversitario' => $this->registroUniversitario,
                'password' => Hash::make($this->numeroCi),
            ]);
            $usuario->assignRole('docente');
        }

        session()->flash('success', $this->user_id
            ? 'Docente actualizado correctamente.'
            : 'Docente creado correctamente.');

        $this->resetInput();
        $this->openModal = false;
    }

    // --- Eliminar usuario ---
    public function delete($id)
    {
        $usuario = User::find($id);
        if ($usuario) {
            $usuario->delete();
            session()->flash('success', 'Docente eliminado correctamente.');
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
        ]);
    }

    public function updateEstado($id)
    {
        $usuario = User::withTrashed()->find($id); // Find even if trashed? No, estado usually for active users.
        // But matching Usuario.php, let's stick to simple find unless requested.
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

    public function verActivos()
    {
        $this->mostrarEliminados = false;
    }

    public function restaurar($id)
    {
        $user = User::withTrashed()->find($id);

        if ($user && $user->trashed()) {
            $user->restore();
            session()->flash('success', 'Docente restaurado correctamente.');
        }
        // $this->mostrarEliminados = false; // Mantener vista actual
    }

    public function eliminarPermanentemente($id)
    {
        $user = User::withTrashed()->find($id);

        if ($user && $user->trashed()) {
            $user->forceDelete();
            session()->flash('success', 'Docente eliminado permanentemente.');
        }
    }
}
