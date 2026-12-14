<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGuideInspectionsTable extends Migration
{
    public function up()
    {
        Schema::create('guide_inspections', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('num_guia')->nullable();
            $table->date('date_inspection')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
