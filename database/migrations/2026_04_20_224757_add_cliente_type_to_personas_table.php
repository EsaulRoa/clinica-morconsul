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
        // En MySQL, para modificar un ENUM debemos usar un statement crudo
        DB::statement("ALTER TABLE personas MODIFY COLUMN tipo ENUM('PACIENTE', 'PROVEEDOR', 'EMPLEADO', 'MEDICO', 'USUARIO', 'CLIENTE') NOT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE personas MODIFY COLUMN tipo ENUM('PACIENTE', 'PROVEEDOR', 'EMPLEADO', 'MEDICO', 'USUARIO') NOT NULL");
    }
};
