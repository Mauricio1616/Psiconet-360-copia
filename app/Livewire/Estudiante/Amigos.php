<?php

namespace App\Livewire\Estudiante;

use Livewire\Component;
use App\Models\User;
use Livewire\Attributes\On;

class Amigos extends Component
{
    public $perPage = 30;
    public $loading = false;
    public $hasMore = true;
    public $readyToLoad = false;

    public function loadInitial()
    {
        $this->readyToLoad = true;
    }

    #[On('load-more')]
    public function loadMore()
    {
        if ($this->loading || !$this->hasMore) {
            return;
        }

        $this->loading = true;
        
        $totalUsers = User::where('id', '!=', auth()->id())->count();
        
        if ($this->perPage >= $totalUsers) {
            $this->hasMore = false;
            $this->loading = false;
            return;
        }

        sleep(1); // Simular carga
        $this->perPage += 30;

        if ($this->perPage >= $totalUsers) {
            $this->hasMore = false;
        }

        $this->loading = false;
    }

    public function render()
    {
        $usuarios = $this->readyToLoad
            ? User::where('id', '!=', auth()->id())
                ->latest()
                ->simplePaginate($this->perPage)
            : collect();

        return view('livewire.estudiante.amigos.index', compact('usuarios'))
            ->layout('layouts.feed')
            ->title('Amigos - Psiconet 360');
    }
}
