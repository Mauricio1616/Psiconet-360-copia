<?php

namespace App\Livewire\Public;

use Livewire\Component;
use App\Models\Memoria as MemoriaModel;

class Memoria extends Component
{
    public $selectedMemoria = null;
    public $showModal = false;

    public function openModal($id)
    {
        $this->selectedMemoria = MemoriaModel::find($id);
        if ($this->selectedMemoria) {
            $this->showModal = true;
        }
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->selectedMemoria = null;
    }

    public function render()
    {
        $memorias = MemoriaModel::where('estadoMemoria', 'publicado')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('livewire.public.memoria', compact('memorias'))
            ->layout('layouts.public', ['title' => 'Memorias']);
    }
}
