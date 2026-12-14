<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGuidePreferentialAttentionsTable extends Migration
{
    public function up()
    {
        Schema::create('guide_preferential_attentions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->boolean('pleno_acceso')->default(0)->nullable();
            $table->boolean('buen_trato')->default(0)->nullable();
            $table->boolean('debida_informacion')->default(0)->nullable();
            $table->boolean('agilidad_en_los_tramites')->default(0)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
