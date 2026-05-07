<?php

namespace App\Jobs;

use App\Services\BackupService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProcessBackupJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $type;

    /**
     * Create a new job instance.
     */
    public function __construct(string $type = 'manual')
    {
        $this->type = $type;
    }

    /**
     * Execute the job.
     */
    public function handle(BackupService $backupService): void
    {
        try {
            $backupService->createBackup($this->type);
            Log::info("Backup {$this->type} completado exitosamente.");
        } catch (\Exception $e) {
            Log::error("Error en backup {$this->type}: " . $e->getMessage());
            throw $e;
        }
    }
}
