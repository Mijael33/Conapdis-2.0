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
        Schema::create('menu_items', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Título del ítem de menú
            $table->string('url')->nullable(); // Enlace del ítem
            $table->string('icon')->nullable(); // Ícono del ítem (opcional)
            $table->integer('order')->default(0); // Orden del ítem
            $table->boolean('active')->default(true); // Si el ítem está activo
            $table->string('permissions')->nullable(); // Permiso necesario para ver el ítem (opcional)
            $table->string('roles')->nullable();
            $table->foreignId('parent_id')->nullable()->constrained('menu_items')->onDelete('cascade'); // Relación jerárquica
            $table->foreignId('menu_id')->constrained('menus')->onDelete('cascade'); // Relación con el menú
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('menu_items');
    }
};
