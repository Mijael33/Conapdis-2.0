<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (Schema::hasTable('personadiscapacidad_asistencia_animales')) {
            Schema::create('personadiscapacidad_asistencia_animales', function (Blueprint $table) {
                $table->id();
                $table->unsignedInteger('personadiscapacidadId');
                $table->unsignedInteger('assistance_animal_id');
                $table->timestamps();

                $table->index('personadiscapacidadId', 'pcd_asst_animals_pcd_idx');
                $table->index('assistance_animal_id', 'pcd_asst_animals_animal_idx');

                $table->unique(['personadiscapacidadId', 'assistance_animal_id'], 'pcd_animal_unique');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('personadiscapacidad_asistencia_animales');
    }
};


