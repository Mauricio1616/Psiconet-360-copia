<?php

namespace App\Livewire\Adm\BolsaTrabajo;

use Livewire\Component;
use App\Models\BolsaTrabajo;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

class Index extends Component
{
    use WithFileUploads;

    public $ofertas, $ofertaId;
    public $isEditing = false;
    public $showTrashed = false;

    // Campos del modelo
    public $imagenOferta, $imagenOfertaActual;
    public $empresaTrabajo;
    public $cargoTrabajo;
    public $tipoContrato;
    public $salarioTrabajo;
    public $horarioTrabajo;
    public $descripcionTrabajo;
    public $funcionesTrabajo;
    public $requisitosTrabajo;
    public $ubicacionTrabajo;
    public $numeroWhatsappTrabajo;
    public $correoElectronicoTrabajo;
    public $fechaLimitePostulacion;
    public $estadoTrabajo = 'Activa';

    // Filtros
    public $search = '';
    public $estadoFilter = '';
    public $contratoFilter = '';

    protected $listeners = ['resetForm' => 'resetForm'];

    public function render()
    {
        $query = BolsaTrabajo::query();

        if ($this->showTrashed) {
            $query->onlyTrashed();
        }

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('empresaTrabajo', 'like', '%' . $this->search . '%')
                  ->orWhere('cargoTrabajo', 'like', '%' . $this->search . '%')
                  ->orWhere('ubicacionTrabajo', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->estadoFilter) {
            $query->where('estadoTrabajo', $this->estadoFilter);
        }

        if ($this->contratoFilter) {
            $query->where('tipoContrato', $this->contratoFilter);
        }

        $ofertasList = $query->orderBy('created_at', 'desc')->get();

        return view('livewire.adm.bolsa-trabajo.index', compact('ofertasList'))
            ->layout('layouts.admin')
            ->title('Gestión de Bolsa de Trabajo - Admin');
    }

    public function rules()
    {
        return [
            'empresaTrabajo' => 'required|string|max:255',
            'cargoTrabajo' => 'required|string|max:255',
            'tipoContrato' => 'required|string|max:255',
            'salarioTrabajo' => 'nullable|string|max:255',
            'horarioTrabajo' => 'required|string|max:255',
            'descripcionTrabajo' => 'required|string',
            'funcionesTrabajo' => 'required|string',
            'requisitosTrabajo' => 'required|string',
            'ubicacionTrabajo' => 'required|string|max:255',
            'numeroWhatsappTrabajo' => 'nullable|string|max:20',
            'correoElectronicoTrabajo' => 'required|email|max:255',
            'fechaLimitePostulacion' => 'nullable|date',
            'estadoTrabajo' => 'required|in:Activa,Inactiva,Cerrada',
            'imagenOferta' => $this->isEditing ? 'nullable|image|max:2048' : 'nullable|image|max:2048',
        ];
    }

    public function create()
    {
        $this->validate();

        $imagePath = $this->imagenOferta ? $this->imagenOferta->store('bolsa_trabajo', 'public') : null;

        BolsaTrabajo::create([
            'empresaTrabajo' => $this->empresaTrabajo,
            'cargoTrabajo' => $this->cargoTrabajo,
            'tipoContrato' => $this->tipoContrato,
            'salarioTrabajo' => $this->salarioTrabajo,
            'horarioTrabajo' => $this->horarioTrabajo,
            'descripcionTrabajo' => $this->descripcionTrabajo,
            'funcionesTrabajo' => $this->funcionesTrabajo,
            'requisitosTrabajo' => $this->requisitosTrabajo,
            'ubicacionTrabajo' => $this->ubicacionTrabajo,
            'numeroWhatsappTrabajo' => $this->numeroWhatsappTrabajo,
            'correoElectronicoTrabajo' => $this->correoElectronicoTrabajo,
            'fechaLimitePostulacion' => $this->fechaLimitePostulacion,
            'estadoTrabajo' => $this->estadoTrabajo,
            'imagenOferta' => $imagePath,
        ]);

        session()->flash('success', 'Oferta de trabajo registrada correctamente.');
        $this->resetForm();
        $this->dispatch('close-modal');
    }

