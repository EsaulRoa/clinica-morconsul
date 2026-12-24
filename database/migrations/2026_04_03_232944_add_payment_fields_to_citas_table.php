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
        Schema::table('citas', function (Blueprint $table) {
            $table->string('payment_id')->nullable()->after('estado');
            $table->string('payment_status')->default('PENDIENTE_PAGO')->after('payment_id');
            $table->decimal('monto_total', 10, 2)->nullable()->after('payment_status');
        });
    }

    public function down(): void
    {
        Schema::table('citas', function (Blueprint $table) {
            $table->dropColumn(['payment_id', 'payment_status', 'monto_total']);
        });
    }
};
