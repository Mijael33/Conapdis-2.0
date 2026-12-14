<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToInspeccionUnitsTable extends Migration
{
    public function up()
    {
        Schema::table('inspeccion_units', function (Blueprint $table) {
           /*  $table->unsignedBigInteger('country_id')->nullable();
            $table->foreign('country_id', 'country_fk_8000708')->references('id')->on('pais');
            $table->unsignedBigInteger('state_id')->nullable();
            $table->foreign('state_id', 'state_fk_8000709')->references('id')->on('estados');
            $table->unsignedBigInteger('municipality_id')->nullable();
            $table->foreign('municipality_id', 'municipality_fk_8000710')->references('id')->on('municipios'); */
           /*  $table->unsignedBigInteger('user_id')->nullable();
            $table->foreign('user_id', 'user_fk_8000711')->references('id')->on('users'); */
        });
    }
}
