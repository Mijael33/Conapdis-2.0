<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToGuidelaborInsertionsTable extends Migration
{
    public function up()
    {
        Schema::table('guidelabor_insertions', function (Blueprint $table) {
            $table->unsignedBigInteger('guide_inspection_id')->nullable();
            $table->foreign('guide_inspection_id', 'guide_inspection_fk_8090190')->references('id')->on('guide_inspections');
        });
    }
}
