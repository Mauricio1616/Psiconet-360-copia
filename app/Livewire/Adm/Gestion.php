<?php

namespace App\Livewire\Adm;


use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Gestion as GestionModel;

class Gestion extends Component
{
    use WithPagination;

    public $anio, $periodo, $nombre, $inicio, $fin, $estado;
    public $gestion_id;
    public $isOpen = 0;
    public $search = '';

    public function render()
    {
        $gestions = GestionModel::where('nombre', 'like', '%' . $this->search . '%')
            ->orWhere('anio', 'like', '%' . $this->search . '%')
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('livewire.admin.gestion.index', compact('gestions'))
        ->layout('layouts.admin');

    }

    public function create()
    {
        $this->resetInputFields();
        $this->openModal();
    }

    public function openModal()
    {
        $this->isOpen = true;
    }

    public function closeModal()
    {
        $this->isOpen = false;
    }

    private function resetInputFields()
    {
        $this->anio = '';
        $this->periodo = '';
        $this->nombre = '';
        $this->inicio = '';
        $this->fin = '';
        $this->estado = false;
        $this->gestion_id = '';
    }

    public function store()
    {
        $this->validate([
            'anio' => 'required',
            'periodo' => 'required',
            'nombre' => 'required',
            'inicio' => 'nullable|date',
            'fin' => 'nullable|date',
        ]);

        GestionModel::create([
            'anio' => $this->anio,
            'periodo' => $this->periodo,
            'nombre' => $this->nombre,
            'inicio' => $this->inicio,
            'fin' => $this->fin,
            'estado' => $this->estado ? 1 : 0,
        ]);

        session()->flash('message', 'Gestión creada exitosamente.');

        $this->closeModal();
        $this->resetInputFields();
    }

    public function edit($id)
    {
        $gestion = GestionModel::findOrFail($id);
        $this->gestion_id = $id;
        $this->anio = $gestion->anio;
        $this->periodo = $gestion->periodo;
        $this->nombre = $gestion->nombre;
        $this->inicio = $gestion->inicio;
        $this->fin = $gestion->fin;
        $this->estado = $gestion->estado;

        $this->openModal();
    }

    public function update()
    {
        $this->validate([
            'anio' => 'required',
            'periodo' => 'required',
            'nombre' => 'required',
            'inicio' => 'nullable|date',
            'fin' => 'nullable|date',
        ]);

        if ($this->gestion_id) {
            $gestion = GestionModel::find($this->gestion_id);
            $gestion->update([
                'anio' => $this->anio,
                'periodo' => $this->periodo,
                'nombre' => $this->nombre,
                'inicio' => $this->inicio,
                'fin' => $this->fin,
                'estado' => $this->estado ? 1 : 0,
            ]);

            session()->flash('message', 'Gestión actualizada exitosamente.');
            $this->closeModal();
            $this->resetInputFields();
        }
    }

    public function delete($id)
    {
        GestionModel::find($id)->delete();
        session()->flash('message', 'Gestión eliminada exitosamente.');
    }
}
