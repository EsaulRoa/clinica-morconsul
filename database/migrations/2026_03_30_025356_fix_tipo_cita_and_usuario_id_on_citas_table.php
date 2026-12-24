<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Modificar ENUM de tipo_cita para incluir 'WEB'
        // Usamos Raw SQL para asegurar compatibilidad con el tipo ENUM existente
        DB::statement("ALTER TABLE citas MODIFY COLUMN tipo_cita ENUM('PRIMERA_VEZ', 'CONTROL', 'EMERGENCIA', 'SEGUIMIENTO', 'WEB') NOT NULL");

        // 2. Hacer usuario_id nullable para permitir citas desde el portal público
        Schema::table('citas', function (Blueprint $table) {
            $table->unsignedBigInteger('usuario_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('citas', function (Blueprint $table) {
            $table->unsignedBigInteger('usuario_id')->nullable(false)->change();
        });
        
        DB::statement("ALTER TABLE citas MODIFY COLUMN tipo_cita ENUM('PRIMERA_VEZ', 'CONTROL', 'EMERGENCIA', 'SEGUIMIENTO') NOT NULL");
    }
};
