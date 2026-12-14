<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('pcd_cvs')) {
            Schema::create('pcd_cvs', function (Blueprint $table) {
                $table->id();
                // Match personas_discapacidades.id which is INT signed in the legacy schema
                $table->integer('personas_discapacidad_id');
                $table->string('headline')->nullable();
                $table->text('about')->nullable();
                $table->text('skills_summary')->nullable();
                $table->timestamps();
                $table->softDeletes();

                $table->foreign('personas_discapacidad_id')
                    ->references('id')->on('personas_discapacidades')
                    ->onDelete('cascade');
                $table->index('personas_discapacidad_id', 'pcd_cvs_persona_idx');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pcd_cvs');
    }
};
