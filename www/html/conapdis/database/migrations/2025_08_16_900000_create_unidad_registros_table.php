<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('unidad_registros')) {
            Schema::create('unidad_registros', function (Blueprint $table) {
                $table->id();
                $table->string('nombre');
                $table->integer('estado_id');
                $table->integer('municipio_id');
                $table->integer('parroquia_id');
                $table->timestamps();

                $table->foreign('estado_id')->references('id')->on('estados');
                $table->foreign('municipio_id')->references('id')->on('municipios');
                $table->foreign('parroquia_id')->references('id')->on('parroquias');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('unidad_registros');
    }
};


