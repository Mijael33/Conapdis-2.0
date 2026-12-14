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
        Schema::create('gform_attendance_certificate', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('gform_attendance_id');
            $table->foreign('gform_attendance_id')->references('id')->on('gform_attendances');
            $table->integer('correlative');
            $table->string('certificate_number');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('gform_attendance_certificate');
    }
};
