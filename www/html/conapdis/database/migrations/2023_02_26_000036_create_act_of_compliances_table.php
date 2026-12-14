<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateActOfCompliancesTable extends Migration
{
    public function up()
    {
        Schema::create('act_of_compliances', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('num_acta')->nullable();
            $table->date('date')->nullable();
            $table->time('hour')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
