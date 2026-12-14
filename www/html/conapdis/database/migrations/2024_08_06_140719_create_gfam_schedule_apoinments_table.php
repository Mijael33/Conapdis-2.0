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
        Schema::create('gfam_schedule_apoinments', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('hour');
            $table->string('type_appoinment');
            $table->unsignedBigInteger('gfam_attendance_id');
            $table->foreign('gfam_attendance_id')->references('id')->on('gfam_attendances');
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
        Schema::dropIfExists('gfam_schedule_apoinments');
    }
};
