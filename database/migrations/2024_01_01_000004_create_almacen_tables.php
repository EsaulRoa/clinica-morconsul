<?php
// database/migrations/2024_01_01_000005_create_almacen_tables.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // STOCK POR ALMACÉN
        Schema::create('stocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('articulo_id')->constrained('articulos');
            $table->foreignId('almacen_id')->constrained('almacenes');
            $table->decimal('stock_actual', 10, 2)->default(0);
            $table->decimal('stock_minimo', 10, 2)->default(0);
            $table->decimal('stock_maximo', 10, 2)->default(0);
            $table->decimal('costo_promedio', 10, 2)->default(0);
            $table->decimal('valor_total', 12, 2)->default(0);
            $table->timestamps();
            $table->unique(['articulo_id', 'almacen_id']);
        });

        // KARDEX VALORIZADO
        Schema::create('kardex', function (Blueprint $table) {
            $table->id();
            $table->foreignId('articulo_id')->constrained('articulos');
            $table->foreignId('almacen_id')->constrained('almacenes');
            $table->date('fecha');
            $table->string('documento_tipo', 50);
            $table->string('documento_serie', 4);
            $table->string('documento_numero', 8);
            $table->text('descripcion');
            $table->decimal('entrada_cantidad', 10, 2)->default(0);
            $table->decimal('entrada_costo_unitario', 10, 2)->default(0);
            $table->decimal('entrada_total', 12, 2)->default(0);
            $table->decimal('salida_cantidad', 10, 2)->default(0);
            $table->decimal('salida_costo_unitario', 10, 2)->default(0);
            $table->decimal('salida_total', 12, 2)->default(0);
            $table->decimal('saldo_cantidad', 10, 2);
            $table->decimal('saldo_costo_unitario', 10, 2);
            $table->decimal('saldo_total', 12, 2);
            $table->foreignId('usuario_id')->constrained('users');
            $table->timestamps();
        });

        // TRASLADOS ENTRE ALMACENES
        Schema::create('traslados_almacen', function (Blueprint $table) {
            $table->id();
            $table->string('numero_traslado', 20)->unique();
            $table->foreignId('almacen_origen_id')->constrained('almacenes');
            $table->foreignId('almacen_destino_id')->constrained('almacenes');
            $table->date('fecha_traslado');
            $table->enum('estado', ['PENDIENTE', 'EN_TRANSITO', 'RECIBIDO', 'ANULADO']);
            $table->text('observaciones')->nullable();
            $table->foreignId('usuario_id')->constrained('users');
            $table->timestamps();
        });

        Schema::create('traslado_detalles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('traslado_almacen_id')->constrained('traslados_almacen')->onDelete('cascade');
            $table->foreignId('articulo_id')->constrained('articulos');
            $table->decimal('cantidad', 10, 2);
            $table->decimal('costo_unitario', 10, 2);
            $table->decimal('costo_total', 10, 2);
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });

        // INVENTARIO FÍSICO
        Schema::create('inventarios_fisicos', function (Blueprint $table) {
            $table->id();
            $table->string('numero_inventario', 20)->unique();
            $table->foreignId('almacen_id')->constrained('almacenes');
            $table->date('fecha_inventario');
            $table->enum('estado', ['EN_PROCESO', 'COMPLETADO', 'AJUSTADO', 'ANULADO']);
            $table->text('observaciones')->nullable();
            $table->foreignId('usuario_id')->constrained('users');
            $table->timestamps();
        });

        Schema::create('inventario_detalles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inventario_fisico_id')->constrained('inventarios_fisicos')->onDelete('cascade');
            $table->foreignId('articulo_id')->constrained('articulos');
            $table->decimal('stock_sistema', 10, 2);
            $table->decimal('stock_fisico', 10, 2);
            $table->decimal('diferencia', 10, 2);
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });

        // AJUSTES DE INVENTARIO
        Schema::create('ajustes_inventario', function (Blueprint $table) {
            $table->id();
            $table->string('numero_ajuste', 20)->unique();
            $table->foreignId('almacen_id')->constrained('almacenes');
            $table->date('fecha_ajuste');
            $table->enum('tipo_ajuste', ['INGRESO', 'SALIDA', 'CORRECCION']);
            $table->text('motivo');
            $table->enum('estado', ['PENDIENTE', 'APROBADO', 'ANULADO']);
            $table->foreignId('usuario_id')->constrained('users');
            $table->timestamps();
        });

        Schema::create('ajuste_detalles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ajuste_inventario_id')->constrained('ajustes_inventario')->onDelete('cascade');
            $table->foreignId('articulo_id')->constrained('articulos');
            $table->decimal('cantidad', 10, 2);
            $table->decimal('costo_unitario', 10, 2);
            $table->decimal('costo_total', 10, 2);
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });
    }
};