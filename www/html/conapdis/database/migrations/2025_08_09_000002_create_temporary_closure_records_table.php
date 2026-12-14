<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTemporaryClosureRecordsTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('temporary_closure_records')) {
            Schema::create('temporary_closure_records', function (Blueprint $table) {
                $table->id();
                $table->integer('busine_id');
                $table->date('date');
                $table->string('correlative');
                $table->timestamps();

                $table->foreign('busine_id')->references('id')->on('empresas');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('temporary_closure_records');
    }
}
