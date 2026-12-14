<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGuideWorkerRegistrationsTable extends Migration
{
    public function up()
    {
        Schema::create('guide_worker_registrations', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('ha_informado_conapdis')->nullable();
            $table->string('ultimo_periodo_inf')->nullable();
            $table->string('constancia_primer_sem')->nullable();
            $table->date('date_primer_sem')->nullable();
            $table->string('constancia_segundo_sem')->nullable();
            $table->date('date_segundo_sem')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
