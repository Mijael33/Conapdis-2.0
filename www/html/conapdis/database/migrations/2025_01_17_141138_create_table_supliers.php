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
        Schema::create('supliers', function (Blueprint $table) {
            $table->id();
            $table->string('type_rif');
            $table->string('rif');
            $table->string('name');
            $table->string('phone');
            $table->string('email');
            $table->string('social_networks')->nullable();
            $table->integer('state_id')->nullable();
            $table->foreign('state_id')->references('id')->on('estados');
            $table->integer('municipality_id')->nullable();
            $table->foreign('municipality_id')->references('id')->on('municipios');
            $table->integer('parishe_id')->nullable();
            $table->foreign('parishe_id')->references('id')->on('parroquias');
            $table->unsignedBigInteger('tipo_discapacidad_general_id');
            $table->foreign('tipo_discapacidad_general_id')->references('id')->on('tipos_discapacidad_general');
            $table->text('address')->nullable();
            $table->string('goods_supplier')->nullable()->comment('es proveedor de bienes');
            $table->string('goods_supplier_type')->nullable();
            $table->string('services_supplier')->nullable()->comment('es proveedor de servicios');
            $table->string('services_supplier_type')->nullable();   
            $table->string('available_physical_space')->nullable()->comment('tiene espacio fisico disponible');
            $table->integer('state_id_physical_space')->nullable();
            $table->integer('municipality_id_physical_space')->nullable();
            $table->integer('parishe_id_physical_space')->nullable();
            $table->text('address_physical_space')->nullable();
            $table->string('type_disability_service')->nullable();
            $table->string('has_staff')->nullable()->comment('tiene personal a su cargo');
            $table->string('staff_quantity')->nullable();
            $table->string('has_equipment_multidisciplinary')->nullable()->comment('tiene equipo multidisciplinario');
            $table->string('services_offer')->nullable()->comment('cuales servicios ofrece');
            $table->string('requires_proof_registration')->nullable()->comment('requiere constancia de registro');
            $table->string('payment_voucher')->nullable()->comment('guardar vauvher de pago');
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
        Schema::dropIfExists('supliers');
    }
};
