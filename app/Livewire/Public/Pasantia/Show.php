<?php

namespace App\Livewire\Public\Pasantia;

use Livewire\Component;
use App\Models\Pasantia;

class Show extends Component
{
    public $pasantia;

    public function mount($uuid)
    {
        $this->pasantia = Pasantia::where('uuid', $uuid)->firstOrFail();
    }

    public function render()
    {
        return view('livewire.public.pasantia.show')
            ->layout('layouts.guest') // Usar el layout público/guest
            ->title('Pasantía: ' . $this->pasantia->cargoPasantia);
    }
}
