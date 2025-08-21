<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateHistoricoCitasSecundariasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('historico_citas_secundarias', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('id_cita_secundaria');
            $table->unsignedBigInteger('id_proyecto');
            $table->timestamp('fecha_agendada')->nullable();
            $table->string('hora')->nullable();
            $table->string('description')->nullable();
            $table->boolean('status')->default(1);
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP on update CURRENT_TIMESTAMP'));
            $table->foreign('id_cita_secundaria')->references('id')->on('citas_secundarias')->onDelete('cascade');
            $table->foreign('id_proyecto')->references('id')->on('proyectos')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('historico_citas_secundarias');
    }
}
