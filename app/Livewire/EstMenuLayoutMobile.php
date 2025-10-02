<?php

namespace App\Livewire;

use Livewire\Component;

class EstMenuLayoutMobile extends Component
{
    public function render()
    {
        return view('livewire.est-menu-layout-mobile')
        ->layout('layouts.feed')
        ->title('Menu - Psiconet 360');
    }
}



