<?php

namespace App\Services;

use App\Models\Backup;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Spatie\Backup\BackupDestination\BackupDestination;
use Spatie\Backup\BackupDestination\BackupDestinationFactory;
use Spatie\Backup\Config\Config;
use Illuminate\Support\Collection;

class BackupService
{
    protected $disk;

    public function __construct()
    {
        $this->disk = 'backups';
    }

    /**
     * Run the backup command in background (or synchronous if requested)
     */
    public function createBackup(string $type = 'manual')
    {
        // Nota: spatie:backup:run puede tardar mucho. 
        // Idealmente se corre en un Job, pero aquí disparamos el comando.
        Artisan::call('backup:run', ['--only-to-disk' => $this->disk]);
        
        $this->syncBackupsWithDatabase($type);
    }

    /**
     * Sincroniza los archivos físicos con la tabla de la base de datos
     */
    public function syncBackupsWithDatabase(string $type = 'manual')
    {
        $config = Config::fromArray(config('backup'));
        $backupDestinations = BackupDestinationFactory::createFromArray($config);

        foreach ($backupDestinations as $destination) {
            $backups = $destination->backups();

            foreach ($backups as $backup) {
                $path = $backup->path();
                $filename = basename($path);

                Backup::firstOrCreate(
                    ['path' => $path],
                    [
                        'filename' => $filename,
                        'disk' => $this->disk,
                        'size' => $backup->sizeInBytes(),
                        'status' => 'completed',
                        'type' => $type,
                        'created_at' => \Carbon\Carbon::createFromTimestamp($backup->date()->timestamp),
                    ]
                );
            }
        }
    }

    /**
     * Obtiene estadísticas de uso de disco
     */
    public function getStats()
    {
        $totalSize = Backup::sum('size');
        $count = Backup::count();
        $lastBackup = Backup::latest()->first();

        // Calcular espacio libre aproximado si es local
        $freeSpace = @disk_free_space(storage_path('app'));
        $totalSpace = @disk_total_space(storage_path('app'));

        return [
            'total_size' => $totalSize,
            'count' => $count,
            'last_backup' => $lastBackup ? $lastBackup->created_at : null,
            'free_space' => $freeSpace,
            'total_space' => $totalSpace,
            'used_percentage' => $totalSpace > 0 ? (($totalSpace - $freeSpace) / $totalSpace) * 100 : 0,
        ];
    }

    /**
     * Elimina un backup físico y su registro
     */
    public function deleteBackup(int $id)
    {
        $backup = Backup::findOrFail($id);
        
        if (Storage::disk($this->disk)->exists($backup->path)) {
            Storage::disk($this->disk)->delete($backup->path);
        }

        $backup->delete();
    }
}
