<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('guide_observations', function (Blueprint $table) {
            $table->date('fecha_suspension')->nullable();
            $table->string('hora_suspension', 10)->nullable();
            $table->text('motivos_suspension')->nullable();
            $table->text('observaciones_suspension')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('guide_observations', function (Blueprint $table) {
            $table->dropColumn(['fecha_suspension', 'hora_suspension', 'motivos_suspension', 'observaciones_suspension']);
        });
    }
};
