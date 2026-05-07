<?php

namespace App\Livewire\Adm;

use App\Models\Backup;
use App\Services\BackupService;
use App\Services\RestoreService;
use App\Jobs\ProcessBackupJob;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Storage;

class BackupManager extends Component
{
    use WithPagination;

    public $isProcessing = false;
    public $restoreId = null;
    public $confirmingRestore = false;

    public function mount()
    {
        // Sincronizar al cargar para asegurar que vemos archivos nuevos
        app(BackupService::class)->syncBackupsWithDatabase();
    }

    public function createBackup()
    {
        $this->isProcessing = true;
        
        // Despachar el Job para que corra en segundo plano
        ProcessBackupJob::dispatch('manual');

        $this->dispatch('notify', [
            'type' => 'info',
            'message' => 'El proceso de respaldo ha comenzado en segundo plano.'
        ]);
        
        $this->isProcessing = false;
    }

    public function download($id)
    {
        $backup = Backup::findOrFail($id);
        
        if (Storage::disk($backup->disk)->exists($backup->path)) {
            return Storage::disk($backup->disk)->download($backup->path);
        }

        $this->dispatch('notify', [
            'type' => 'error',
            'message' => 'El archivo no existe en el disco.'
        ]);
    }

    public function delete($id)
    {
        app(BackupService::class)->deleteBackup($id);

        $this->dispatch('notify', [
            'type' => 'success',
            'message' => 'Respaldo eliminado correctamente.'
        ]);
    }

    public function confirmRestore($id)
    {
        $this->restoreId = $id;
        $this->confirmingRestore = true;
    }

    public function restore()
    {
        if (!$this->restoreId) return;

        try {
            app(RestoreService::class)->restore($this->restoreId);
            
            $this->confirmingRestore = false;
            $this->restoreId = null;

            $this->dispatch('notify', [
                'type' => 'success',
                'message' => 'Sistema restaurado exitosamente.'
            ]);
        } catch (\Exception $e) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => 'Error al restaurar: ' . $e->getMessage()
            ]);
        }
    }

    public function render()
    {
        $stats = app(BackupService::class)->getStats();
        $backups = Backup::latest()->paginate(10);

        return view('livewire.admin.backup-manager', [
            'backups' => $backups,
            'stats' => $stats
        ])->layout('layouts.admin');
    }
}
