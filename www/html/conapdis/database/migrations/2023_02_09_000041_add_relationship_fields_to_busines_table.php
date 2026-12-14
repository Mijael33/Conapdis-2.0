<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToBusinesTable extends Migration
{
    public function up()
    {
        Schema::table('busines', function (Blueprint $table) {
            $table->unsignedBigInteger('user_type_id')->nullable();
            $table->foreign('user_type_id', 'user_type_fk_8000821')->references('id')->on('user_types');
            $table->unsignedBigInteger('company_types_id')->nullable();
            /* $table->foreign('company_types_id', 'company_types_fk_8000822')->references('id')->on('tipos_empresas');
            $table->unsignedBigInteger('economic_activity_id')->nullable();
            $table->foreign('economic_activity_id', 'economic_activity_fk_8000823')->references('id')->on('actividades_economicas');
            $table->unsignedBigInteger('economic_sectors_id')->nullable();
            $table->foreign('economic_sectors_id', 'economic_sectors_fk_8000824')->references('id')->on('tipos_sector_empresa');
            $table->unsignedBigInteger('state_id')->nullable();
            $table->foreign('state_id', 'state_fk_8000825')->references('id')->on('estados');
            $table->unsignedBigInteger('country_id')->nullable();
            $table->foreign('country_id', 'country_fk_8000826')->references('id')->on('pais');
            $table->unsignedBigInteger('municipality_id')->nullable();
            $table->foreign('municipality_id', 'municipality_fk_8000827')->references('id')->on('municipios');
            $table->unsignedBigInteger('parishe_id')->nullable();
            $table->foreign('parishe_id', 'parishe_fk_8000828')->references('id')->on('parroquias'); */
        });
    }
}
