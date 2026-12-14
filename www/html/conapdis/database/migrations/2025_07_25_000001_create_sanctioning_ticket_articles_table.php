<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('sanctioning_ticket_articles')) {
            Schema::create('sanctioning_ticket_articles', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('sanctioning_ticket_id');
                $table->string('nombre_articulo');
                $table->decimal('monto', 15, 2)->default(0);
                $table->timestamps();

                $table->foreign('sanctioning_ticket_id')
                    ->references('id')
                    ->on('sanctioning_tickets')
                    ->onDelete('cascade');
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
        Schema::dropIfExists('sanctioning_ticket_articles');
    }
};
