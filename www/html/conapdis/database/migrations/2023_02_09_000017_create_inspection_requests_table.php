<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInspectionRequestsTable extends Migration
{
    public function up()
    {
        Schema::create('inspection_requests', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('payroll_number')->nullable();
            $table->string('file_number')->nullable();
            $table->date('date')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
