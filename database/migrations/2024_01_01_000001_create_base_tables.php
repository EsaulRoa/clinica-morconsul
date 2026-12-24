<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // 1. GENÉRICOS (Maestros independientes)
        Schema::create('sucursales', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 10)->unique();
            $table->string('nombre', 100);
            $table->string('direccion', 200);
            $table->string('telefono', 20);
            $table->string('email', 100);
            $table->boolean('principal')->default(false);
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });

        Schema::create('unidades_medida', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 10)->unique();
            $table->string('nombre', 50);
            $table->string('simbolo', 10);
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });

        Schema::create('lineas', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 10)->unique();
            $table->string('nombre', 100);
            $table->text('descripcion')->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });

        Schema::create('marcas', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 10)->unique();
            $table->string('nombre', 100);
            $table->text('descripcion')->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });

        Schema::create('especialidades', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 10)->unique();
            $table->string('nombre', 100);
            $table->text('descripcion')->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });

        Schema::create('bancos', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 10)->unique();
            $table->string('nombre', 100);
            $table->string('nombre_corto', 50);
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });

        Schema::create('tipos_cambio', function (Blueprint $table) {
            $table->id();
            $table->date('fecha');
            $table->decimal('compra', 10, 4);
            $table->decimal('venta', 10, 4);
            $table->timestamps();
            $table->unique(['fecha']);
        });

        // 2. DEPENDIENTES NIVEL 1
        Schema::create('categorias', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 10)->unique();
            $table->string('nombre', 100);
            $table->foreignId('linea_id')->constrained('lineas');
            $table->text('descripcion')->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });

        Schema::create('almacenes', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 10)->unique();
            $table->string('nombre', 100);
            $table->foreignId('sucursal_id')->constrained('sucursales');
            $table->string('ubicacion', 200)->nullable();
            $table->boolean('principal')->default(false);
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });

        Schema::create('personas', function (Blueprint $table) {
            $table->id();
            $table->enum('tipo', ['PACIENTE', 'PROVEEDOR', 'EMPLEADO', 'MEDICO', 'USUARIO']);
            $table->string('documento_tipo', 20);
            $table->string('documento_numero', 20)->unique();
            $table->string('nombres', 100);
            $table->string('apellidos', 100);
            $table->string('razon_social', 200)->nullable();
            $table->string('direccion', 200)->nullable();
            $table->string('telefono', 20)->nullable();
            $table->string('email', 100)->nullable();
            $table->date('fecha_nacimiento')->nullable();
            $table->enum('genero', ['M', 'F'])->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('cuentas_bancarias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('banco_id')->constrained('bancos');
            $table->foreignId('sucursal_id')->constrained('sucursales');
            $table->string('numero_cuenta', 50);
            $table->string('numero_cci', 50)->nullable();
            $table->enum('moneda', ['PEN', 'USD']);
            $table->decimal('saldo_actual', 12, 2)->default(0);
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });

        Schema::create('cajas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100);
            $table->foreignId('sucursal_id')->constrained('sucursales');
            $table->foreignId('responsable_id')->constrained('users');
            $table->enum('moneda', ['PEN', 'USD', 'MIXTO']);
            $table->decimal('saldo_inicial', 12, 2)->default(0);
            $table->decimal('saldo_actual', 12, 2)->default(0);
            $table->date('fecha_apertura');
            $table->time('hora_apertura');
            $table->date('fecha_cierre')->nullable();
            $table->time('hora_cierre')->nullable();
            $table->enum('estado', ['ABIERTA', 'CERRADA', 'SUSPENDIDA']);
            $table->text('observaciones_apertura')->nullable();
            $table->text('observaciones_cierre')->nullable();
            $table->timestamps();
        });

        // 3. PRODUCTOS Y SERIES
        Schema::create('articulos', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 50)->unique();
            $table->string('codigo_barras', 50)->nullable();
            $table->string('nombre', 200);
            $table->text('descripcion')->nullable();
            $table->foreignId('categoria_id')->constrained('categorias');
            $table->foreignId('marca_id')->nullable()->constrained('marcas');
            $table->foreignId('unidad_medida_id')->constrained('unidades_medida');
            $table->decimal('precio_compra', 10, 2)->default(0);
            $table->decimal('precio_venta', 10, 2)->default(0);
            $table->decimal('stock_minimo', 10, 2)->default(0);
            $table->boolean('activo')->default(true);
            $table->boolean('es_servicio')->default(false);
            $table->boolean('es_medicamento')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('documentos_series', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sucursal_id')->constrained('sucursales');
            $table->enum('tipo_documento', ['FACTURA', 'BOLETA', 'NOTA_CREDITO', 'NOTA_DEBITO', 'GUIA_REMISION']);
            $table->string('serie', 4);
            $table->integer('correlativo_inicial')->default(1);
            $table->integer('correlativo_actual')->default(1);
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });

        // 4. HISTORIA CLÍNICA BÁSICA
        Schema::create('historias_clinicas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paciente_id')->constrained('personas');
            $table->string('numero_historia', 20)->unique();
            $table->text('antecedentes')->nullable();
            $table->text('alergias')->nullable();
            $table->text('medicamentos_actuales')->nullable();
            $table->json('signos_vitales')->nullable();
            $table->timestamps();
        });

        // 5. COTIZACIONES (Requerido para Ventas)
        Schema::create('cotizaciones', function (Blueprint $table) {
            $table->id();
            $table->string('numero_cotizacion', 20)->unique();
            $table->foreignId('cliente_id')->constrained('personas');
            $table->foreignId('paciente_id')->nullable()->constrained('personas');
            $table->foreignId('sucursal_id')->constrained('sucursales');
            $table->date('fecha_emision');
            $table->date('fecha_validez');
            $table->enum('estado', ['PENDIENTE', 'APROBADA', 'RECHAZADA', 'CONVERTIDA']);
            $table->decimal('subtotal', 12, 2);
            $table->decimal('igv', 12, 2);
            $table->decimal('total', 12, 2);
            $table->text('observaciones')->nullable();
            $table->foreignId('usuario_id')->constrained('users');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('cotizaciones');
        Schema::dropIfExists('historias_clinicas');
        Schema::dropIfExists('documentos_series');
        Schema::dropIfExists('articulos');
        Schema::dropIfExists('cajas');
        Schema::dropIfExists('cuentas_bancarias');
        Schema::dropIfExists('personas');
        Schema::dropIfExists('almacenes');
        Schema::dropIfExists('categorias');
        Schema::dropIfExists('tipos_cambio');
        Schema::dropIfExists('bancos');
        Schema::dropIfExists('especialidades');
        Schema::dropIfExists('marcas');
        Schema::dropIfExists('lineas');
        Schema::dropIfExists('unidades_medida');
        Schema::dropIfExists('sucursales');
    }
};