<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (Schema::hasTable('personas_discapacidad_documentos')) {
            Schema::create('personas_discapacidad_documentos', function (Blueprint $table) {
                $table->id();
                $table->unsignedInteger('personadiscapacidad_id');
                $table->string('tipo'); // cedula, clasificacion, medico
                $table->string('nombre');
                $table->string('ruta');
                $table->unsignedInteger('tamano')->nullable();
                $table->timestamps();

                $table->index(['personadiscapacidad_id','tipo'], 'pcd_docs_idx');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('personas_discapacidad_documentos');
    }
};


