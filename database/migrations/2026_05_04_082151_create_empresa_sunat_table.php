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
        Schema::create('empresa_sunat', function (Blueprint $table) {
            $table->id();
            $table->string('ruc', 11)->unique();
            $table->string('razon_social');
            $table->string('nombre_comercial')->nullable();
            $table->string('usuario_sol');
            $table->string('clave_sol');
            $table->string('certificado_path')->nullable();
            $table->string('certificado_clave')->nullable();
            $table->string('client_id')->nullable();
            $table->string('client_secret')->nullable();
            $table->enum('entorno', ['beta', 'produccion'])->default('beta');
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('empresa_sunat');
    }
};
