<?php
// database/migrations/2024_01_01_000006_create_caja_bancos_tables.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // BANCOS Y CAJAS ya están en create_base_tables.php

        // MOVIMIENTOS BANCARIOS
        Schema::create('movimientos_bancarios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cuenta_bancaria_id')->constrained('cuentas_bancarias');
            $table->date('fecha');
            $table->enum('tipo', ['DEPOSITO', 'RETIRO', 'TRANSFERENCIA', 'CHEQUE']);
            $table->enum('operacion', ['INGRESO', 'EGRESO']);
            $table->decimal('monto', 12, 2);
            $table->string('numero_operacion', 50)->nullable();
            $table->text('descripcion');
            $table->enum('estado', ['PENDIENTE', 'CONFIRMADO', 'ANULADO']);
            $table->foreignId('usuario_id')->constrained('users');
            $table->timestamps();
        });

        // MOVIMIENTOS DE CAJA
        Schema::create('movimientos_caja', function (Blueprint $table) {
            $table->id();
            $table->foreignId('caja_id')->constrained('cajas');
            $table->enum('tipo', ['APERTURA', 'INGRESO', 'EGRESO', 'CIERRE']);
            $table->string('descripcion', 200);
            $table->enum('metodo_pago', ['EFECTIVO', 'TARJETA', 'TRANSFERENCIA', 'CHEQUE', 'YAPE', 'PLIN']);
            $table->decimal('monto', 12, 2);
            $table->enum('moneda', ['PEN', 'USD']);
            $table->decimal('tipo_cambio', 10, 4)->nullable();
            $table->enum('estado', ['PENDIENTE', 'CONFIRMADO', 'ANULADO']);
            $table->foreignId('usuario_id')->constrained('users');
            $table->timestamps();
        });

        // PAGOS DE VENTAS
        Schema::create('pagos_ventas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('venta_id')->constrained('ventas');
            $table->foreignId('caja_id')->constrained('cajas');
            $table->date('fecha_pago');
            $table->enum('metodo_pago', ['EFECTIVO', 'TARJETA', 'TRANSFERENCIA', 'CHEQUE', 'YAPE', 'PLIN']);
            $table->decimal('monto', 12, 2);
            $table->enum('moneda', ['PEN', 'USD']);
            $table->decimal('tipo_cambio', 10, 4)->nullable();
            $table->string('numero_operacion', 50)->nullable();
            $table->text('observaciones')->nullable();
            $table->foreignId('usuario_id')->constrained('users');
            $table->timestamps();
        });

        // PAGOS DE COMPRAS
        Schema::create('pagos_compras', function (Blueprint $table) {
            $table->id();
            $table->foreignId('compra_id')->constrained('compras');
            $table->foreignId('cuenta_bancaria_id')->nullable()->constrained('cuentas_bancarias');
            $table->date('fecha_pago');
            $table->enum('metodo_pago', ['EFECTIVO', 'TRANSFERENCIA', 'CHEQUE']);
            $table->decimal('monto', 12, 2);
            $table->enum('moneda', ['PEN', 'USD']);
            $table->decimal('tipo_cambio', 10, 4)->nullable();
            $table->string('numero_operacion', 50)->nullable();
            $table->text('observaciones')->nullable();
            $table->foreignId('usuario_id')->constrained('users');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pagos_compras');
        Schema::dropIfExists('pagos_ventas');
        Schema::dropIfExists('movimientos_caja');
        Schema::dropIfExists('movimientos_bancarios');
    }
};