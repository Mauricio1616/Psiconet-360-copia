<?php

namespace App\Livewire\Public;

use Livewire\Component;
use App\Models\Boletin as BoletinModel;

class Boletin extends Component
{
    public $selectedBoletin = null;
    public $showModal = false;

    public function openModal($id)
    {
        $this->selectedBoletin = BoletinModel::find($id);
        if ($this->selectedBoletin) {
            $this->showModal = true;
        }
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->selectedBoletin = null;
    }

    public function render()
    {
        $boletines = BoletinModel::where('estadoBoletin', 'publicado')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('livewire.public.boletin', compact('boletines'))
            ->layout('layouts.public', ['title' => 'Boletines']);
    }
}
