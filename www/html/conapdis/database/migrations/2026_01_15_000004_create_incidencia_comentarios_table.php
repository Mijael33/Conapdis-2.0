<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('incidencia_comentarios', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('incidencia_id');
            $table->unsignedBigInteger('user_id');
            $table->text('mensaje');
            $table->boolean('es_interno')->default(false);
            $table->timestamps();

            $table->index(['incidencia_id']);

            $table->foreign('incidencia_id')->references('id')->on('incidencias')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('incidencia_comentarios');
    }
};
