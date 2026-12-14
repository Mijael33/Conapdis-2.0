<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToUsersTable extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
           /*  $table->unsignedBigInteger('country_id')->nullable();
            $table->foreign('country_id', 'country_fk_8000666')->references('id')->on('pais');
            $table->unsignedBigInteger('state_id')->nullable();
            $table->foreign('state_id', 'state_fk_8000667')->references('id')->on('estados');
            $table->unsignedBigInteger('municipality_id')->nullable();
            $table->foreign('municipality_id', 'municipality_fk_8000668')->references('id')->on('municipios');
            $table->unsignedBigInteger('position_id')->nullable();
            $table->foreign('position_id', 'position_fk_8000669')->references('id')->on('cargos');
            $table->unsignedBigInteger('parishe_id')->nullable();
            $table->foreign('parishe_id', 'parishe_fk_8000676')->references('id')->on('parroquias'); */
        });
    }
}
