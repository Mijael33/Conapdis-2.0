<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
         Schema::create('reports', function (Blueprint $table) {
            $table->id(); 
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('main_table');
            
            $table->json('selected_columns')->nullable();  // JSON con columnas seleccionadas
            $table->json('joins')->nullable();             // JSON con joins definidos
            $table->json('default_filters')->nullable();   // JSON con filtros dinámicos
            $table->json('default_sort_by')->nullable();   // JSON con criterios de orden
            
            $table->foreignId('modulo_id')->constrained('modulos'); // Gerencia o módulo relacionado
            $table->boolean('is_active')->default(true);

            $table->integer('created_by')->nullable();
            $table->foreign('created_by')->references('id')->on('fos_user');
            $table->integer('updated_by')->nullable();
            $table->foreign('updated_by')->references('id')->on('fos_user');
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
