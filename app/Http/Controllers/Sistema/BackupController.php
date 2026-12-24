<?php

namespace App\Http\Controllers\Sistema;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class BackupController extends Controller
{
    public function index()
    {
        $disk = Storage::disk('local');
        $backupName = config('backup.backup.name');
        
        // Listamos los archivos en la carpeta del backup
        $files = $disk->allFiles($backupName);
        
        Log::info("Archivos encontrados en backup disk local para '$backupName': " . json_encode($files));

        $backups = [];
        foreach ($files as $file) {
            if (str_ends_with($file, '.zip')) {
                $backups[] = [
                    'file_path' => $file,
                    'file_name' => basename($file),
                    'file_size' => $this->formatBytes($disk->size($file)),
                    'last_modified' => Carbon::createFromTimestamp($disk->lastModified($file))->format('d/m/Y H:i:s'),
                ];
            }
        }

        // Ordenar por fecha de modificación descendente
        usort($backups, function ($a, $b) {
            return $b['last_modified'] <=> $a['last_modified'];
        });

        return view('sistema.backups.index', compact('backups'));
    }

    public function create()
    {
        try {
            // Ejecutar el comando de backup
            // --only-db para rapidez
            $exitCode = Artisan::call('backup:run', [
                '--only-db' => true,
            ]); 
            
            if ($exitCode === 0) {
                return redirect()->back()->with('success', 'Backup de base de datos generado correctamente.');
            } else {
                $output = Artisan::output();
                Log::error("Backup falló con código $exitCode. Salida: " . $output);
                return redirect()->back()->with('error', 'El backup se completó con advertencias o falló. Revise los logs.');
            }
        } catch (\Exception $e) {
            Log::error("Error creando backup: " . $e->getMessage());
            return redirect()->back()->with('error', 'Error crítico al crear el backup: ' . $e->getMessage());
        }
    }

    public function download(string $fileName)
    {
        $disk = Storage::disk('local');
        $backupName = config('backup.backup.name');
        $path = $backupName . '/' . $fileName;

        if ($disk->exists($path)) {
            return Storage::download($path);
        }

        return redirect()->back()->with('error', 'El archivo no existe.');
    }

    public function destroy(string $fileName)
    {
        $disk = Storage::disk('local');
        $backupName = config('backup.backup.name');
        $path = $backupName . '/' . $fileName;

        if ($disk->exists($path)) {
            $disk->delete($path);
            return redirect()->back()->with('success', 'Backup eliminado correctamente.');
        }

        return redirect()->back()->with('error', 'Error al eliminar el archivo.');
    }

    private function formatBytes(int|float $bytes, int $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= pow(1024, $pow);

        return round($bytes, $precision) . ' ' . $units[$pow];
    }
    }



