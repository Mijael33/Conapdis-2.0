<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('pcd_courses')) {
            Schema::create('pcd_courses', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('pcd_cv_id');
                $table->string('name');
                $table->string('institution')->nullable();
                $table->string('duration')->nullable();
                $table->boolean('has_certificate')->default(false);
                $table->string('certificate_url')->nullable();
                $table->timestamps();
                $table->softDeletes();

                $table->foreign('pcd_cv_id')->references('id')->on('pcd_cvs')->onDelete('cascade');
                $table->index('pcd_cv_id', 'pcd_courses_cv_idx');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pcd_courses');
    }
};
