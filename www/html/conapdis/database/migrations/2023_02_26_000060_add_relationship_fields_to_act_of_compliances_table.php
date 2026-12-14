<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToActOfCompliancesTable extends Migration
{
    public function up()
    {
        Schema::table('act_of_compliances', function (Blueprint $table) {
            $table->unsignedBigInteger('expedient_id')->nullable();
            $table->foreign('expedient_id', 'expedient_fk_8093291')->references('id')->on('expedients');
            $table->unsignedBigInteger('guide_id')->nullable();
            $table->foreign('guide_id', 'guide_fk_8093354')->references('id')->on('guide_inspections');
        });

        Schema::table('guide_inspections', function (Blueprint $table) {
            $table->unsignedBigInteger('expedient_id')->nullable();
            $table->foreign('expedient_id', 'expedient_fk_335569871100')->references('id')->on('guide_inspections');
        });
    }
}
