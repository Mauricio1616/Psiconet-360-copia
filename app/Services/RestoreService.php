<?php

namespace App\Services;

use App\Models\Backup;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use ZipArchive;

class RestoreService
{
    /**
     * Proceso principal de restauración
     */
    public function restore(int $backupId)
    {
        $backup = Backup::findOrFail($backupId);
        $zipPath = Storage::disk($backup->disk)->path($backup->path);
        
        $tempPath = storage_path('app/restore-temp-' . now()->timestamp);
        File::makeDirectory($tempPath, 0755, true);

        try {
            // 1. Descomprimir
            $zip = new ZipArchive;
            if ($zip->open($zipPath) === TRUE) {
                $zip->extractTo($tempPath);
                $zip->close();
            } else {
                throw new \Exception("No se pudo abrir el archivo ZIP.");
            }

            // 2. Restaurar Base de Datos
            $this->restoreDatabase($tempPath);

            // 3. Restaurar Archivos
            $this->restoreFiles($tempPath);

            // 4. Limpieza
            File::deleteDirectory($tempPath);

            return true;
        } catch (\Exception $e) {
            File::deleteDirectory($tempPath);
            throw $e;
        }
    }

    protected function restoreDatabase($tempPath)
    {
        // Spatie guarda el dump en una carpeta llamada 'db-dumps' dentro del zip
        $dbDumpsPath = $tempPath . DIRECTORY_SEPARATOR . 'db-dumps';
        
        if (!File::exists($dbDumpsPath)) {
            return; // No hay dump
        }

        $files = File::files($dbDumpsPath);
        if (empty($files)) return;

        $sqlFile = $files[0]->getPathname();

        // Para PostgreSQL usamos la configuración del .env
        $host = config('database.connections.pgsql.host');
        $port = config('database.connections.pgsql.port');
        $database = config('database.connections.pgsql.database');
        $username = config('database.connections.pgsql.username');
        $password = config('database.connections.pgsql.password');

        // Establecer variable de entorno para el password de pgsql
        putenv("PGPASSWORD=$password");

        // Comando para restaurar (asumiendo formato SQL plano)
        $psqlPath = 'C:\Program Files\PostgreSQL\18\bin\psql.exe';
        $command = sprintf(
            '"%s" -h %s -p %s -U %s -d %s -f %s',
            $psqlPath,
            escapeshellarg($host),
            escapeshellarg($port),
            escapeshellarg($username),
            escapeshellarg($database),
            escapeshellarg($sqlFile)
        );

        exec($command, $output, $returnVar);

        if ($returnVar !== 0) {
            throw new \Exception("Error al restaurar la base de datos: " . implode("\n", $output));
        }
    }

    protected function restoreFiles($tempPath)
    {
        // Spatie suele guardar la estructura relativa desde base_path o similar
        // Pero en nuestra configuración incluimos storage_path('app/public')
        
        // Buscamos la carpeta que contiene los archivos
        // Dependiendo de cómo Spatie generó el zip, la ruta puede variar.
        // Generalmente es algo como storage/app/public dentro del zip.
        
        $targetRoot = storage_path('app/public');
        
        // Intentar encontrar la carpeta 'public' recursivamente en el tempPath
        $publicSource = $this->findDirectory($tempPath, 'public');

        if ($publicSource) {
            // Limpiar destino actual (Opcional, pero recomendado para una restauración limpia)
            // File::cleanDirectory($targetRoot);
            
            File::copyDirectory($publicSource, $targetRoot);
        }
    }

    protected function findDirectory($dir, $name)
    {
        $items = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($dir, \RecursiveDirectoryIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::SELF_FIRST
        );

        foreach ($items as $item) {
            if ($item->isDir() && $item->getFilename() === $name) {
                return $item->getPathname();
            }
        }

        return null;
    }
}
