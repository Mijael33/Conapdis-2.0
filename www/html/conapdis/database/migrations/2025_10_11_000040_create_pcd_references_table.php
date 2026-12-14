<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('pcd_references')) {
            Schema::create('pcd_references', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('pcd_cv_id');
                $table->string('name');
                $table->string('phone')->nullable();
                $table->string('relationship')->nullable();
                $table->string('email')->nullable();
                $table->timestamps();
                $table->softDeletes();

                $table->foreign('pcd_cv_id')->references('id')->on('pcd_cvs')->onDelete('cascade');
                $table->index('pcd_cv_id', 'pcd_references_cv_idx');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pcd_references');
    }
};
