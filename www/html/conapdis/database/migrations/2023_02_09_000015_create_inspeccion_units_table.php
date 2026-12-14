<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInspeccionUnitsTable extends Migration
{
    public function up()
    {
        Schema::create('inspeccion_units', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name')->nullable();
            $table->string('providence_administrative')->nullable();
            $table->string('providence_date')->nullable();
            $table->string('coordinator_name')->nullable();
            $table->string('type_unit')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
