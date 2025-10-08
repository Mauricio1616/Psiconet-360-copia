<?php

namespace App\Livewire\Adm;

use Livewire\Component;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class Roles extends Component
{
    public $roles, $permissions;
    public $name, $roleId;
    public $selectedPermissions = [];
    public $openModal = false;
    public $openModalPermiso = false;
    public $description;



    protected function rules()
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                'unique:roles,name,' . ($this->roleId ?? 'NULL')
            ],
            'selectedPermissions' => 'array',
            'selectedPermissions.*' => 'string|max:255',
        ];
    }

    public function mount()
    {
        $this->loadData();
    }

    public function loadData()
    {
        $this->roles = Role::with('permissions')->get();
        $this->permissions = Permission::all();
    }

    public function create()
    {
        $this->openModal = true;
        $this->reset(['name', 'selectedPermissions', 'roleId']);
    }
    public function createPermiso()
    {
        $this->openModalPermiso = true;
        $this->reset(['name', 'selectedPermissions', 'roleId']);
    }
    public function openModalPermiso()
    {
        $this->openModalPermiso = true;
    }


    public function openModal($id = null)
    {
        $this->resetValidation();
        $this->reset(['name', 'selectedPermissions', 'roleId', 'openModal']);

        if ($id) {
            $this->edit($id);
        } else {
            $this->openModal = true;
        }
    }

    public function edit($id)
    {
        $role = Role::findOrFail($id);
        $this->roleId = $role->id;
        $this->name = $role->name;
        $this->selectedPermissions = $role->permissions->pluck('name')->toArray();
        $this->openModal = true;
    }
    public function savePermiso()
    {
        $this->validate([
            'name' => 'required|string|max:255|unique:permissions,name',
            'description' => 'nullable|string|max:255',
        ]);

        Permission::create([
            'name' => $this->name,
            'description' => $this->description,
            'guard_name' => 'web',
        ]);

        session()->flash('success', 'Permiso creado correctamente ✅');
        $this->reset(['name', 'description', 'openModalPermiso']);
        $this->loadData();
    }


    public function save()
    {
        $this->validate();

        try {
            if ($this->roleId) {
                // Actualizar rol existente
                $role = Role::findOrFail($this->roleId);
                $role->name = $this->name;
                $role->guard_name = 'web'; // asegurar el guard
                $role->save();
            } else {
                // Crear nuevo rol
                $role = Role::create([
                    'name' => $this->name,
                    'guard_name' => 'web',
                ]);
            }

            // Sincronizar permisos de forma segura
            $permissions = collect($this->selectedPermissions)
                ->unique()
                ->map(fn($perm) => Permission::firstOrCreate([
                    'name' => $perm,
                    'guard_name' => 'web'
                ]));

            $role->syncPermissions($permissions);

            session()->flash('success', $this->roleId ? 'Rol actualizado ✅' : 'Rol creado ✅');

            $this->reset(['name', 'selectedPermissions', 'roleId', 'openModal']);
            $this->loadData();
        } catch (\Exception $e) {
            session()->flash('error', 'Error al guardar el rol: ' . $e->getMessage());
            \Log::error('Error guardando rol', [
                'error' => $e->getMessage(),
                'roleId' => $this->roleId,
                'name' => $this->name,
                'permissions' => $this->selectedPermissions
            ]);
        }
    }

    public function delete($id)
    {
        try {
            $role = Role::findOrFail($id);

            // Evitar eliminar roles críticos
            if (in_array(strtolower($role->name), ['administrador', 'admin', 'super-admin'])) {
                session()->flash('error', 'No se puede eliminar el rol ' . $role->name . ' ❌');
                return;
            }

            // Desasignar permisos y usuarios antes de eliminar
            $role->syncPermissions([]);
            if (method_exists($role, 'users')) {
                $role->users()->detach();
            }

            $role->delete();

            session()->flash('success', 'Rol eliminado ✅');
        } catch (\Exception $e) {
            session()->flash('error', 'Error al eliminar rol: ' . $e->getMessage());
            \Log::error('Error eliminando rol', [
                'error' => $e->getMessage(),
                'roleId' => $id
            ]);
        }
    }

    public function render()
    {
        $this->loadData();

        return view('livewire.admin.roles.index')
            ->layout('layouts.admin');
    }
}
