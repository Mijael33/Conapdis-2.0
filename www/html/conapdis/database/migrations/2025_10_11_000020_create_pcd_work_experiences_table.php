<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('pcd_work_experiences')) {
            Schema::create('pcd_work_experiences', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('pcd_cv_id');
                $table->string('company');
                $table->string('position');
                $table->text('description')->nullable();
                $table->date('start_date')->nullable();
                $table->date('end_date')->nullable();
                $table->boolean('current')->default(false);
                $table->timestamps();
                $table->softDeletes();

                $table->foreign('pcd_cv_id')->references('id')->on('pcd_cvs')->onDelete('cascade');
                $table->index('pcd_cv_id', 'pcd_work_cv_idx');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pcd_work_experiences');
    }
};
