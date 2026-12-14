<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('guide_accessibility_reqs', function (Blueprint $table) {
            $table->unsignedBigInteger('guide_inspection_id')->nullable();
            $table->foreign('guide_inspection_id', 'guide_inspection_fk_8090191')->references('id')->on('guide_inspections');
        });
    }
};
