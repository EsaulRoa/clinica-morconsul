<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Persona;
use App\Models\Articulo;
use App\Models\Sucursal;
use App\Models\Almacen;
use App\Models\Caja;
use App\Models\User;

class TestDataSeeder extends Seeder
{
    public function run(): void
    {
        echo "\n🔄 Creando datos de prueba...\n\n";

        // 1. CREAR PROVEEDORES
        echo "📦 Creando Proveedores...\n";
        $proveedores = [
            ['ruc' => '20123456789', 'razon' => 'Distribuidora Farmacéutica SAC', 'telefono' => '01-4567890'],
            ['ruc' => '20234567890', 'razon' => 'Laboratorios Unidos EIRL', 'telefono' => '01-5678901'],
            ['ruc' => '20345678901', 'razon' => 'Importadora Médica del Perú SA', 'telefono' => '01-6789012'],
            ['ruc' => '20456789012', 'razon' => 'Suministros Hospitalarios SAC', 'telefono' => '01-7890123'],
        ];

        $proveedorIds = [];
        foreach ($proveedores as $prov) {
            $existing = DB::table('personas')->where('documento_numero', $prov['ruc'])->first();
            if ($existing) {
                $proveedorIds[] = $existing->id;
            } else {
                $proveedorIds[] = DB::table('personas')->insertGetId([
                    'tipo' => 'PROVEEDOR',
                    'documento_tipo' => 'RUC',
                    'documento_numero' => $prov['ruc'],
                    'nombres' => $prov['razon'],
                    'apellidos' => '',
                    'razon_social' => $prov['razon'],
                    'telefono' => $prov['telefono'],
                    'email' => strtolower(str_replace(' ', '', explode(' ', $prov['razon'])[0])) . '@proveedor.com',
                    'direccion' => 'Av. Industrial ' . rand(100, 999) . ', Lima',
                    'activo' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
        echo "   ✅ " . count($proveedorIds) . " proveedores verificados/creados\n";

        // 2. CREAR BANCOS
        echo "🏦 Creando Bancos...\n";
        $bancos = [
            ['codigo' => 'BCP', 'nombre' => 'Banco de Crédito del Perú', 'corto' => 'BCP'],
            ['codigo' => 'BBVA', 'nombre' => 'BBVA Continental', 'corto' => 'BBVA'],
            ['codigo' => 'SCOT', 'nombre' => 'Scotiabank Perú', 'corto' => 'Scotiabank'],
            ['codigo' => 'INTE', 'nombre' => 'Interbank', 'corto' => 'Interbank'],
            ['codigo' => 'BN', 'nombre' => 'Banco de la Nación', 'corto' => 'BN'],
        ];

        $bancoIds = [];
        foreach ($bancos as $banco) {
            $bancoIds[] = DB::table('bancos')->insertGetId([
                'codigo' => $banco['codigo'],
                'nombre' => $banco['nombre'],
                'nombre_corto' => $banco['corto'],
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        echo "   ✅ " . count($bancoIds) . " bancos creados\n";

        // 3. CREAR CUENTAS BANCARIAS
        echo "💳 Creando Cuentas Bancarias...\n";
        $sucursal = Sucursal::first();
        foreach ($bancoIds as $index => $bancoId) {
            DB::table('cuentas_bancarias')->insert([
                'banco_id' => $bancoId,
                'sucursal_id' => $sucursal->id,
                'numero_cuenta' => '191-' . rand(1000000, 9999999) . '-' . rand(10, 99),
                'numero_cci' => '002-191-' . rand(100000000000, 999999999999) . '-' . rand(10, 99),
                'moneda' => $index % 2 == 0 ? 'PEN' : 'USD',
                'saldo_actual' => rand(5000, 50000),
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        echo "   ✅ " . count($bancoIds) . " cuentas bancarias creadas\n";

        // 4. CREAR EXÁMENES DE LABORATORIO
        echo "🔬 Creando Exámenes de Laboratorio...\n";
        $examenes = [
            ['codigo' => 'HEM001', 'nombre' => 'Hemograma Completo', 'precio' => 25.00],
            ['codigo' => 'GLU001', 'nombre' => 'Glucosa en Ayunas', 'precio' => 15.00],
            ['codigo' => 'COL001', 'nombre' => 'Perfil Lipídico Completo', 'precio' => 35.00],
            ['codigo' => 'ORI001', 'nombre' => 'Examen Completo de Orina', 'precio' => 20.00],
            ['codigo' => 'TSH001', 'nombre' => 'Perfil Tiroideo (TSH, T3, T4)', 'precio' => 45.00],
            ['codigo' => 'HEP001', 'nombre' => 'Perfil Hepático', 'precio' => 40.00],
            ['codigo' => 'REN001', 'nombre' => 'Perfil Renal', 'precio' => 35.00],
            ['codigo' => 'HBA001', 'nombre' => 'Hemoglobina Glicosilada', 'precio' => 30.00],
        ];

        foreach ($examenes as $examen) {
            DB::table('examenes_laboratorio')->insert([
                'codigo' => $examen['codigo'],
                'nombre' => $examen['nombre'],
                'descripcion' => 'Examen de laboratorio clínico',
                'tipo_muestra' => in_array($examen['codigo'], ['HEM001', 'GLU001', 'COL001', 'TSH001', 'HEP001', 'REN001', 'HBA001']) ? 'SANGRE' : 'ORINA',
                'precio' => $examen['precio'],
                'tiempo_resultado' => rand(1, 3),
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        echo "   ✅ " . count($examenes) . " exámenes de laboratorio creados\n";

        // 5. CREAR TIPOS DE ECOGRAFÍA
        echo "📸 Creando Tipos de Ecografía...\n";
        $ecografias = [
            ['codigo' => 'ECO001', 'nombre' => 'Ecografía Abdominal', 'precio' => 80.00],
            ['codigo' => 'ECO002', 'nombre' => 'Ecografía Obstétrica', 'precio' => 90.00],
            ['codigo' => 'ECO003', 'nombre' => 'Ecografía Pélvica', 'precio' => 85.00],
            ['codigo' => 'ECO004', 'nombre' => 'Ecografía Mamaria', 'precio' => 95.00],
            ['codigo' => 'ECO005', 'nombre' => 'Ecografía Renal', 'precio' => 75.00],
            ['codigo' => 'ECO006', 'nombre' => 'Ecografía Transvaginal', 'precio' => 100.00],
        ];

        foreach ($ecografias as $eco) {
            DB::table('ecografias')->insert([
                'codigo' => $eco['codigo'],
                'nombre' => $eco['nombre'],
                'descripcion' => 'Estudio de imagen por ultrasonido',
                'precio' => $eco['precio'],
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        echo "   ✅ " . count($ecografias) . " tipos de ecografía creados\n";

        // 6. CREAR MÁS ARTÍCULOS (MEDICAMENTOS Y SERVICIOS)
        echo "💊 Creando más Artículos...\n";
        $categoria = DB::table('categorias')->first();
        $marca = DB::table('marcas')->first();
        $unidad = DB::table('unidades_medida')->first();

        $nuevosArticulos = [
            // Medicamentos
            ['codigo' => 'MED004', 'nombre' => 'Omeprazol 20mg', 'precio' => 0.60, 'tipo' => 'medicamento'],
            ['codigo' => 'MED005', 'nombre' => 'Losartán 50mg', 'precio' => 0.90, 'tipo' => 'medicamento'],
            ['codigo' => 'MED006', 'nombre' => 'Metformina 850mg', 'precio' => 0.70, 'tipo' => 'medicamento'],
            ['codigo' => 'MED007', 'nombre' => 'Atorvastatina 20mg', 'precio' => 1.50, 'tipo' => 'medicamento'],
            ['codigo' => 'MED008', 'nombre' => 'Diclofenaco 50mg', 'precio' => 0.40, 'tipo' => 'medicamento'],
            ['codigo' => 'MED009', 'nombre' => 'Cetirizina 10mg', 'precio' => 0.50, 'tipo' => 'medicamento'],
            ['codigo' => 'MED010', 'nombre' => 'Azitromicina 500mg', 'precio' => 2.00, 'tipo' => 'medicamento'],
            // Servicios adicionales
            ['codigo' => 'SER003', 'nombre' => 'Consulta de Emergencia', 'precio' => 100.00, 'tipo' => 'servicio'],
            ['codigo' => 'SER004', 'nombre' => 'Inyección Intramuscular', 'precio' => 10.00, 'tipo' => 'servicio'],
            ['codigo' => 'SER005', 'nombre' => 'Curación Simple', 'precio' => 15.00, 'tipo' => 'servicio'],
            ['codigo' => 'SER006', 'nombre' => 'Toma de Presión Arterial', 'precio' => 5.00, 'tipo' => 'servicio'],
        ];

        $almacen = Almacen::first();
        foreach ($nuevosArticulos as $art) {
            $articuloId = DB::table('articulos')->insertGetId([
                'codigo' => $art['codigo'],
                'nombre' => $art['nombre'],
                'categoria_id' => $categoria->id,
                'marca_id' => $marca->id,
                'unidad_medida_id' => $unidad->id,
                'precio_compra' => $art['precio'] * 0.6,
                'precio_venta' => $art['precio'],
                'stock_minimo' => $art['tipo'] == 'medicamento' ? 20 : 0,
                'activo' => true,
                'es_servicio' => $art['tipo'] == 'servicio',
                'es_medicamento' => $art['tipo'] == 'medicamento',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Crear stock inicial solo para medicamentos
            if ($art['tipo'] == 'medicamento') {
                DB::table('stocks')->insert([
                    'articulo_id' => $articuloId,
                    'almacen_id' => $almacen->id,
                    'stock_actual' => rand(50, 200),
                    'stock_minimo' => 20,
                    'stock_maximo' => 500,
                    'costo_promedio' => $art['precio'] * 0.6,
                    'valor_total' => rand(50, 200) * ($art['precio'] * 0.6),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
        echo "   ✅ " . count($nuevosArticulos) . " artículos creados\n";

        // 7. CREAR COMPRAS DE PRUEBA
        echo "🛒 Creando Compras de Prueba...\n";
        $user = User::first();
        $almacen = Almacen::first();
        
        for ($i = 1; $i <= 3; $i++) {
            $proveedor = $proveedorIds[array_rand($proveedorIds)];
            $fechaEmision = now()->subDays(rand(1, 30));
            
            $compraId = DB::table('compras')->insertGetId([
                'serie' => 'F001',
                'numero' => str_pad($i, 8, '0', STR_PAD_LEFT),
                'numero_comprobante' => 'F001-' . str_pad($i, 8, '0', STR_PAD_LEFT),
                'proveedor_id' => $proveedor,
                'sucursal_id' => $sucursal->id,
                'almacen_id' => $almacen->id,
                'fecha_emision' => $fechaEmision,
                'fecha_vencimiento' => $fechaEmision->copy()->addDays(30),
                'tipo_comprobante' => 'FACTURA',
                'subtotal' => 0,
                'igv' => 0,
                'total' => 0,
                'estado' => 'PAGADA',
                'tipo_pago' => 'CONTADO',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Agregar detalles de compra
            $medicamentos = Articulo::where('es_medicamento', true)->inRandomOrder()->limit(rand(2, 4))->get();
            $subtotal = 0;
            
            foreach ($medicamentos as $med) {
                $cantidad = rand(20, 100);
                $precioUnitario = $med->precio_compra;
                $itemSubtotal = $cantidad * $precioUnitario;
                $itemIgv = $itemSubtotal * 0.18;
                
                DB::table('compra_detalles')->insert([
                    'compra_id' => $compraId,
                    'articulo_id' => $med->id,
                    'cantidad' => $cantidad,
                    'precio_unitario' => $precioUnitario,
                    'subtotal' => $itemSubtotal,
                    'igv' => $itemIgv,
                    'total' => $itemSubtotal + $itemIgv,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                
                $subtotal += $itemSubtotal;
            }
            
            $igv = $subtotal * 0.18;
            $total = $subtotal + $igv;
            
            DB::table('compras')->where('id', $compraId)->update([
                'subtotal' => $subtotal,
                'igv' => $igv,
                'total' => $total,
            ]);
        }
        echo "   ✅ 3 compras de prueba creadas\n";

        // 8. CREAR VENTAS DE PRUEBA
        echo "💰 Creando Ventas de Prueba...\n";
        $pacientes = Persona::where('tipo', 'PACIENTE')->get();
        $caja = Caja::where('estado', 'ABIERTA')->first();
        
        for ($i = 1; $i <= 5; $i++) {
            $paciente = $pacientes->random();
            $fechaEmision = now()->subDays(rand(0, 15));
            
            $ventaId = DB::table('ventas')->insertGetId([
                'serie' => 'B001',
                'numero' => str_pad($i, 8, '0', STR_PAD_LEFT),
                'cliente_id' => $paciente->id,
                'paciente_id' => $paciente->id,
                'sucursal_id' => $sucursal->id,
                'caja_id' => $caja->id,
                'fecha_emision' => $fechaEmision->format('Y-m-d'),
                'hora_emision' => $fechaEmision->format('H:i:s'),
                'tipo_documento' => 'BOLETA',
                'forma_pago' => $i % 3 == 0 ? 'CREDITO' : 'CONTADO',
                'subtotal' => 0,
                'igv' => 0,
                'total' => 0,
                'estado' => 'COMPLETADA',
                'usuario_id' => $user->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Agregar detalles de venta
            $items = Articulo::whereIn('es_medicamento', [true, false])->inRandomOrder()->limit(rand(2, 3))->get();
            $total = 0;
            
            foreach ($items as $item) {
                $cantidad = rand(1, 5);
                $precioUnitario = $item->precio_venta;
                $itemTotal = $cantidad * $precioUnitario;
                
                DB::table('venta_detalles')->insert([
                    'venta_id' => $ventaId,
                    'articulo_id' => $item->id,
                    'cantidad' => $cantidad,
                    'precio_unitario' => $precioUnitario,
                    'subtotal' => $itemTotal / 1.18,
                    'igv' => $itemTotal - ($itemTotal / 1.18),
                    'total' => $itemTotal,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                
                $total += $itemTotal;
            }
            
            $subtotal = $total / 1.18;
            $igv = $total - $subtotal;
            
            DB::table('ventas')->where('id', $ventaId)->update([
                'subtotal' => $subtotal,
                'igv' => $igv,
                'total' => $total,
            ]);

            // Crear cuenta por cobrar si es a crédito
            if ($i % 3 == 0) {
                DB::table('cuentas_por_cobrar')->insert([
                    'venta_id' => $ventaId,
                    'cliente_id' => $paciente->id,
                    'fecha_emision' => $fechaEmision,
                    'fecha_vencimiento' => $fechaEmision->copy()->addDays(30),
                    'monto_original' => $total,
                    'saldo_actual' => $total,
                    'estado' => 'PENDIENTE',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
        echo "   ✅ 5 ventas de prueba creadas\n";

        // 9. CREAR SOLICITUDES DE LABORATORIO
        echo "🧪 Creando Solicitudes de Laboratorio...\n";
        $medicos = Persona::where('tipo', 'MEDICO')->get();
        
        for ($i = 1; $i <= 4; $i++) {
            $paciente = $pacientes->random();
            $medico = $medicos->random();
            
            $solicitudId = DB::table('solicitudes_laboratorio')->insertGetId([
                'paciente_id' => $paciente->id,
                'medico_solicitante_id' => $medico->id,
                'fecha_solicitud' => now()->subDays(rand(0, 10)),
                'estado' => ['PENDIENTE', 'EN_PROCESO', 'COMPLETADO'][rand(0, 2)],
                'observaciones' => 'Solicitud de exámenes de rutina',
                'usuario_id' => $user->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Agregar exámenes a la solicitud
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
        echo "   ✅ 4 solicitudes de laboratorio creadas\n";

        echo "\n✅ DATOS DE PRUEBA CREADOS EXITOSAMENTE\n\n";
        echo "═══════════════════════════════════════════════════════\n";
        echo "📊 RESUMEN DE DATOS CREADOS:\n";
        echo "═══════════════════════════════════════════════════════\n";
        echo "  • 4 Proveedores\n";
        echo "  • 5 Bancos con cuentas bancarias\n";
        echo "  • 8 Exámenes de laboratorio\n";
        echo "  • 6 Tipos de ecografía\n";
        echo "  • 11 Artículos adicionales (7 medicamentos + 4 servicios)\n";
        echo "  • 3 Compras con detalles\n";
        echo "  • 5 Ventas con detalles\n";
        echo "  • 4 Solicitudes de laboratorio\n";
        echo "═══════════════════════════════════════════════════════\n\n";
    }
}
