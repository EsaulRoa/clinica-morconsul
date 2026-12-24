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

class ComprasVentasSeeder extends Seeder
{
    public function run(): void
    {
        echo "\n🔄 Creando Compras y Ventas de Prueba...\n\n";

        $sucursal = Sucursal::first();
        $almacen = Almacen::first();
        $user = User::first();
        $proveedores = Persona::where('tipo', 'PROVEEDOR')->pluck('id')->toArray();
        $pacientes = Persona::where('tipo', 'PACIENTE')->get();
        $caja = Caja::where('estado', 'ABIERTA')->first();

        // CREAR COMPRAS
        if (count($proveedores) > 0) {
            echo "🛒 Creando Compras de Prueba...\n";
            
            for ($i = 1; $i <= 3; $i++) {
                $proveedor = $proveedores[array_rand($proveedores)];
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
            echo "   ✅ 3 compras creadas\n";
        }

        // CREAR VENTAS
        if ($pacientes->count() > 0 && $caja) {
            echo "💰 Creando Ventas de Prueba...\n";
            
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
                $items = Articulo::inRandomOrder()->limit(rand(2, 3))->get();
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
            echo "   ✅ 5 ventas creadas\n";
        }

        // CREAR SOLICITUDES DE LABORATORIO
        $medicos = Persona::where('tipo', 'MEDICO')->get();
        if ($medicos->count() > 0 && $pacientes->count() > 0) {
            echo "🧪 Creando Solicitudes de Laboratorio...\n";
            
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
        }

        echo "\n✅ DATOS DE PRUEBA CREADOS EXITOSAMENTE\n\n";
        echo "═══════════════════════════════════════════════════════\n";
        echo "📊 RESUMEN:\n";
        echo "═══════════════════════════════════════════════════════\n";
        echo "  • 3 Compras con detalles\n";
        echo "  • 5 Ventas con detalles\n";
        echo "  • 2 Cuentas por cobrar (ventas a crédito)\n";
        echo "  • 4 Solicitudes de laboratorio\n";
        echo "═══════════════════════════════════════════════════════\n\n";
    }
}
