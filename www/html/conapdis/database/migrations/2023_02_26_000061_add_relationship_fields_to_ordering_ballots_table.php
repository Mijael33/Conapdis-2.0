<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToOrderingBallotsTable extends Migration
{
    public function up()
    {
        Schema::table('ordering_ballots', function (Blueprint $table) {
            $table->unsignedBigInteger('expedient_id')->nullable();
            $table->foreign('expedient_id', 'expedient_fk_8093349')->references('id')->on('expedients');
            $table->unsignedBigInteger('guide_id')->nullable();
            $table->foreign('guide_id', 'guide_fk_8093350')->references('id')->on('guide_inspections');
        });
    }
}
