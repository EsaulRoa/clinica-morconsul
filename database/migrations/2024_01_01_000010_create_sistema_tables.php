<?php
// database/migrations/2024_01_01_000010_create_sistema_tables.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // ROLES Y PERMISOS
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100);
            $table->string('slug', 100)->unique();
            $table->text('descripcion')->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });

        Schema::create('permisos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100);
            $table->string('slug', 100)->unique();
            $table->string('modulo', 50);
            $table->text('descripcion')->nullable();
            $table->timestamps();
        });

        Schema::create('role_permiso', function (Blueprint $table) {
            $table->id();
            $table->foreignId('role_id')->constrained('roles')->onDelete('cascade');
            $table->foreignId('permiso_id')->constrained('permisos')->onDelete('cascade');
            $table->timestamps();
        });

        Schema::create('user_role', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('role_id')->constrained('roles')->onDelete('cascade');
            $table->foreignId('sucursal_id')->nullable()->constrained('sucursales');
            $table->timestamps();
        });

        // AUDITORÍA
        Schema::create('auditorias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users');
            $table->string('evento', 100);
            $table->string('tabla', 100);
            $table->json('valores_viejos')->nullable();
            $table->json('valores_nuevos')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->string('url')->nullable();
            $table->timestamps();
        });

        // NOTIFICACIONES
        Schema::create('notificaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->string('titulo', 200);
            $table->text('mensaje');
            $table->enum('tipo', ['INFO', 'SUCCESS', 'WARNING', 'ERROR']);
            $table->boolean('leida')->default(false);
            $table->json('data')->nullable();
            $table->timestamps();
        });

        // PARÁMETROS DEL SISTEMA
        Schema::create('parametros_sistema', function (Blueprint $table) {
            $table->id();
            $table->string('grupo', 50);
            $table->string('clave', 100);
            $table->text('valor');
            $table->text('descripcion')->nullable();
            $table->boolean('editable')->default(true);
            $table->timestamps();
            $table->unique(['grupo', 'clave']);
        });
    }
};