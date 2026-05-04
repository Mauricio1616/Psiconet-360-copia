<?php

namespace App\Livewire\Public;

use Livewire\Component;

use App\Models\RevistaCientifica as modelRevista;

class RevistaCientifica extends Component
{
    public $selectedRevista = null;
    public $showModal = false;

    public function openModal($id)
    {
        $this->selectedRevista = modelRevista::find($id);
        if ($this->selectedRevista) {
            $this->showModal = true;
        }
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->selectedRevista = null;
    }

    public function render()
    {
        $revistas = modelRevista::where('estadoRevista', 'publicado')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('livewire.public.revista', compact('revistas'))
            ->layout('layouts.public', ['title' => 'Revistas Científicas']);
    }
}
