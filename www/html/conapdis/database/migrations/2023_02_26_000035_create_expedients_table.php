<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateExpedientsTable extends Migration
{
    public function up()
    {
        Schema::create('expedients', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('num_expedient')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
