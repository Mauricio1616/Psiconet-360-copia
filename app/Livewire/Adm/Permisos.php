<?php

namespace App\Livewire\Adm;

use Livewire\Component;
use Spatie\Permission\Models\Permission;

class Permisos extends Component
{
    public $permisos;
    public $editingId = null;       // ID del permiso que estamos editando
    public $editingDescription = ''; // Contenido editable

    

    public function mount()
    {
        $this->permisos = Permission::orderBy('name')->get();
    }


    // Iniciar edición
    public function edit($id)
    {
        $permiso = Permission::find($id);
        if ($permiso) {
            $this->editingId = $id;
            $this->editingDescription = $permiso->description;
        }
    }

    // Guardar descripción
    public function update()
    {
        $permiso = Permission::find($this->editingId);
        if ($permiso) {
            $permiso->description = $this->editingDescription;
            $permiso->save();

            $this->editingId = null;
            $this->editingDescription = '';
            $this->permisos = Permission::all(); // refrescar lista
            session()->flash('success', 'Descripción actualizada correctamente.');
        }
    }

    // Cancelar edición
    public function cancel()
    {
        $this->editingId = null;
        $this->editingDescription = '';
    }

    // Eliminar permiso
    public function delete($id)
    {
        $permiso = Permission::find($id);

        if (!$permiso) {
            session()->flash('error', 'Permiso no encontrado.');
            return;
        }

        // Verificar si algún usuario tiene este permiso
        $usuariosConPermiso = \App\Models\User::permission($permiso->name)->count();

        if ($usuariosConPermiso > 0) {
            session()->flash('error', 'No se puede eliminar este permiso porque hay usuarios que lo usan.');
            return;
        }

        // Si no hay usuarios con este permiso, eliminar
        $permiso->delete();
        $this->permisos = Permission::orderBy('name')->get(); // refrescar lista
        session()->flash('success', 'Permiso eliminado correctamente.');
        // resetear flash
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.admin.permisos.index')
            ->layout('layouts.admin');
    }
}
