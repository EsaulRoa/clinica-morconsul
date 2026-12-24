<?php
// database/migrations/2024_01_01_000008_create_facturacion_tables.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // COMPROBANTES SUNAT
        Schema::create('comprobantes_sunat', function (Blueprint $table) {
            $table->id();
            $table->foreignId('venta_id')->constrained('ventas');
            $table->string('ticket', 100)->nullable();
            $table->enum('estado', ['PENDIENTE', 'ACEPTADO', 'RECHAZADO', 'ANULADO']);
            $table->string('codigo_respuesta', 10)->nullable();
            $table->text('mensaje_respuesta')->nullable();
            $table->text('hash_cdr')->nullable();
            $table->text('hash_cpe')->nullable();
            $table->longText('xml_enviado')->nullable();
            $table->longText('cdr_respuesta')->nullable();
            $table->text('enlace_pdf')->nullable();
            $table->text('enlace_xml')->nullable();
            $table->text('enlace_cdr')->nullable();
            $table->timestamps();
        });

        // BAJAS DE COMPROBANTES
        Schema::create('bajas_comprobantes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('venta_id')->constrained('ventas');
            $table->string('ticket_baja', 100)->nullable();
            $table->enum('estado', ['PENDIENTE', 'ACEPTADO', 'RECHAZADO']);
            $table->string('codigo_respuesta', 10)->nullable();
            $table->text('mensaje_respuesta')->nullable();
            $table->longText('xml_enviado')->nullable();
            $table->longText('cdr_respuesta')->nullable();
            $table->timestamps();
        });

        // RESUMENES DE BOLETAS
        Schema::create('resumenes_boletas', function (Blueprint $table) {
            $table->id();
            $table->string('numero_resumen', 20)->unique();
            $table->date('fecha_emision');
            $table->date('fecha_envio')->nullable();
            $table->integer('cantidad_comprobantes');
            $table->enum('estado', ['PENDIENTE', 'ENVIADO', 'ACEPTADO', 'RECHAZADO']);
            $table->string('ticket', 100)->nullable();
            $table->string('codigo_respuesta', 10)->nullable();
            $table->text('mensaje_respuesta')->nullable();
            $table->longText('xml_enviado')->nullable();
            $table->longText('cdr_respuesta')->nullable();
            $table->timestamps();
        });

        Schema::create('resumen_detalles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resumen_boletas_id')->constrained('resumenes_boletas')->onDelete('cascade');
            $table->foreignId('venta_id')->constrained('ventas');
            $table->enum('tipo_operacion', ['VENTA', 'ANULACION']);
            $table->timestamps();
        });
    }
};