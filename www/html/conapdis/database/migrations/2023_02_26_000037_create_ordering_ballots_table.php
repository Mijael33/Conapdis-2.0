<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrderingBallotsTable extends Migration
{
    public function up()
    {
        Schema::create('ordering_ballots', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('num_boleta')->nullable();
            $table->time('hour')->nullable();
            $table->date('date')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
