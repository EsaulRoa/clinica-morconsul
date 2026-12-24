<?php
// database/migrations/2024_01_01_000007_create_creditos_tables.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // CUENTAS POR PAGAR (COMPRAS)
        Schema::create('cuentas_por_pagar', function (Blueprint $table) {
            $table->id();
            $table->foreignId('compra_id')->constrained('compras');
            $table->foreignId('proveedor_id')->constrained('personas');
            $table->date('fecha_emision');
            $table->date('fecha_vencimiento');
            $table->decimal('monto_original', 12, 2);
            $table->decimal('saldo_actual', 12, 2);
            $table->enum('estado', ['PENDIENTE', 'PAGADA', 'VENCIDA', 'CANCELADA']);
            $table->integer('dias_mora')->default(0);
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });

        // AMORTIZACIONES DE CRÉDITO COMPRA
        Schema::create('amortizaciones_compra', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cuenta_por_pagar_id')->constrained('cuentas_por_pagar');
            $table->integer('numero_cuota');
            $table->date('fecha_vencimiento');
            $table->decimal('monto_cuota', 12, 2);
            $table->decimal('capital', 12, 2);
            $table->decimal('interes', 12, 2);
            $table->date('fecha_pago')->nullable();
            $table->decimal('monto_pagado', 12, 2)->default(0);
            $table->enum('estado', ['PENDIENTE', 'PAGADA', 'VENCIDA', 'CANCELADA']);
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });

        // LETRAS POR PAGAR
        Schema::create('letras_por_pagar', function (Blueprint $table) {
            $table->id();
            $table->string('numero_letra', 50)->unique();
            $table->foreignId('cuenta_por_pagar_id')->constrained('cuentas_por_pagar');
            $table->foreignId('proveedor_id')->constrained('personas');
            $table->date('fecha_emision');
            $table->date('fecha_vencimiento');
            $table->decimal('monto_letra', 12, 2);
            $table->string('lugar_giro', 100);
            $table->string('lugar_pago', 100);
            $table->enum('estado', ['POR_COBRAR', 'COBRADA', 'PROTESTADA', 'DEVUELTA', 'CANCELADA']);
            $table->date('fecha_cobro')->nullable();
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });

        // CUENTAS POR COBRAR (VENTAS)
        Schema::create('cuentas_por_cobrar', function (Blueprint $table) {
            $table->id();
            $table->foreignId('venta_id')->constrained('ventas');
            $table->foreignId('cliente_id')->constrained('personas');
            $table->date('fecha_emision');
            $table->date('fecha_vencimiento');
            $table->decimal('monto_original', 12, 2);
            $table->decimal('saldo_actual', 12, 2);
            $table->enum('estado', ['PENDIENTE', 'PAGADA', 'VENCIDA', 'CANCELADA']);
            $table->integer('dias_mora')->default(0);
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });

        // AMORTIZACIONES DE CRÉDITO VENTA
        Schema::create('amortizaciones_venta', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cuenta_por_cobrar_id')->constrained('cuentas_por_cobrar');
            $table->integer('numero_cuota');
            $table->date('fecha_vencimiento');
            $table->decimal('monto_cuota', 12, 2);
            $table->decimal('capital', 12, 2);
            $table->decimal('interes', 12, 2);
            $table->date('fecha_pago')->nullable();
            $table->decimal('monto_pagado', 12, 2)->default(0);
            $table->enum('estado', ['PENDIENTE', 'PAGADA', 'VENCIDA', 'CANCELADA']);
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });

        // LETRAS POR COBRAR
        Schema::create('letras_por_cobrar', function (Blueprint $table) {
            $table->id();
            $table->string('numero_letra', 50)->unique();
            $table->foreignId('cuenta_por_cobrar_id')->constrained('cuentas_por_cobrar');
            $table->foreignId('cliente_id')->constrained('personas');
            $table->date('fecha_emision');
            $table->date('fecha_vencimiento');
            $table->decimal('monto_letra', 12, 2);
            $table->string('lugar_giro', 100);
            $table->string('lugar_pago', 100);
            $table->enum('estado', ['POR_COBRAR', 'COBRADA', 'PROTESTADA', 'DEVUELTA', 'CANCELADA']);
            $table->date('fecha_cobro')->nullable();
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });

        // ALERTAS DE LETRAS
        Schema::create('alertas_letras', function (Blueprint $table) {
            $table->id();
            $table->enum('tipo_letra', ['POR_PAGAR', 'POR_COBRAR']);
            $table->foreignId('letra_id');
            $table->string('letra_tipo');
            $table->enum('tipo_alerta', ['VENCIMIENTO_PROXIMO', 'VENCIDA', 'PROTESTADA']);
            $table->date('fecha_alerta');
            $table->text('mensaje');
            $table->boolean('leida')->default(false);
            $table->foreignId('usuario_notificar_id')->constrained('users');
            $table->timestamps();
        });
    }
};