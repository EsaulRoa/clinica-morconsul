<?php
// database/migrations/2024_01_01_000002_create_compras_tables.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // ORDEN DE COMPRA
        Schema::create('ordenes_compra', function (Blueprint $table) {
            $table->id();
            $table->string('numero_orden', 20)->unique();
            $table->foreignId('proveedor_id')->constrained('personas');
            $table->foreignId('sucursal_id')->constrained('sucursales');
            $table->date('fecha_emision');
            $table->date('fecha_entrega_estimada');
            $table->enum('estado', ['PENDIENTE', 'APROBADA', 'RECHAZADA', 'PARCIAL', 'COMPLETADA', 'ANULADA']);
            $table->decimal('subtotal', 12, 2);
            $table->decimal('igv', 12, 2);
            $table->decimal('total', 12, 2);
            $table->text('observaciones')->nullable();
            $table->foreignId('usuario_id')->constrained('users');
            $table->timestamps();
        });

        Schema::create('orden_compra_detalles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('orden_compra_id')->constrained('ordenes_compra')->onDelete('cascade');
            $table->foreignId('articulo_id')->constrained('articulos');
            $table->decimal('cantidad', 10, 2);
            $table->decimal('precio_unitario', 10, 2);
            $table->decimal('subtotal', 10, 2);
            $table->decimal('igv', 10, 2);
            $table->decimal('total', 10, 2);
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });

        // COMPRAS
        Schema::create('compras', function (Blueprint $table) {
            $table->id();
            $table->string('serie', 4);
            $table->string('numero', 8);
            $table->foreignId('proveedor_id')->constrained('personas');
            $table->foreignId('sucursal_id')->constrained('sucursales');
            $table->foreignId('almacen_id')->constrained('almacenes');
            $table->foreignId('orden_compra_id')->nullable()->constrained('ordenes_compra');
            $table->date('fecha_emision');
            $table->date('fecha_vencimiento');
            $table->enum('tipo_comprobante', ['FACTURA', 'BOLETA', 'NOTA_CREDITO', 'NOTA_DEBITO', 'TICKET']);
            $table->string('numero_comprobante', 20);
            $table->decimal('subtotal', 12, 2);
            $table->decimal('igv', 12, 2);
            $table->decimal('total', 12, 2);
            $table->enum('estado', ['PENDIENTE', 'PAGADA', 'ANULADA']);
            $table->enum('tipo_pago', ['CONTADO', 'CREDITO']);
            $table->integer('dias_credito')->nullable();
            $table->text('observaciones')->nullable();
            $table->timestamps();
            $table->unique(['serie', 'numero', 'sucursal_id']);
        });

        Schema::create('compra_detalles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('compra_id')->constrained('compras')->onDelete('cascade');
            $table->foreignId('articulo_id')->constrained('articulos');
            $table->decimal('cantidad', 10, 2);
            $table->decimal('precio_unitario', 10, 2);
            $table->decimal('descuento', 10, 2)->default(0);
            $table->decimal('subtotal', 10, 2);
            $table->decimal('igv', 10, 2);
            $table->decimal('total', 10, 2);
            $table->decimal('cantidad_recibida', 10, 2)->default(0);
            $table->timestamps();
        });

        // GASTOS (MAESTRO)
        Schema::create('categorias_gastos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100);
            $table->text('descripcion')->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });

        // GASTOS (TRANSACCIONAL)
        Schema::create('gastos', function (Blueprint $table) {
            $table->id();
            $table->string('numero_documento', 20);
            $table->foreignId('sucursal_id')->constrained('sucursales');
            $table->foreignId('proveedor_id')->nullable()->constrained('personas');
            $table->foreignId('categoria_gasto_id')->constrained('categorias_gastos');
            $table->date('fecha');
            $table->decimal('monto', 10, 2);
            $table->string('metodo_pago', 20);
            $table->text('descripcion')->nullable();
            $table->text('observaciones')->nullable();
            $table->foreignId('usuario_id')->constrained('users');
            $table->timestamps();
        });

    }
};