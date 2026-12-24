<?php
// database/migrations/2024_01_01_000009_create_web_tables.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // PEDIDOS WEB
        Schema::create('pedidos_web', function (Blueprint $table) {
            $table->id();
            $table->string('codigo_pedido', 20)->unique();
            $table->foreignId('cliente_id')->nullable()->constrained('personas');
            $table->string('cliente_nombre', 100);
            $table->string('cliente_email', 100);
            $table->string('cliente_telefono', 20);
            $table->string('cliente_direccion', 200);
            $table->foreignId('sucursal_id')->constrained('sucursales');
            $table->enum('estado', ['PENDIENTE', 'CONFIRMADO', 'PREPARACION', 'ENVIADO', 'ENTREGADO', 'CANCELADO']);
            $table->decimal('subtotal', 12, 2);
            $table->decimal('igv', 12, 2);
            $table->decimal('total', 12, 2);
            $table->text('observaciones')->nullable();
            $table->foreignId('venta_id')->nullable()->constrained('ventas');
            $table->timestamps();
        });

        Schema::create('pedido_web_detalles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pedido_web_id')->constrained('pedidos_web')->onDelete('cascade');
            $table->foreignId('articulo_id')->constrained('articulos');
            $table->decimal('cantidad', 10, 2);
            $table->decimal('precio_unitario', 10, 2);
            $table->decimal('subtotal', 10, 2);
            $table->timestamps();
        });

        // SINCronización WEB
        Schema::create('sincronizaciones_web', function (Blueprint $table) {
            $table->id();
            $table->enum('tipo', ['PRODUCTOS', 'STOCK', 'PEDIDOS', 'CLIENTES']);
            $table->enum('direccion', ['LOCAL_A_WEB', 'WEB_A_LOCAL']);
            $table->enum('estado', ['PENDIENTE', 'EN_PROCESO', 'COMPLETADO', 'ERROR']);
            $table->integer('total_registros')->default(0);
            $table->integer('registros_procesados')->default(0);
            $table->integer('registros_error')->default(0);
            $table->text('log_proceso')->nullable();
            $table->foreignId('usuario_id')->constrained('users');
            $table->timestamps();
        });

        // CONFIGURACIÓN WEB
        Schema::create('configuraciones_web', function (Blueprint $table) {
            $table->id();
            $table->string('clave', 100)->unique();
            $table->text('valor');
            $table->text('descripcion')->nullable();
            $table->timestamps();
        });
    }
};