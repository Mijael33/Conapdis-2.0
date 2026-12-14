<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToGuideInspectionsTable extends Migration
{
    public function up()
    {
        Schema::table('guide_inspections', function (Blueprint $table) {
            $table->unsignedBigInteger('inspection_unit_id')->nullable();
            $table->foreign('inspection_unit_id', 'inspection_unit_fk_8090138')->references('id')->on('inspeccion_units');
            $table->unsignedBigInteger('inspection_request_id')->nullable();
            $table->foreign('inspection_request_id', 'inspection_request_fk_8090139')->references('id')->on('inspection_requests');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->foreign('user_id', 'user_id_fk_8090140')->references('id')->on('users');
            $table->unsignedBigInteger('busine_id')->nullable();
            $table->foreign('busine_id', 'busine_fk_8090141')->references('id')->on('busines');
        });
    }
}
