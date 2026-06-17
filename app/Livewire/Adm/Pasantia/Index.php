<?php

namespace App\Livewire\Adm\Pasantia;

use Livewire\Component;
use App\Models\Pasantia;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

class Index extends Component
{
    use WithFileUploads;

    public $pasantias, $pasantiaId;
    public $isEditing = false;
    public $showTrashed = false;

    // Campos del modelo
    public $imagenPasantia, $imagenPasantiaActual;
    public $empresaPasantia;
    public $cargoPasantia;
    public $horarioPasantia;
    public $descripcionPasantia;
    public $ubicacionPasantia;
    public $numeroWhatsappPasantia;
    public $correoElectronicoPasantia;
    public $requisitosPasantia;
    public $estadoPasantia = 'Activa';

    // Filtros
    public $search = '';
    public $estadoFilter = '';

    protected $listeners = ['resetForm' => 'resetForm'];

    public function render()
    {
        $query = Pasantia::query();

        if ($this->showTrashed) {
            $query->onlyTrashed();
        }

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('empresaPasantia', 'like', '%' . $this->search . '%')
                  ->orWhere('cargoPasantia', 'like', '%' . $this->search . '%')
                  ->orWhere('ubicacionPasantia', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->estadoFilter) {
            $query->where('estadoPasantia', $this->estadoFilter);
        }

        $pasantiasList = $query->orderBy('created_at', 'desc')->get();

        return view('livewire.admin.pasantia.index', compact('pasantiasList'))
            ->layout('layouts.admin')
            ->title('Gestión de Pasantías - Admin');
    }

    public function rules()
    {
        return [
            'empresaPasantia' => 'required|string|max:255',
            'cargoPasantia' => 'required|string|max:255',
            'horarioPasantia' => 'required|string|max:255',
            'descripcionPasantia' => 'required|string',
            'ubicacionPasantia' => 'required|string|max:255',
            'numeroWhatsappPasantia' => 'nullable|string|max:20',
            'correoElectronicoPasantia' => 'required|email|max:255',
            'requisitosPasantia' => 'required|string',
            'estadoPasantia' => 'required|in:Activa,Inactiva,Finalizada',
            'imagenPasantia' => $this->isEditing ? 'nullable|image|max:2048' : 'nullable|image|max:2048',
        ];
    }

    public function create()
    {
        $this->validate();

        $imagePath = $this->imagenPasantia ? $this->imagenPasantia->store('pasantias', 'public') : null;

        Pasantia::create([
            'empresaPasantia' => $this->empresaPasantia,
            'cargoPasantia' => $this->cargoPasantia,
            'horarioPasantia' => $this->horarioPasantia,
            'descripcionPasantia' => $this->descripcionPasantia,
            'ubicacionPasantia' => $this->ubicacionPasantia,
            'numeroWhatsappPasantia' => $this->numeroWhatsappPasantia,
            'correoElectronicoPasantia' => $this->correoElectronicoPasantia,
            'requisitosPasantia' => $this->requisitosPasantia,
            'estadoPasantia' => $this->estadoPasantia,
            'imagenPasantia' => $imagePath,
            'fechaPublicacion' => now(),
        ]);

        session()->flash('success', 'Pasantía registrada correctamente.');
        $this->resetForm();
        $this->dispatch('close-modal');
    }

    public function edit($id)
    {
        $pasantia = Pasantia::findOrFail($id);

        $this->pasantiaId = $pasantia->id;
        $this->isEditing = true;
        
        $this->empresaPasantia = $pasantia->empresaPasantia;
        $this->cargoPasantia = $pasantia->cargoPasantia;
        $this->horarioPasantia = $pasantia->horarioPasantia;
        $this->descripcionPasantia = $pasantia->descripcionPasantia;
        $this->ubicacionPasantia = $pasantia->ubicacionPasantia;
        $this->numeroWhatsappPasantia = $pasantia->numeroWhatsappPasantia;
        $this->correoElectronicoPasantia = $pasantia->correoElectronicoPasantia;
        $this->requisitosPasantia = $pasantia->requisitosPasantia;
        $this->estadoPasantia = $pasantia->estadoPasantia;
        $this->imagenPasantiaActual = $pasantia->imagenPasantia;
        $this->imagenPasantia = null;
    }

    public function update()
    {
        $this->validate();

        $pasantia = Pasantia::findOrFail($this->pasantiaId);

        if ($this->imagenPasantia) {
            if ($pasantia->imagenPasantia) {
                Storage::disk('public')->delete($pasantia->imagenPasantia);
            }
            $imagePath = $this->imagenPasantia->store('pasantias', 'public');
        } else {
            $imagePath = $pasantia->imagenPasantia;
        }

        $pasantia->update([
            'empresaPasantia' => $this->empresaPasantia,
            'cargoPasantia' => $this->cargoPasantia,
            'horarioPasantia' => $this->horarioPasantia,
            'descripcionPasantia' => $this->descripcionPasantia,
            'ubicacionPasantia' => $this->ubicacionPasantia,
            'numeroWhatsappPasantia' => $this->numeroWhatsappPasantia,
            'correoElectronicoPasantia' => $this->correoElectronicoPasantia,
            'requisitosPasantia' => $this->requisitosPasantia,
            'estadoPasantia' => $this->estadoPasantia,
            'imagenPasantia' => $imagePath,
        ]);

        session()->flash('success', 'Pasantía actualizada correctamente.');
        $this->resetForm();
        $this->dispatch('close-modal');
    }

    public function delete($id)
    {
        $pasantia = Pasantia::findOrFail($id);
        $pasantia->delete();
        session()->flash('success', 'Pasantía movida a la papelera.');
    }

    public function restore($id)
    {
        $pasantia = Pasantia::withTrashed()->findOrFail($id);
        $pasantia->restore();
        session()->flash('success', 'Pasantía restaurada correctamente.');
    }

    public function forceDelete($id)
    {
        $pasantia = Pasantia::withTrashed()->findOrFail($id);
        if ($pasantia->imagenPasantia) {
            Storage::disk('public')->delete($pasantia->imagenPasantia);
        }
        $pasantia->forceDelete();
        session()->flash('success', 'Pasantía eliminada permanentemente.');
    }

    public function toggleTrashed()
    {
        $this->showTrashed = !$this->showTrashed;
    }

    public function resetForm()
    {
        $this->reset([
            'empresaPasantia', 'cargoPasantia', 'horarioPasantia', 'descripcionPasantia',
            'ubicacionPasantia', 'numeroWhatsappPasantia', 'correoElectronicoPasantia',
            'requisitosPasantia', 'estadoPasantia', 'imagenPasantia', 'imagenPasantiaActual',
            'pasantiaId', 'isEditing'
        ]);
        $this->estadoPasantia = 'Activa';
        $this->resetValidation();
    }
}
