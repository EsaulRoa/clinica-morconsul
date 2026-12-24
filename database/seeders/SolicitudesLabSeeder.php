<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Persona;
use App\Models\User;

class SolicitudesLabSeeder extends Seeder
{
    public function run(): void
    {
        echo "\n🧪 Creando Solicitudes de Laboratorio...\n";
        
        $pacientes = Persona::where('tipo', 'PACIENTE')->get();
        $medicos = Persona::where('tipo', 'MEDICO')->get();
        $user = User::first();
        
        for ($i = 1; $i <= 4; $i++) {
            $paciente = $pacientes->random();
            $medico = $medicos->random();
            
            $solicitudId = DB::table('solicitudes_laboratorio')->insertGetId([
                'paciente_id' => $paciente->id,
                'medico_solicitante_id' => $medico->id,
                'fecha_solicitud' => now()->subDays(rand(0, 10)),
                'estado' => ['PENDIENTE', 'PROCESANDO', 'COMPLETADO'][rand(0, 2)],
                'observaciones' => 'Solicitud de exámenes de rutina',
                'usuario_id' => $user->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $examenesIds = DB::table('examenes_laboratorio')->inRandomOrder()->limit(rand(2, 3))->pluck('id');
            foreach ($examenesIds as $examenId) {
                DB::table('solicitud_laboratorio_detalles')->insert([
                    'solicitud_laboratorio_id' => $solicitudId,
                    'examen_laboratorio_id' => $examenId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
        
        echo "   ✅ 4 solicitudes de laboratorio creadas\n\n";
    }
}
