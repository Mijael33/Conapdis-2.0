<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToInspectionRequestsTable extends Migration
{
    public function up()
    {
        Schema::table('inspection_requests', function (Blueprint $table) {
           /*  $table->unsignedBigInteger('country_id')->nullable();
            $table->foreign('country_id', 'country_fk_8000760')->references('id')->on('pais');
            $table->unsignedBigInteger('state_id')->nullable();
            $table->foreign('state_id', 'state_fk_8000761')->references('id')->on('estados');
            $table->unsignedBigInteger('municipality_id')->nullable();
            $table->foreign('municipality_id', 'municipality_fk_8000762')->references('id')->on('municipios');
            $table->unsignedBigInteger('parishe_id')->nullable();
            $table->foreign('parishe_id', 'parishe_fk_8000763')->references('id')->on('parroquias');
            $table->unsignedBigInteger('inspection_unit_id')->nullable();
            $table->foreign('inspection_unit_id', 'inspection_unit_fk_8000764')->references('id')->on('inspeccion_units'); */
            $table->unsignedBigInteger('bussine_id')->nullable();
            $table->foreign('bussine_id', 'bussine_fk_8000952')->references('id')->on('busines');
        });
    }
}
