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
$fkExists = DB::select("
    SELECT CONSTRAINT_NAME
    FROM information_schema.TABLE_CONSTRAINTS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'localizacion'
      AND CONSTRAINT_NAME = 'FK_5512F0615AF98E29'
      AND CONSTRAINT_TYPE = 'FOREIGN KEY'
");
if (!empty($fkExists)) {
    DB::statement('ALTER TABLE `localizacion` DROP FOREIGN KEY `FK_5512F0615AF98E29`;');
}
        DB::statement('ALTER TABLE sexos
            CHANGE COLUMN id id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT FIRST');
        DB::statement('ALTER TABLE `sexos`
            CHANGE COLUMN `created_at` `created_at` TIMESTAMP NULL DEFAULT NULL AFTER `created_by`,
            CHANGE COLUMN `updated_at` `updated_at` TIMESTAMP NULL DEFAULT NULL AFTER `updated_by`,
            ADD COLUMN `deleted_at` TIMESTAMP NULL DEFAULT NULL AFTER `updated_at`;');
        DB::statement('ALTER TABLE `grados_discapacidades`
            CHANGE COLUMN `id` `id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT FIRST,
            ADD COLUMN `deleted_at` TIMESTAMP NULL DEFAULT NULL AFTER `updated_at`;');
        DB::statement('ALTER TABLE tipos_discapacidades
            CHANGE COLUMN id id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT FIRST');

        DB::statement('ALTER TABLE tipos_discapacidad_general
            CHANGE COLUMN id id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT FIRST');

        DB::statement('ALTER TABLE fos_user
            CHANGE COLUMN id id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT FIRST');


        Schema::create('gfam_attendances', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->date('birthdate');
            $table->integer('age_for_attention');
            $table->integer('identity_card');
            $table->tinyInteger('have_a_disability');
            $table->string('relatioship')->nullable();
            $table->string('addres')->nullable();
            $table->string('geographic_location')->nullable();
            $table->string('date_of_request');
            $table->string('phone_number');
            $table->string('email');
            $table->string('referred_by');
            $table->tinyInteger('is_family');
            $table->string('indicate');
            $table->string('require_interpreter');
            $table->unsignedBigInteger('sexo_id');
            $table->foreign('sexo_id')->references('id')->on('sexos');
            $table->unsignedBigInteger('grado_discapacidad_id');
            $table->foreign('grado_discapacidad_id')->references('id')->on('grados_discapacidades');

            $table->unsignedBigInteger('tipo_discapacidad_general_id');
            $table->foreign('tipo_discapacidad_general_id')->references('id')->on('tipos_discapacidad_general');

            $table->integer('estado_id');
            $table->foreign('estado_id')->references('id')->on('estados');
            $table->integer('municipio_id');
            $table->foreign('municipio_id')->references('id')->on('municipios');
            $table->integer('parroquia_id');
            $table->foreign('parroquia_id')->references('id')->on('parroquias');
            $table->enum('status', ['abierto', 'cerrado', 'abordado', 'activo', 'inactivo'])->default('abierto')->comment('Estado del registro: abierto, cerrado, abordado, activo o inactivo');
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
        Schema::dropIfExists('gfam_attendances');
    }
};
