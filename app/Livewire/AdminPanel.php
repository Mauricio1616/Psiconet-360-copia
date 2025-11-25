<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Spatie\Permission\Models\Role;

class AdminPanel extends Component
{
    public $users;
    public $roles;

    public function mount()
    {
       if (!Auth::user() || !Auth::user()->hasAnyRole(['administrador','administrativo','editor','documentalista'])) {
    return redirect()->route('estudiante.feed')->with('error', 'No tienes permisos para acceder a esta página.');
}


        $this->loadData();
    }


    public function loadData()
    {
        $this->users = User::with('roles')->get();
        $this->roles = Role::all();
    }

    public function render()
    {
        return view('livewire.admin.panel.index')
            ->layout('layouts.admin')
            ->title('Panel Administrativo - Psiconet 360');
    }
}
