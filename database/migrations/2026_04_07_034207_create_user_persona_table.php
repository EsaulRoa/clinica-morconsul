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
        Schema::create('user_persona', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('persona_id')->constrained('personas')->onDelete('cascade');
            $table->string('rol')->default('DEPENDIENTE'); // TITULAR, DEPENDIENTE
            $table->timestamps();
            
            // Un usuario solo puede tener una vez vinculada a la misma persona
            $table->unique(['user_id', 'persona_id']);
        });

        // Migración de datos existentes: Vincular los usuarios actuales con su persona_id en la nueva tabla
        $usersWithPersona = \App\Models\User::whereNotNull('persona_id')->get();
        foreach ($usersWithPersona as $user) {
            \Illuminate\Support\Facades\DB::table('user_persona')->insert([
                'user_id' => $user->id,
                'persona_id' => $user->persona_id,
                'rol' => 'TITULAR',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_persona');
    }
};
