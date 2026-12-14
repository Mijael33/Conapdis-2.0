<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        if (!Schema::hasTable('certificados_reenvios')) {
            Schema::create('certificados_reenvios', function (Blueprint $table) {
                $table->id();
                $table->string('numero_certificado');
                $table->string('correo')->nullable();
                $table->timestamps();
                $table->index(['numero_certificado', 'correo']);
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('certificados_reenvios');
    }
};
