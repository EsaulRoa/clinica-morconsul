<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. CREAR USUARIO ADMINISTRADOR
        $admin = User::create([
            'name' => 'Administrador',
            'email' => 'admin@sisclinica.com',
            'password' => Hash::make('admin123'),
        ]);

        // 2. CREAR SUCURSALES
        $sucursal = DB::table('sucursales')->insertGetId([
            'codigo' => 'SUC001',
            'nombre' => 'Sede Principal',
            'direccion' => 'Av. Principal 123, Lima',
            'telefono' => '01-2345678',
            'email' => 'principal@sisclinica.com',
            'principal' => true,
            'activo' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 3. CREAR ESPECIALIDADES
        $especialidades = [
            ['codigo' => 'MG', 'nombre' => 'Medicina General', 'descripcion' => 'Atención médica general'],
            ['codigo' => 'PED', 'nombre' => 'Pediatría', 'descripcion' => 'Especialidad en niños'],
            ['codigo' => 'GIN', 'nombre' => 'Ginecología', 'descripcion' => 'Salud femenina'],
            ['codigo' => 'CAR', 'nombre' => 'Cardiología', 'descripcion' => 'Especialidad del corazón'],
            ['codigo' => 'DER', 'nombre' => 'Dermatología', 'descripcion' => 'Especialidad de la piel'],
        ];

        $especialidadIds = [];
        foreach ($especialidades as $esp) {
            $especialidadIds[] = DB::table('especialidades')->insertGetId([
                'codigo' => $esp['codigo'],
                'nombre' => $esp['nombre'],
                'descripcion' => $esp['descripcion'],
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // 4. CREAR UNIDADES DE MEDIDA
        $unidades = [
            ['codigo' => 'UND', 'nombre' => 'Unidad', 'simbolo' => 'Und'],
            ['codigo' => 'CAJ', 'nombre' => 'Caja', 'simbolo' => 'Cja'],
            ['codigo' => 'FRA', 'nombre' => 'Frasco', 'simbolo' => 'Fco'],
            ['codigo' => 'TAB', 'nombre' => 'Tableta', 'simbolo' => 'Tab'],
        ];

        $unidadIds = [];
        foreach ($unidades as $unidad) {
            $unidadIds[] = DB::table('unidades_medida')->insertGetId([
                'codigo' => $unidad['codigo'],
                'nombre' => $unidad['nombre'],
                'simbolo' => $unidad['simbolo'],
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // 5. CREAR LÍNEAS Y CATEGORÍAS
        $lineaId = DB::table('lineas')->insertGetId([
            'codigo' => 'MED',
            'nombre' => 'Medicamentos',
            'descripcion' => 'Línea de productos farmacéuticos',
            'activo' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $categoriaId = DB::table('categorias')->insertGetId([
            'codigo' => 'ANALG',
            'nombre' => 'Analgésicos',
            'linea_id' => $lineaId,
            'descripcion' => 'Medicamentos para el dolor',
            'activo' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 6. CREAR MARCAS
        $marcaId = DB::table('marcas')->insertGetId([
            'codigo' => 'GEN',
            'nombre' => 'Genérico',
            'descripcion' => 'Medicamentos genéricos',
            'activo' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 7. CREAR ARTÍCULOS (MEDICAMENTOS)
        $articulos = [
            ['codigo' => 'MED001', 'nombre' => 'Paracetamol 500mg', 'precio_venta' => 0.50, 'es_medicamento' => true],
            ['codigo' => 'MED002', 'nombre' => 'Ibuprofeno 400mg', 'precio_venta' => 0.80, 'es_medicamento' => true],
            ['codigo' => 'MED003', 'nombre' => 'Amoxicilina 500mg', 'precio_venta' => 1.20, 'es_medicamento' => true],
            ['codigo' => 'SER001', 'nombre' => 'Consulta Médica General', 'precio_venta' => 50.00, 'es_servicio' => true],
            ['codigo' => 'SER002', 'nombre' => 'Consulta Especializada', 'precio_venta' => 80.00, 'es_servicio' => true],
        ];

        $articuloIds = [];
        foreach ($articulos as $art) {
            $articuloIds[] = DB::table('articulos')->insertGetId([
                'codigo' => $art['codigo'],
                'nombre' => $art['nombre'],
                'categoria_id' => $categoriaId,
                'marca_id' => $marcaId,
                'unidad_medida_id' => $unidadIds[0],
                'precio_compra' => $art['precio_venta'] * 0.6,
                'precio_venta' => $art['precio_venta'],
                'stock_minimo' => 10,
                'activo' => true,
                'es_servicio' => $art['es_servicio'] ?? false,
                'es_medicamento' => $art['es_medicamento'] ?? false,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // 8. CREAR ALMACÉN
        $almacenId = DB::table('almacenes')->insertGetId([
            'codigo' => 'ALM001',
            'nombre' => 'Almacén Principal',
            'sucursal_id' => $sucursal,
            'ubicacion' => 'Piso 1',
            'principal' => true,
            'activo' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 9. CREAR STOCK INICIAL
        foreach ($articuloIds as $index => $artId) {
            if ($index < 3) { // Solo para medicamentos
                DB::table('stocks')->insert([
                    'articulo_id' => $artId,
                    'almacen_id' => $almacenId,
                    'stock_actual' => 100,
                    'stock_minimo' => 10,
                    'stock_maximo' => 500,
                    'costo_promedio' => $articulos[$index]['precio_venta'] * 0.6,
                    'valor_total' => 100 * ($articulos[$index]['precio_venta'] * 0.6),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // 10. CREAR MÉDICOS (PERSONAS)
        $medicos = [
            ['nombres' => 'Juan Carlos', 'apellidos' => 'Pérez García', 'documento' => '12345678', 'especialidad_idx' => 0],
            ['nombres' => 'María Elena', 'apellidos' => 'Rodríguez López', 'documento' => '23456789', 'especialidad_idx' => 1],
            ['nombres' => 'Pedro Antonio', 'apellidos' => 'Sánchez Torres', 'documento' => '34567890', 'especialidad_idx' => 2],
        ];

        $medicoIds = [];
        foreach ($medicos as $medico) {
            $medicoId = DB::table('personas')->insertGetId([
                'tipo' => 'MEDICO',
                'documento_tipo' => 'DNI',
                'documento_numero' => $medico['documento'],
                'nombres' => $medico['nombres'],
                'apellidos' => $medico['apellidos'],
                'telefono' => '999' . rand(100000, 999999),
                'email' => strtolower(str_replace(' ', '', $medico['nombres'])) . '@sisclinica.com',
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $medicoIds[] = $medicoId;

            // Asignar especialidad al médico
            DB::table('medico_especialidades')->insert([
                'medico_id' => $medicoId,
                'especialidad_id' => $especialidadIds[$medico['especialidad_idx']],
                'codigo_colegiatura' => 'CMP' . rand(10000, 99999),
                'porcentaje_comision' => 10.00,
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // 11. CREAR PACIENTES
        $pacientes = [
            ['nombres' => 'Ana María', 'apellidos' => 'González Vega', 'documento' => '45678901', 'genero' => 'F', 'fecha_nac' => '1990-05-15'],
            ['nombres' => 'Carlos Alberto', 'apellidos' => 'Ramírez Cruz', 'documento' => '56789012', 'genero' => 'M', 'fecha_nac' => '1985-08-22'],
            ['nombres' => 'Lucía Fernanda', 'apellidos' => 'Martínez Silva', 'documento' => '67890123', 'genero' => 'F', 'fecha_nac' => '1995-12-10'],
            ['nombres' => 'Roberto José', 'apellidos' => 'Flores Mendoza', 'documento' => '78901234', 'genero' => 'M', 'fecha_nac' => '1988-03-28'],
            ['nombres' => 'Patricia Isabel', 'apellidos' => 'Vargas Rojas', 'documento' => '89012345', 'genero' => 'F', 'fecha_nac' => '1992-07-05'],
        ];

        $pacienteIds = [];
        foreach ($pacientes as $paciente) {
            $pacienteId = DB::table('personas')->insertGetId([
                'tipo' => 'PACIENTE',
                'documento_tipo' => 'DNI',
                'documento_numero' => $paciente['documento'],
                'nombres' => $paciente['nombres'],
                'apellidos' => $paciente['apellidos'],
                'direccion' => 'Calle ' . rand(1, 50) . ' Nro. ' . rand(100, 999),
                'telefono' => '9' . rand(10000000, 99999999),
                'email' => strtolower(str_replace(' ', '', $paciente['nombres'])) . '@email.com',
                'fecha_nacimiento' => $paciente['fecha_nac'],
                'genero' => $paciente['genero'],
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $pacienteIds[] = $pacienteId;

            // Crear historia clínica
            DB::table('historias_clinicas')->insert([
                'paciente_id' => $pacienteId,
                'numero_historia' => 'HC' . str_pad($pacienteId, 6, '0', STR_PAD_LEFT),
                'antecedentes' => 'Sin antecedentes relevantes',
                'alergias' => 'Ninguna conocida',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // 12. CREAR CITAS
        $estados = ['PENDIENTE', 'CONFIRMADA', 'ATENDIDA'];
        $tipos = ['PRIMERA_VEZ', 'CONTROL', 'SEGUIMIENTO'];

        for ($i = 0; $i < 10; $i++) {
            $fecha = now()->addDays(rand(-7, 7));
            $hora = rand(8, 17);
            
            DB::table('citas')->insert([
                'paciente_id' => $pacienteIds[array_rand($pacienteIds)],
                'medico_id' => $medicoIds[array_rand($medicoIds)],
                'especialidad_id' => $especialidadIds[array_rand($especialidadIds)],
                'sucursal_id' => $sucursal,
                'fecha_cita' => $fecha->format('Y-m-d'),
                'hora_inicio' => sprintf('%02d:00:00', $hora),
                'hora_fin' => sprintf('%02d:30:00', $hora),
                'estado' => $estados[array_rand($estados)],
                'tipo_cita' => $tipos[array_rand($tipos)],
                'observaciones' => 'Cita de prueba',
                'usuario_id' => $admin->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // 13. CREAR CAJA
        DB::table('cajas')->insert([
            'nombre' => 'Caja Principal',
            'sucursal_id' => $sucursal,
            'responsable_id' => $admin->id,
            'moneda' => 'PEN',
            'saldo_inicial' => 500.00,
            'saldo_actual' => 500.00,
            'fecha_apertura' => now()->format('Y-m-d'),
            'hora_apertura' => '08:00:00',
            'estado' => 'ABIERTA',
            'observaciones_apertura' => 'Apertura de caja de prueba',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        echo "\n✅ DATOS DE PRUEBA CREADOS EXITOSAMENTE\n\n";
        echo "═══════════════════════════════════════════════════════\n";
        echo "📋 CREDENCIALES DE ACCESO:\n";
        echo "═══════════════════════════════════════════════════════\n";
        echo "Email:    admin@sisclinica.com\n";
        echo "Password: admin123\n";
        echo "═══════════════════════════════════════════════════════\n\n";
        echo "📊 DATOS CREADOS:\n";
        echo "  • 1 Usuario Administrador\n";
        echo "  • 1 Sucursal\n";
        echo "  • 5 Especialidades Médicas\n";
        echo "  • 3 Médicos con especialidades\n";
        echo "  • 5 Pacientes con historias clínicas\n";
        echo "  • 10 Citas médicas (pasadas y futuras)\n";
        echo "  • 5 Artículos (3 medicamentos + 2 servicios)\n";
        echo "  • Stock inicial en almacén\n";
        echo "  • 1 Caja abierta\n";
        echo "═══════════════════════════════════════════════════════\n\n";
    }
}
