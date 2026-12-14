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
        /* Schema::table('ad_modulos', function (Blueprint $table) {
            $table->timestamps(); // Agrega los campos created_at y updated_at
            $table->softDeletes(); // Habilita la eliminación suave
        }); */
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasTable('ad_modules')) {
            Schema::table('ad_modules', function (Blueprint $table) {
                $table->dropSoftDeletes();
                $table->dropColumn('created_at');
                $table->dropColumn('updated_at');
            });
        }
    }
};
