<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('pcd_academic_records')) {
            Schema::create('pcd_academic_records', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('pcd_cv_id');
                $table->string('level');
                $table->string('institution')->nullable();
                $table->string('degree_title')->nullable();
                $table->date('start_date')->nullable();
                $table->date('end_date')->nullable();
                $table->boolean('in_progress')->default(false);
                $table->timestamps();
                $table->softDeletes();

                $table->foreign('pcd_cv_id')->references('id')->on('pcd_cvs')->onDelete('cascade');
                $table->index('pcd_cv_id', 'pcd_academic_cv_idx');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pcd_academic_records');
    }
};
