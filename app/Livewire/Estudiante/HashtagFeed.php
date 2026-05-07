<?php

namespace App\Livewire\Estudiante;

use App\Models\Hashtag;
use App\Models\Publicacion;
use Livewire\Component;
use Livewire\WithPagination;

class HashtagFeed extends Component
{
    use WithPagination;

    public $hashtagSlug;
    public $hashtag;

    public function mount($slug)
    {
        $this->hashtagSlug = $slug;
        $this->hashtag = Hashtag::where('slug', $slug)->firstOrFail();
    }

    public function render()
    {
        $posts = Publicacion::whereHas('hashtags', function ($query) {
                $query->where('slug', $this->hashtagSlug);
            })
            ->with(['user', 'institucion', 'comentarios.user', 'reacciones.user'])
            ->where('reportadoPost', 0)
            ->latest()
            ->paginate(10);

        return view('livewire.estudiante.hashtag-feed', [
            'posts' => $posts
        ])->layout('layouts.feed')->title('#' . $this->hashtag->nombre . ' - Psiconet 360');
    }
}
