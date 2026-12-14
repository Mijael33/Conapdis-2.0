<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('oferts', function (Blueprint $table) {
            // Agregar el campo quantity_vacante_tem
            $table->integer('quantity_vacante_tem')->after('quantity');
            
            // Cambiar el tipo de fecha a date
            $table->date('fecha')->change();
            
            // Cambiar los tipos de benefits, requirements y description a longtext
            $table->longText('benefits')->change();
            $table->longText('requirements')->change();
            $table->longText('description')->change();
        });
        
        // Modificar el campo status a ENUM usando SQL directo
        DB::statement("ALTER TABLE oferts MODIFY COLUMN status ENUM('activa', 'inactiva')");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('oferts', function (Blueprint $table) {
            // Revertir los cambios
            $table->dropColumn('quantity_vacante_tem');
            
            // Revertir el tipo de fecha
            $table->string('fecha')->change();
            
            // Revertir los tipos de benefits, requirements y description
            $table->string('benefits')->change();
            $table->string('requirements')->change();
            $table->string('description')->change();
        });
        
        // Revertir el campo status a string usando SQL directo
        DB::statement("ALTER TABLE oferts MODIFY COLUMN status VARCHAR(255)");
    }
};
