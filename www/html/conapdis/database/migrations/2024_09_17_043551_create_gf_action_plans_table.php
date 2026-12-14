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
        Schema::create('gf_action_plans', function (Blueprint $table) {
            $table->id();
            $table->text('problem_situation')->nullable();
            $table->text('general_objective')->nullable();
            $table->text('specific_objectives')->nullable();
            $table->text('strategies_actions')->nullable();
            $table->text('actions_to_perform')->nullable();
            $table->text('target_behavior')->nullable();
            $table->text('observations')->nullable();
            $table->text('responsible')->nullable();
            $table->integer('user_id')->nullable();
            $table->foreign('user_id')->references('id')->on('fos_user')->onDelete('cascade');

            $table->bigInteger('gfam_pcd_advices_id')->unsigned()->nullable();
            $table->foreign('gfam_pcd_advices_id')->references('id')->on('gfam_pcd_advices')->onDelete('cascade');
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('gf_action_plans');
    }
};



