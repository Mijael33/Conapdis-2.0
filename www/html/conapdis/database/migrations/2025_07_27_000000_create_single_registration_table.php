<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSingleRegistrationTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('single_registration')) {
            Schema::create('single_registration', function (Blueprint $table) {
                $table->id();
                $table->integer('busine_id');
                $table->string('company_name');
                $table->string('rif');
                $table->enum('status', ['paid', 'pending'])->default('pending');
                $table->decimal('total_amount', 12, 2);
                $table->timestamps();
                $table->softDeletes();
                $table->foreign('busine_id')->references('id')->on('empresas')->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('single_registration');
    }
}
