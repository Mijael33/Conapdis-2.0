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
        Schema::create('assistance_animal', function (Blueprint $table) {
            $table->id(); // Esto crea un BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY llamado 'id'
            $table->string('nombre');
            $table->timestamps(); // created_at y updated_at
            $table->softDeletes(); // deleted_at (opcional)
        });
    }

    public function down()
    {
        Schema::dropIfExists('assistance_animal');
    }
};
