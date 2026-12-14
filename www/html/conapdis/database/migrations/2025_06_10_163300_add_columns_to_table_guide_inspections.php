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
        Schema::table('guide_inspections', function (Blueprint $table) {
            $table->enum('type_inspection', ['inicial', 'reinspeccion'])->default('inicial');
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->enum('status', ['en_proceso', 'completada', 'remitido_consultoria'])->default('en_proceso');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('guide_inspections', function (Blueprint $table) {
            //
        });
    }
};
