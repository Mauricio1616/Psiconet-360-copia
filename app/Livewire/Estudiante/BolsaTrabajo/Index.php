<?php

namespace App\Livewire\Estudiante\BolsaTrabajo;

use Livewire\Component;
use App\Models\BolsaTrabajo;
use App\Models\Postulacion;
use Livewire\WithFileUploads;

class Index extends Component
{
    use WithFileUploads;

    public $searchCargo = '';
    public $searchEmpresa = '';
    public $searchUbicacion = '';
    public $searchContrato = '';

    public $showModal = false;
    public $selectedOferta = null;
    
    public $showPostularModal = false;
    public $curriculum;
    public $cartaPresentacion;

    public function render()
    {
        $query = BolsaTrabajo::query()
            ->where('estadoTrabajo', 'Activa')
            ->where(function($q) {
                $q->whereNull('fechaLimitePostulacion')
                  ->orWhere('fechaLimitePostulacion', '>=', now()->toDateString());
            });

        if ($this->searchCargo) {
            $query->where('cargoTrabajo', 'like', '%' . $this->searchCargo . '%');
        }

        if ($this->searchEmpresa) {
            $query->where('empresaTrabajo', 'like', '%' . $this->searchEmpresa . '%');
        }

        if ($this->searchUbicacion) {
            $query->where('ubicacionTrabajo', 'like', '%' . $this->searchUbicacion . '%');
        }

        if ($this->searchContrato) {
            $query->where('tipoContrato', $this->searchContrato);
        }

        $ofertas = $query->orderBy('created_at', 'desc')->get();

        return view('livewire.estudiante.bolsa-trabajo.index', compact('ofertas'))
            ->layout('layouts.feed')
            ->title('Bolsa de Trabajo');
    }

    public function verDetalles($id)
    {
        $this->selectedOferta = BolsaTrabajo::findOrFail($id);
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->selectedOferta = null;
    }

    public function openPostularModal()
    {
        if(!$this->selectedOferta) return;
        
        // Verificar si ya postuló
        $yaPostulo = Postulacion::where('trabajo_id', $this->selectedOferta->id)
                                ->where('estudiante_id', auth()->id())
                                ->exists();
        
        if($yaPostulo) {
            session()->flash('error', 'Ya has postulado a esta oferta anteriormente.');
            return;
        }

        $this->showModal = false;
        $this->showPostularModal = true;
    }

    public function closePostularModal()
    {
        $this->showPostularModal = false;
        $this->reset(['curriculum', 'cartaPresentacion']);
    }

    public function postular()
    {
        $this->validate([
            'curriculum' => 'required|mimes:pdf|max:5120', // Solo PDFs, max 5MB
            'cartaPresentacion' => 'nullable|string|max:1000'
        ]);

        if(!$this->selectedOferta) return;

        // Doble validación de seguridad
        $yaPostulo = Postulacion::where('trabajo_id', $this->selectedOferta->id)
                                ->where('estudiante_id', auth()->id())
                                ->exists();
        
        if($yaPostulo) {
            session()->flash('error', 'Ya has postulado a esta oferta anteriormente.');
            $this->closePostularModal();
            return;
        }

        $cvPath = $this->curriculum->store('postulaciones', 'public');

        Postulacion::create([
            'trabajo_id' => $this->selectedOferta->id,
            'estudiante_id' => auth()->id(),
            'curriculum' => $cvPath,
            'cartaPresentacion' => $this->cartaPresentacion,
            'estadoPostulacion' => 'Pendiente'
        ]);

        session()->flash('success', '¡Postulación enviada con éxito!');
        $this->closePostularModal();
    }
}
