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
        Schema::table('ventas', function (Blueprint $table) {
            $table->string('referencia_pago', 50)->nullable()->after('metodo_pago');
        });

        Schema::table('movimientos_caja', function (Blueprint $table) {
            $table->string('numero_operacion', 50)->nullable()->after('metodo_pago');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ventas', function (Blueprint $table) {
            $table->dropColumn('referencia_pago');
        });

        Schema::table('movimientos_caja', function (Blueprint $table) {
            $table->dropColumn('numero_operacion');
        });
    }
};
