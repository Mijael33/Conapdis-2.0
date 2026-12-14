<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddImageToGsInterpretersTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('gs_interpreters')) {
            Schema::table('gs_interpreters', function (Blueprint $table) {
                $table->string('image')->nullable()->after('date_of_birth'); // Reemplaza 'algún_campo_existente' con el nombre del campo después del cual quieres agregar 'image'
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('gs_interpreters')) {
            Schema::table('gs_interpreters', function (Blueprint $table) {
                $table->dropColumn('image');
            });
        }
    }
}
