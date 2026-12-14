<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('pcd_languages')) {
            Schema::create('pcd_languages', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('pcd_cv_id');
                $table->string('name');
                $table->string('level')->nullable();
                $table->timestamps();
                $table->softDeletes();
                $table->foreign('pcd_cv_id')->references('id')->on('pcd_cvs')->onDelete('cascade');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pcd_languages');
    }
};
