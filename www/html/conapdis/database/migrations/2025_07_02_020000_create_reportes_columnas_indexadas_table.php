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
        if (!Schema::hasTable('reportes_columnas_indexadas')) {
            Schema::create('reportes_columnas_indexadas', function (Blueprint $table) {
                $table->id();
                $table->foreignId('report_id')->constrained('reports')->onDelete('cascade');
                $table->string('columna');
                $table->string('alias')->nullable();
                $table->string('tipo_dato', 50)->nullable();
                $table->boolean('es_filtro_rapido')->default(false);
                $table->integer('created_by')->nullable();
                $table->foreign('created_by')->references('id')->on('fos_user');
                $table->integer('updated_by')->nullable();
                $table->foreign('updated_by')->references('id')->on('fos_user');
                $table->timestamps();
                $table->softDeletes();
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('reportes_columnas_indexadas');
    }
};
