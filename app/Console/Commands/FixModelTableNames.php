<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class FixModelTableNames extends Command
{
    protected $signature = 'models:fix-tables';
    protected $description = 'Fix table names in all models';

    public function handle()
    {
        $modelsPath = app_path('Models');
        $files = File::files($modelsPath);
        
        $fixes = [];
        
        foreach ($files as $file) {
            $content = File::get($file);
            $className = pathinfo($file, PATHINFO_FILENAME);
            
            // Skip if already has $table defined
            if (Str::contains($content, 'protected $table')) {
                continue;
            }
            
            // Skip base models
            if (in_array($className, ['User'])) {
                continue;
            }
            
            // Generate expected table name (Laravel's pluralization)
            $laravelTable = Str::snake(Str::pluralStudly($className));
            
            // Common Spanish table names that don't follow English pluralization
            $spanishTables = [
                'Almacen' => 'almacenes',
                'Categoria' => 'categorias',
                'Especialidad' => 'especialidades',
                'Persona' => 'personas',
                'Cita' => 'citas',
                'Marca' => 'marcas',
                'Linea' => 'lineas',
            ];
            
            if (isset($spanishTables[$className])) {
                $fixes[] = [
                    'file' => $className,
                    'table' => $spanishTables[$className],
                    'laravel_expected' => $laravelTable
                ];
            }
        }
        
        $this->table(['Model', 'Correct Table', 'Laravel Expected'], $fixes);
        
        return 0;
    }
}
