<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateNotificacionSubsanarsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('Notificaciones_Subsanar', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('id_proyecto');
            $table->unsignedBigInteger('id_notificador');

            //dejo estas 2 fechas tentativas a ser utilizadas sino puedo utilizar solo created_at para saber cuando se creo e ignorar fecha_respuesta
            $table->timestamp('fecha_notificada')->nullable();
            $table->timestamp('fecha_respuesta')->nullable();


            $table->string('description')->nullable();
            $table->boolean('status')->default(1);

            $table->boolean('respondida')->default(0); //0 no ha sido respondida by usuario, 1 si respondio ya el usuario nuestra notificacion
            
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP on update CURRENT_TIMESTAMP'));

            $table->foreign('id_notificador')->references('id')->on('users')->onDelete('cascade');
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
        Schema::dropIfExists('Notificaciones_Subsanar');
    }
}
