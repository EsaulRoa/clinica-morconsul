<?php
// database/migrations/2024_01_01_000003_create_medico_tables.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // ESPECIALIDADES Y MÉDICOS
        Schema::create('medico_especialidades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('medico_id')->constrained('personas');
            $table->foreignId('especialidad_id')->constrained('especialidades');
            $table->string('codigo_colegiatura', 50)->nullable();
            $table->decimal('porcentaje_comision', 5, 2)->default(0);
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });

        // HISTORIAL CLÍNICO DETALLADO
        Schema::create('historias_clinicas_detalles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('historia_clinica_id')->constrained('historias_clinicas')->onDelete('cascade');
            $table->foreignId('medico_id')->constrained('personas');
            $table->date('fecha_consulta');
            $table->text('motivo_consulta');
            $table->text('enfermedad_actual');
            $table->json('examen_fisico')->nullable();
            $table->text('diagnostico_presuntivo');
            $table->text('tratamiento');
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });

        // CITAS
        Schema::create('citas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paciente_id')->constrained('personas');
            $table->foreignId('medico_id')->constrained('personas');
            $table->foreignId('especialidad_id')->constrained('especialidades');
            $table->foreignId('sucursal_id')->constrained('sucursales');
            $table->date('fecha_cita');
            $table->time('hora_inicio');
            $table->time('hora_fin');
            $table->enum('estado', ['PENDIENTE', 'CONFIRMADA', 'ATENDIDA', 'CANCELADA', 'NO_ASISTIO']);
            $table->enum('tipo_cita', ['PRIMERA_VEZ', 'CONTROL', 'EMERGENCIA', 'SEGUIMIENTO']);
            $table->text('observaciones')->nullable();
            $table->foreignId('usuario_id')->constrained('users');
            $table->timestamps();
        });

        // LABORATORIOS
        Schema::create('examenes_laboratorio', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 20)->unique();
            $table->string('nombre', 200);
            $table->text('descripcion')->nullable();
            $table->enum('tipo_muestra', ['SANGRE', 'ORINA', 'HECES', 'SECRECION', 'OTRO']);
            $table->decimal('precio', 10, 2);
            $table->integer('tiempo_resultado')->comment('En horas');
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });

        Schema::create('solicitudes_laboratorio', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paciente_id')->constrained('personas');
            $table->foreignId('medico_solicitante_id')->constrained('personas');
            $table->date('fecha_solicitud');
            $table->enum('estado', ['PENDIENTE', 'PROCESANDO', 'COMPLETADO', 'CANCELADO']);
            $table->text('observaciones')->nullable();
            $table->foreignId('usuario_id')->constrained('users');
            $table->timestamps();
        });

        Schema::create('solicitud_laboratorio_detalles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('solicitud_laboratorio_id')->constrained('solicitudes_laboratorio')->onDelete('cascade');
            $table->foreignId('examen_laboratorio_id')->constrained('examenes_laboratorio');
            $table->text('indicaciones')->nullable();
            $table->text('resultado')->nullable();
            $table->string('archivo_resultado')->nullable();
            $table->timestamps();
        });

        // ECOGRAFÍAS
        Schema::create('ecografias', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 20)->unique();
            $table->string('nombre', 200);
            $table->text('descripcion')->nullable();
            $table->decimal('precio', 10, 2);
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });

        Schema::create('solicitudes_ecografia', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paciente_id')->constrained('personas');
            $table->foreignId('medico_solicitante_id')->constrained('personas');
            $table->date('fecha_solicitud');
            $table->enum('estado', ['PENDIENTE', 'REALIZADA', 'CANCELADA']);
            $table->text('observaciones')->nullable();
            $table->string('archivo_imagen')->nullable();
            $table->string('archivo_informe')->nullable();
            $table->foreignId('usuario_id')->constrained('users');
            $table->timestamps();
        });

        // HOSPITALIZACIÓN
        Schema::create('hospitalizaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paciente_id')->constrained('personas');
            $table->foreignId('medico_tratante_id')->constrained('personas');
            $table->foreignId('sucursal_id')->constrained('sucursales');
            $table->string('numero_habitacion', 10);
            $table->date('fecha_ingreso');
            $table->time('hora_ingreso');
            $table->date('fecha_alta')->nullable();
            $table->time('hora_alta')->nullable();
            $table->enum('estado', ['INTERNADO', 'ALTA', 'TRANSFERIDO', 'FALLECIDO']);
            $table->text('motivo_ingreso');
            $table->text('diagnostico_ingreso');
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });

        // RECETAS MÉDICAS
        Schema::create('recetas_medicas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paciente_id')->constrained('personas');
            $table->foreignId('medico_id')->constrained('personas');
            $table->foreignId('cita_id')->nullable()->constrained('citas');
            $table->date('fecha_emision');
            $table->text('indicaciones_generales')->nullable();
            $table->enum('estado', ['ACTIVA', 'COMPLETADA', 'CANCELADA']);
            $table->foreignId('usuario_id')->constrained('users');
            $table->timestamps();
        });

        Schema::create('receta_detalles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('receta_medica_id')->constrained('recetas_medicas')->onDelete('cascade');
            $table->foreignId('articulo_id')->constrained('articulos');
            $table->string('dosis', 100);
            $table->string('frecuencia', 100);
            $table->string('duracion', 100);
            $table->text('indicaciones')->nullable();
            $table->integer('cantidad')->default(1);
            $table->timestamps();
        });

        // COMISIONES POR RECOMENDACIÓN
        Schema::create('comisiones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('medico_id')->constrained('personas');
            $table->foreignId('paciente_referido_id')->constrained('personas');
            $table->foreignId('venta_id')->nullable()->constrained('ventas');
            $table->decimal('monto_venta', 10, 2);
            $table->decimal('porcentaje_comision', 5, 2);
            $table->decimal('monto_comision', 10, 2);
            $table->date('fecha_comision');
            $table->enum('estado', ['PENDIENTE', 'PAGADA', 'CANCELADA']);
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });

        // CMS (CONTENT MANAGEMENT SYSTEM)
        Schema::create('cms_paginas', function (Blueprint $table) {
            $table->id();
            $table->string('titulo', 200);
            $table->string('slug')->unique();
            $table->text('contenido');
            $table->enum('estado', ['BORRADOR', 'PUBLICADO', 'OCULTO']);
            $table->json('meta_datos')->nullable();
            $table->foreignId('usuario_id')->constrained('users');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('cms_paginas');
        Schema::dropIfExists('comisiones');
        Schema::dropIfExists('receta_detalles');
        Schema::dropIfExists('recetas_medicas');
        Schema::dropIfExists('hospitalizaciones');
        Schema::dropIfExists('solicitudes_ecografia');
        Schema::dropIfExists('ecografias');
        Schema::dropIfExists('solicitud_laboratorio_detalles');
        Schema::dropIfExists('solicitudes_laboratorio');
        Schema::dropIfExists('examenes_laboratorio');
        Schema::dropIfExists('citas');
        Schema::dropIfExists('historias_clinicas_detalles');
        Schema::dropIfExists('medico_especialidades');
    }
};