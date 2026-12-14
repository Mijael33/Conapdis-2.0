<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToExpedientsTable extends Migration
{
    public function up()
    {
        Schema::table('expedients', function (Blueprint $table) {
            $table->unsignedBigInteger('busine_id')->nullable();
            $table->foreign('busine_id', 'busine_fk_8093162')->references('id')->on('empresas');
            $table->unsignedBigInteger('state_id')->nullable();
            $table->foreign('state_id', 'state_fk_8093163')->references('id')->on('estados');
        });
    }
}