    public function edit($id)
    {
        $oferta = BolsaTrabajo::findOrFail($id);

        $this->ofertaId = $oferta->id;
        $this->isEditing = true;
        
        $this->empresaTrabajo = $oferta->empresaTrabajo;
        $this->cargoTrabajo = $oferta->cargoTrabajo;
        $this->tipoContrato = $oferta->tipoContrato;
        $this->salarioTrabajo = $oferta->salarioTrabajo;
        $this->horarioTrabajo = $oferta->horarioTrabajo;
        $this->descripcionTrabajo = $oferta->descripcionTrabajo;
        $this->funcionesTrabajo = $oferta->funcionesTrabajo;
        $this->requisitosTrabajo = $oferta->requisitosTrabajo;
        $this->ubicacionTrabajo = $oferta->ubicacionTrabajo;
        $this->numeroWhatsappTrabajo = $oferta->numeroWhatsappTrabajo;
        $this->correoElectronicoTrabajo = $oferta->correoElectronicoTrabajo;
        $this->fechaLimitePostulacion = $oferta->fechaLimitePostulacion ? $oferta->fechaLimitePostulacion->format('Y-m-d') : null;
        $this->estadoTrabajo = $oferta->estadoTrabajo;
        $this->imagenOfertaActual = $oferta->imagenOferta;
        $this->imagenOferta = null;
    }

    public function update()
    {
        $this->validate();

        $oferta = BolsaTrabajo::findOrFail($this->ofertaId);

        if ($this->imagenOferta) {
            if ($oferta->imagenOferta) {
                Storage::disk('public')->delete($oferta->imagenOferta);
            }
            $imagePath = $this->imagenOferta->store('bolsa_trabajo', 'public');
        } else {
            $imagePath = $oferta->imagenOferta;
        }

        $oferta->update([
            'empresaTrabajo' => $this->empresaTrabajo,
            'cargoTrabajo' => $this->cargoTrabajo,
            'tipoContrato' => $this->tipoContrato,
            'salarioTrabajo' => $this->salarioTrabajo,
            'horarioTrabajo' => $this->horarioTrabajo,
            'descripcionTrabajo' => $this->descripcionTrabajo,
            'funcionesTrabajo' => $this->funcionesTrabajo,
            'requisitosTrabajo' => $this->requisitosTrabajo,
            'ubicacionTrabajo' => $this->ubicacionTrabajo,
            'numeroWhatsappTrabajo' => $this->numeroWhatsappTrabajo,
            'correoElectronicoTrabajo' => $this->correoElectronicoTrabajo,
            'fechaLimitePostulacion' => $this->fechaLimitePostulacion,
            'estadoTrabajo' => $this->estadoTrabajo,
            'imagenOferta' => $imagePath,
        ]);

        session()->flash('success', 'Oferta de trabajo actualizada correctamente.');
        $this->resetForm();
        $this->dispatch('close-modal');
    }

    public function delete($id)
    {
        $oferta = BolsaTrabajo::findOrFail($id);
        $oferta->delete();
        session()->flash('success', 'Oferta movida a la papelera.');
    }

    public function restore($id)
    {
        $oferta = BolsaTrabajo::withTrashed()->findOrFail($id);
        $oferta->restore();
        session()->flash('success', 'Oferta restaurada correctamente.');
    }

    public function forceDelete($id)
    {
        $oferta = BolsaTrabajo::withTrashed()->findOrFail($id);
        if ($oferta->imagenOferta) {
            Storage::disk('public')->delete($oferta->imagenOferta);
        }
        $oferta->forceDelete();
        session()->flash('success', 'Oferta eliminada permanentemente.');
    }

    public function toggleTrashed()
    {
        $this->showTrashed = !$this->showTrashed;
    }

    public function resetForm()
    {
        $this->reset([
            'empresaTrabajo', 'cargoTrabajo', 'tipoContrato', 'salarioTrabajo', 'horarioTrabajo',
            'descripcionTrabajo', 'funcionesTrabajo', 'requisitosTrabajo', 'ubicacionTrabajo',
            'numeroWhatsappTrabajo', 'correoElectronicoTrabajo', 'fechaLimitePostulacion',
            'imagenOferta', 'imagenOfertaActual', 'ofertaId', 'isEditing'
        ]);
        $this->estadoTrabajo = 'Activa';
        $this->resetValidation();
    }
}
