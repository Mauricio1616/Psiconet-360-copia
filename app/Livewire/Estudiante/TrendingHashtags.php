<?php

namespace App\Livewire\Estudiante;

use App\Models\Hashtag;
use Livewire\Component;

class TrendingHashtags extends Component
{
    public function render()
    {
        $trending = Hashtag::orderBy('contador_uso', 'desc')
            ->limit(10)
            ->get();

        return view('livewire.estudiante.trending-hashtags', [
            'trending' => $trending
        ]);
    }
}
