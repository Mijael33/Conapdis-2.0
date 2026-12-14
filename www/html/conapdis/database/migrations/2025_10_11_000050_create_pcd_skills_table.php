<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('pcd_skills')) {
            Schema::create('pcd_skills', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('pcd_cv_id');
                $table->string('name');
                $table->unsignedTinyInteger('proficiency')->nullable(); // 1-5
                $table->timestamps();
                $table->softDeletes();

                $table->foreign('pcd_cv_id')->references('id')->on('pcd_cvs')->onDelete('cascade');
                $table->index('pcd_cv_id', 'pcd_skills_cv_idx');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pcd_skills');
    }
};
