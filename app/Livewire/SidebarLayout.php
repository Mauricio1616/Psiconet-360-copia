<?php

namespace App\Livewire;

use Livewire\Component;


class SidebarLayout extends Component
{
    public $modulo = 'feedComponent'; // módulo inicial

    public function seleccionarModulo($modulo)
    {
        $this->modulo = $modulo;
    }

    public function render()
    {
        return view('livewire.sidebar-layout');
    }
}
