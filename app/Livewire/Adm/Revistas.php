<?php

namespace App\Livewire\Adm;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Revista;
use Illuminate\Support\Facades\Storage;


class Revistas extends Component
{
    use WithFileUploads;

    public $revistas;
    public $tituloRevista, $urlRevista, $descripcionRevista, $categoriaRevista, $estadoRevista = 1, $portadaRevista;
    public $revista_id;
    public $modal = false;

    protected $rules = [
        'tituloRevista' => 'required|string|max:255',
        'urlRevista' => 'required|url',
        'descripcionRevista' => 'nullable|string',
        'categoriaRevista' => 'required|string|max:100',
        'estadoRevista' => 'required|boolean',
        'portadaRevista' => 'nullable|image|max:2048',
    ];

    public function mount()
    {
        $this->loadRevistas();
    }

    public function loadRevistas()
    {
        $this->revistas = Revista::orderBy('created_at', 'desc')->get();
    }

    public function abrirModal($revistaId = null)
    {
        $this->reset(['tituloRevista','urlRevista','descripcionRevista','categoriaRevista','estadoRevista','portadaRevista','revista_id']);
        $this->revista_id = $revistaId;

        if ($revistaId) {
            $revista = Revista::findOrFail($revistaId);
            $this->tituloRevista = $revista->tituloRevista;
            $this->urlRevista = $revista->urlRevista;
            $this->descripcionRevista = $revista->descripcionRevista;
            $this->categoriaRevista = $revista->categoriaRevista;
            $this->estadoRevista = $revista->estadoRevista;
        }

        $this->modal = true;
    }

    public function guardar()
    {
        $this->validate();

        $data = [
            'tituloRevista' => $this->tituloRevista,
            'urlRevista' => $this->urlRevista,
            'descripcionRevista' => $this->descripcionRevista,
            'categoriaRevista' => $this->categoriaRevista,
            'estadoRevista' => $this->estadoRevista,
        ];

        if ($this->portadaRevista) {
            $data['portadaRevista'] = $this->portadaRevista->store('portadas', 'public');
        }

        if ($this->revista_id) {
            $revista = Revista::findOrFail($this->revista_id);

            // Borrar portada antigua
            if ($this->portadaRevista && $revista->portadaRevista) {
                Storage::disk('public')->delete($revista->portadaRevista);
            }

            $revista->update($data);
            session()->flash('success', 'Revista actualizada correctamente.');
        } else {
            Revista::create($data);
            session()->flash('success', 'Revista registrada correctamente.');
        }

        $this->modal = false;
        $this->loadRevistas();
    }

    public function eliminar($revistaId)
    {
        $revista = Revista::findOrFail($revistaId);
        if ($revista->portadaRevista) {
            Storage::disk('public')->delete($revista->portadaRevista);
        }
        $revista->delete();
        $this->loadRevistas();
        session()->flash('success', 'Revista eliminada.');
    }

    public function render()
    {
        return view('livewire.admin.revistas.index')->layout('layouts.admin');
    }
}
