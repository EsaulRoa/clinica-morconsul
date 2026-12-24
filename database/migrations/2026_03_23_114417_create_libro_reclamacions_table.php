<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('libro_reclamaciones', function (Blueprint $table) {
            $table->id();
            $table->string('correlativo')->unique(); // Ej: 2024-0001
            $table->dateTime('fecha_reclamacion');
            
            // 1. Identificación del Consumidor
            $table->string('nombre_completo');
            $table->string('tipo_documento'); // DNI, CE, RUC, Pasaporte
            $table->string('numero_documento');
            $table->string('direccion');
            $table->string('telefono');
            $table->string('email');
            $table->boolean('es_menor')->default(false);
            $table->string('nombre_apoderado')->nullable();
            
            // 2. Identificación del Bien Contratado
            $table->enum('tipo_bien', ['Producto', 'Servicio'])->default('Servicio');
            $table->decimal('monto_reclamado', 10, 2)->nullable();
            $table->text('descripcion_bien')->nullable();
            
            // 3. Detalle de la Reclamación y Pedido del Consumidor
            $table->enum('tipo_reclamacion', ['Reclamo', 'Queja']); // Reclamo (Disconformidad relacionada a los productos o servicios), Queja (Disconformidad no relacionada directamente a los productos o servicios, o malestar o descontento respecto a la atención al público)
            $table->text('detalle_reclamacion');
            $table->text('pedido_consumidor');
            
            // 4. Observaciones y Acciones Adoptadas por el Proveedor (Admin)
            $table->enum('estado', ['Pendiente', 'En Proceso', 'Resuelto', 'Cerrado'])->default('Pendiente');
            $table->text('acciones_tomadas')->nullable();
            $table->dateTime('fecha_respuesta')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('libro_reclamaciones');
    }
};
