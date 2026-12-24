<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('movimientos_caja', function (Blueprint $table) {
            $table->string('metodo_pago', 50)->change();
        });

        Schema::table('pagos_ventas', function (Blueprint $table) {
            $table->string('metodo_pago', 50)->change();
        });

        Schema::table('pagos_compras', function (Blueprint $table) {
            $table->string('metodo_pago', 50)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Se mantiene como string por flexibilidad
    }
};
