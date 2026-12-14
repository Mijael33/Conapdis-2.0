<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('oferts_postulations')) {
            Schema::create('oferts_postulations', function (Blueprint $table) {
                $table->id();
                $table->integer('user_id');
                $table->foreign('user_id')->references('id')->on('fos_user')->onDelete('cascade');
                $table->foreignId('ofert_id')->constrained('oferts')->onDelete('cascade');
                $table->enum('status', ['pending', 'accepted', 'rejected'])->default('pending');
                $table->text('notes')->nullable();
                $table->timestamps();
                
                // Índices
                $table->unique(['user_id', 'ofert_id']);
                $table->index('status');
            });
        }
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('oferts_postulations');
    }
}; 