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
        if (!Schema::hasTable('coordination_workshops')) {
            Schema::create('coordination_workshops', function (Blueprint $table) {
                $table->id();
                $table->text('description')->nullable();
                $table->integer('hours')->nullable();
                $table->unsignedBigInteger('coordination_module_id')->nullable();
                $table->foreign('coordination_module_id')->references('id')->on('coordination_modules')->onDelete('set null');
                $table->timestamps();
                $table->softDeletes();
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('coordination_workshops');
    }
};
