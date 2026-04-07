<?php

namespace App\Livewire\Adm;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\UsersImport;
use Spatie\Permission\Models\Role;

use Livewire\Component;

class Estudiante extends Component
{
    use WithFileUploads, WithPagination;
    public $search = '';
    // modal
    public $openModal = false;
    // Campos del formulario
    public $name;
    public $apellido;
    public $numWhatsapp;
    public $email;
    public $registroUniversitario;
    public $numeroCi;
    public $password;

    // registro Masivo
    public $openModalMasivo = false;
    public $archivoExcel;
    public $errores = [];
    public $registrados = [];
    public $estudiante_id;
    public $estadoCuenta = true;

    public $mostrarEliminados = false;

    public $rolesSeleccionados = [];

    protected $rules = [
        'name' => 'required|string|min:3',
        'apellido' => 'required|string|min:2',
        'numeroCi' => 'required|string',
        'email' => 'required|email',
        'registroUniversitario' => 'required|string',
    ];
    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = User::role('estudiante');

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('apellido', 'like', '%' . $this->search . '%')
                  ->orWhere('email', 'like', '%' . $this->search . '%')
                  ->orWhere('registroUniversitario', 'like', '%' . $this->search . '%')
                  ->orWhere('numeroCi', 'like', '%' . $this->search . '%');
            });
        }

        $totalEstudiantes = User::role('estudiante')->count();

        if ($this->mostrarEliminados) {
            $usuarios = clone $query;
            $usuarios = $usuarios->onlyTrashed()->paginate(100);
        } else {
            $usuarios = $query->paginate(100);
        }

        $roles = Role::pluck('name', 'id');

        return view('livewire.admin.estudiante.index', compact('usuarios', 'roles', 'totalEstudiantes'))
            ->layout('layouts.admin')
            ->title('Lista de Estudiantes - Psiconet 360');
    }
    public function cambiarRol($id)
    {
        $user = User::find($id);
        $nuevoRol = $this->rolesSeleccionados[$id];

        $user->syncRoles([$nuevoRol]); // Cambia el rol del usuario
        session()->flash('success', "Rol actualizado a {$nuevoRol}");
    }

    public function abrirModal()
    {
        $this->resetInput();
        $this->openModal = true;
    }

    public function editar($id)
    {
        $estudiante = User::findOrFail($id);
        $this->estudiante_id = $estudiante->id;
        $this->name = $estudiante->name;
        $this->apellido = $estudiante->apellido;
        $this->numeroCi = $estudiante->numeroCi;
        $this->email = $estudiante->email;
        $this->registroUniversitario = $estudiante->registroUniversitario;
        $this->estadoCuenta = $estudiante->estadoCuenta;

        $this->openModal = true;
    }

    public function guardar()
    {
        $this->validate();

        $data = [
            'name' => $this->name,
            'apellido' => $this->apellido,
            'numeroCi' => $this->numeroCi,
            'email' => $this->email,
            'registroUniversitario' => $this->registroUniversitario,
            'estadoCuenta' => $this->estadoCuenta ?? true,
        ];

        // Solo actualizar contraseña si se ha ingresado una nueva
        if (!empty($this->password)) {
            $data['password'] = Hash::make($this->password);
        } elseif (!$this->estudiante_id) {
            // Si es nuevo y no ingresan contraseña, se usa el CI
            $data['password'] = Hash::make($this->numeroCi);
        }

        User::updateOrCreate(
            ['id' => $this->estudiante_id],
            $data
        );

        session()->flash('success', $this->estudiante_id
            ? 'Estudiante actualizado correctamente.'
            : 'Estudiante registrado correctamente.');

        $this->resetInput();
        $this->openModal = false;
    }
    private function resetInput()
    {
        $this->reset([
            'estudiante_id',
            'name',
            'apellido',
            'numeroCi',
            'email',
            'registroUniversitario',
            'estadoCuenta',
            'password'
        ]);

        $this->resetErrorBag();
        $this->resetValidation();
    }
    // registro masivo
    public function abrirModalMasivo()
    {
        $this->reset('archivoExcel', 'errores', 'registrados');
        $this->openModalMasivo = true;
    }
    public function cerrarModalMasivo()
    {
        $this->openModalMasivo = false;
    }
    public function importar()
    {
        // Prevenir Error 500 por Timeout de 60 segundos con Excel archivos grandes
        set_time_limit(0);

        $this->validate([
            'archivoExcel' => 'required|mimes:xlsx,xls,csv',
        ]);

        $import = new UsersImport();

        Excel::import($import, $this->archivoExcel->getRealPath());

        // Convertir los Failures en arrays simples
        $this->errores = collect($import->failures())->map(function ($failure) {
            return [
                'fila' => $failure->row(),
                'errores' => $failure->errors(),
                'datos' => $failure->values(),
            ];
        })->toArray();

        $this->registrados = $import->registrados;

        if (empty($this->errores) && count($this->registrados) > 0) {
            session()->flash('success', 'Se han importado ' . count($this->registrados) . ' estudiantes correctamente.');
        } elseif (!empty($this->errores) && count($this->registrados) > 0) {
            session()->flash('warning', 'Se importaron ' . count($this->registrados) . ' estudiantes, pero hubo ' . count($this->errores) . ' errores.');
        } elseif (empty($this->registrados) && !empty($this->errores)) {
             session()->flash('error', 'No se pudo importar ningún estudiante debido a errores.');
        }
    }


    public function updateEstado($id, $valor)
    {
        $usuario = User::find($id);
        if ($usuario) {
            $usuario->estadoCuenta = $valor;
            $usuario->save();
            session()->flash('success', 'Estado de cuenta actualizado correctamente.');
        }
    }

    public function delete($id)
    {
        $usuario = User::find($id);
        if ($usuario) {
            $usuario->delete();
            session()->flash('success', 'Estudiante eliminado correctamente.');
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
