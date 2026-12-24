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
        Schema::create('pre_ventas', function (Blueprint $table) {
            $table->id();
            $table->string('token_qr')->unique();
            $table->foreignId('vendedor_id')->nullable()->constrained('users')->onDelete('set null');
            $table->decimal('total', 12, 2)->default(0);
            $table->string('estado')->default('PENDIENTE'); // PENDIENTE, PROCESADA
            $table->timestamps();
        });

        Schema::create('pre_venta_detalles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pre_venta_id')->constrained('pre_ventas')->onDelete('cascade');
            $table->foreignId('articulo_id')->constrained('articulos');
            $table->decimal('cantidad', 12, 2);
            $table->decimal('precio_unitario', 12, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pre_venta_detalles');
        Schema::dropIfExists('pre_ventas');
    }
};
