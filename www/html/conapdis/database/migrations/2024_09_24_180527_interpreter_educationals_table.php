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

        Schema::create('level_instructions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');            
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('gs_interpreter_educationals', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('gs_interpreter_id');
            $table->unsignedBigInteger('level_instruction_id');
            $table->string('degree_obtained')->nullable();
            $table->string('name_institution')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('gs_interpreter_id')->references('id')->on('gs_interpreters')->onDelete('cascade');
            $table->foreign('level_instruction_id')->references('id')->on('level_instructions');
        });

        Schema::create('gs_interpreter_courses', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('gs_interpreter_id');
            $table->string('name')->nullable();
            $table->string('place')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('gs_interpreter_id')->references('id')->on('gs_interpreters')->onDelete('cascade');
        });

        Schema::create('gs_interpreter_performances', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('gs_interpreter_id');
            $table->boolean('have_been_certified');
            $table->enum('level_reached', ['consolidado', 'iniciado', 'avanzado','intermedio','guia_interprete','traductor']);
            
            $table->string('organization_awarded_certificate')->comment('organización_que_obtuvo_certificado')->nullable();
            $table->string('number_certificate')->nullable();
            $table->date('issue_date')->nullable();
            $table->enum('trades_performed', ['usuario', 'Interprete', 'traductor','guia_interprete','guia_vidente'])->comment('oficios_realizados');
            $table->boolean('vocational_training')->comment('capacitación_vocacional');
            $table->string('alphabetic_systems')->nullable();
            $table->string('no_alphabetic_systems')->nullable();
            $table->string('oral_language_systems')->nullable();
            $table->enum('contexts_played', ['educativo', 'judicial', 'salud','comunicacion_social','cultural','religioso','deportivo','comunitario'])->comment('contexto desempeñado')->nullable();

            $table->string('experience_time')->comment('tiempo_de_experiencia')->nullable();
            $table->string('how_learn')->comment('como aprendio')->nullable();
            $table->boolean('other_language')->comment('otro_idioma')->nullable();
            $table->string('which_language')->nullable()->comment('que idioma')->nullable();

            $table->boolean('sign_language_other_country')->comment('lenguaje_de_señas_otro_país')->nullable();
            $table->string('which_language_sign')->nullable()->comment('qué_idioma_de_señas')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('gs_interpreter_id')->references('id')->on('gs_interpreters')->onDelete('cascade');
        });

        Schema::create('gs_interpreter_employments', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('gs_interpreter_id');
            $table->enum('status', ['activo', 'inactivo'])->nullable();
            $table->enum('work_situation', ['formal', 'informal'])->nullable();
            $table->enum('institution', ['publica', 'privada','mixta','a_destajo'])->nullable();

            $table->enum('is_working_interpreter', ['usuario_lsv', 'interprete_lsv','guia_interprete','guia_vidente','traductor','no_aplica']);
            $table->string('institution_work')->nullable();
            $table->enum('contexts_performed', ['educativo', 'judicial','salud','comunicacion_social','cultural','religioso','deportivo','comunitario'])->nullable();
            $table->string('canal_tv')->nullable();
            $table->string('position_held')->nullable();
            $table->string('time_service')->nullable();
            $table->boolean('has_functions_interpreter');
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('gs_interpreter_id')->references('id')->on('gs_interpreters')->onDelete('cascade');
        });

        Schema::create('gs_community_participations', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('gs_interpreter_id');
            $table->boolean('participate_deaf_communities')->comment('participa en una comunidad de sordos?');
            $table->text('which_community')->nullable()->comment('cual comunidad')->nullable();
            $table->enum('time_spent', ['horas', 'diario','semanal','quincenal','mensual','anual','otros']);
            $table->boolean('participate_organization_federation')->comment('participa en alguna federacion o organizacion para sordos...');
            $table->string('name_institution')->nullable();

            $table->boolean('community_member_learning')->comment('miembro de una comunidad de aprendizaje de intepretes, tradutores etc');
            $table->string('name_community')->nullable();
            $table->string('name_university')->nullable();

            $table->boolean('association_member')->comment('Es usted miembro de alguna asociación, organización, federación o movimiento de Intérpretes');
            $table->string('name_association')->nullable();

            $table->boolean('volunteering');
            $table->string('time_volunteer')->nullable();
            $table->string('days_volunteer')->nullable();
            
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('gs_interpreter_id')->references('id')->on('gs_interpreters')->onDelete('cascade');
        });
        
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('level_instructions');
        Schema::dropIfExists('gs_interpreter_educationals');
        Schema::dropIfExists('gs_interpreter_courses');
        Schema::dropIfExists('gs_interpreter_performances');
        Schema::dropIfExists('gs_interpreter_employments');
        Schema::dropIfExists('gs_community_participations');
    }
};
