<?php

namespace App\Console\Commands;

use App\Services\BackupService;
use Illuminate\Console\Command;

class SystemBackupCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'system:backup {--type=auto}';

    /**
     * The description of the console command.
     *
     * @var string
     */
    protected $description = 'Ejecuta el respaldo del sistema y sincroniza con la base de datos';

    /**
     * Execute the console command.
     */
    public function handle(BackupService $backupService)
    {
        $type = $this->option('type');
        $this->info("Iniciando respaldo de tipo: $type...");
        
        $backupService->createBackup($type);
        
        $this->info("Respaldo completado y sincronizado.");
    }
}
