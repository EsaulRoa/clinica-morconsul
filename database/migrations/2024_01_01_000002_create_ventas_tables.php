<?php
// database/migrations/2024_01_01_000004_create_ventas_tables.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // VENTAS
        Schema::create('ventas', function (Blueprint $table) {
            $table->id();
            $table->string('serie', 4);
            $table->string('numero', 8);
            $table->foreignId('cliente_id')->constrained('personas');
            $table->foreignId('paciente_id')->nullable()->constrained('personas');
            $table->foreignId('sucursal_id')->constrained('sucursales');
            $table->foreignId('caja_id')->constrained('cajas');
            $table->foreignId('cotizacion_id')->nullable()->constrained('cotizaciones');
            $table->date('fecha_emision');
            $table->time('hora_emision');
            $table->enum('tipo_documento', ['FACTURA', 'BOLETA', 'NOTA_CREDITO', 'NOTA_DEBITO', 'TICKET']);
            $table->enum('tipo_operacion', ['VENTA_INTERNA', 'EXPORTACION', 'VENTA_NO_GRAVADA', 'OTROS']);
            $table->enum('forma_pago', ['CONTADO', 'CREDITO', 'MIXTO']);
            $table->decimal('subtotal', 12, 2);
            $table->decimal('descuento_global', 12, 2)->default(0);
            $table->decimal('igv', 12, 2);
            $table->decimal('total', 12, 2);
            $table->decimal('vuelto', 12, 2)->default(0);
            $table->enum('estado_sunat', ['PENDIENTE', 'ACEPTADO', 'RECHAZADO', 'ANULADO']);
            $table->enum('estado', ['PENDIENTE', 'COMPLETADA', 'ANULADA']);
            $table->text('observaciones')->nullable();
            $table->foreignId('usuario_id')->constrained('users');
            $table->timestamps();
            $table->unique(['serie', 'numero', 'sucursal_id']);
        });

        Schema::create('venta_detalles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('venta_id')->constrained('ventas')->onDelete('cascade');
            $table->foreignId('articulo_id')->constrained('articulos');
            $table->decimal('cantidad', 10, 2);
            $table->decimal('precio_unitario', 10, 2);
            $table->decimal('descuento', 10, 2)->default(0);
            $table->decimal('subtotal', 10, 2);
            $table->decimal('igv', 10, 2);
            $table->decimal('total', 10, 2);
            $table->text('descripcion_adicional')->nullable();
            $table->timestamps();
        });

        // GUIAS DE REMISIÓN
        Schema::create('guias_remision', function (Blueprint $table) {
            $table->id();
            $table->string('serie', 4);
            $table->string('numero', 8);
            $table->foreignId('venta_id')->nullable()->constrained('ventas');
            $table->foreignId('cliente_id')->constrained('personas');
            $table->foreignId('sucursal_origen_id')->constrained('sucursales');
            $table->foreignId('sucursal_destino_id')->constrained('sucursales');
            $table->foreignId('transportista_id')->nullable()->constrained('personas');
            $table->date('fecha_emision');
            $table->date('fecha_trasalado');
            $table->string('motivo_traslado', 200);
            $table->enum('estado', ['PENDIENTE', 'DESPACHADA', 'RECIBIDA', 'ANULADA']);
            $table->text('observaciones')->nullable();
            $table->foreignId('usuario_id')->constrained('users');
            $table->timestamps();
        });

        Schema::create('guia_remision_detalles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guia_remision_id')->constrained('guias_remision')->onDelete('cascade');
            $table->foreignId('articulo_id')->constrained('articulos');
            $table->decimal('cantidad', 10, 2);
            $table->text('descripcion')->nullable();
            $table->timestamps();
        });

        // NOTAS DE CRÉDITO
        Schema::create('notas_credito', function (Blueprint $table) {
            $table->id();
            $table->string('serie', 4);
            $table->string('numero', 8);
            $table->foreignId('venta_id')->constrained('ventas');
            $table->foreignId('cliente_id')->constrained('personas');
            $table->foreignId('sucursal_id')->constrained('sucursales');
            $table->date('fecha_emision');
            $table->enum('motivo', ['ANULACION', 'DESCUENTO', 'DEVOLUCION', 'OTROS']);
            $table->decimal('subtotal', 12, 2);
            $table->decimal('igv', 12, 2);
            $table->decimal('total', 12, 2);
            $table->text('observaciones')->nullable();
            $table->foreignId('usuario_id')->constrained('users');
            $table->timestamps();
        });

        // NOTAS DE DÉBITO
        Schema::create('notas_debito', function (Blueprint $table) {
            $table->id();
            $table->string('serie', 4);
            $table->string('numero', 8);
            $table->foreignId('venta_id')->constrained('ventas');
            $table->foreignId('cliente_id')->constrained('personas');
            $table->foreignId('sucursal_id')->constrained('sucursales');
            $table->date('fecha_emision');
            $table->enum('motivo', ['INTERESES', 'GASTOS', 'AUMENTO_VALOR', 'OTROS']);
            $table->decimal('subtotal', 12, 2);
            $table->decimal('igv', 12, 2);
            $table->decimal('total', 12, 2);
            $table->text('observaciones')->nullable();
            $table->foreignId('usuario_id')->constrained('users');
            $table->timestamps();
        });
    }
};