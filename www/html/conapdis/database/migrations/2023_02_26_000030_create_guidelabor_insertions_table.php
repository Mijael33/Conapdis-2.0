<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGuidelaborInsertionsTable extends Migration
{
    public function up()
    {
        Schema::create('guidelabor_insertions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('ejecutivos')->nullable();
            $table->integer('empleados')->nullable();
            $table->string('obreros')->nullable();
            $table->string('total_nomina')->nullable();
            $table->string('de_20_a_39')->nullable();
            $table->string('de_40_a_59')->nullable();
            $table->string('de_60_a_79')->nullable();
            $table->string('de_80_a_99')->nullable();
            $table->string('de_100_a_119')->nullable();
            $table->string('supera_num_119')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
