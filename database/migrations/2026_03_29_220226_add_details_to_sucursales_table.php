<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sucursales', function (Blueprint $blueprint) {
            $blueprint->string('imagen_url')->nullable()->after('email');
            $blueprint->string('horario')->nullable()->after('imagen_url');
        });
    }

    public function down(): void
    {
        Schema::table('sucursales', function (Blueprint $blueprint) {
            $blueprint->dropColumn(['imagen_url', 'horario']);
        });
    }
};
