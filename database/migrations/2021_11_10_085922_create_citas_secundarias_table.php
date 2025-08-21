<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCitasSecundariasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('citas_secundarias', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('numero_referencia')->unique()->nullable();  
            
            $table->unsignedBigInteger('id_tipocita'); // para subsanar o retiro
            $table->unsignedBigInteger('id_estado');
            $table->unsignedBigInteger('id_ingresadaby');
            $table->unsignedBigInteger('id_proyecto');

            $table->boolean('status')->default(0); //este se ocupa para ver si ya esta finalizada 1 o sin finalizar 0 PERO TENGO TAMBIEN UN ID ESTADO HISTORICO
            $table->boolean('notificacion')->default(0);


            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP on update CURRENT_TIMESTAMP'));

            $table->foreign('id_estado')->references('id')->on('estados');
            $table->foreign('id_ingresadaby')->references('id')->on('users');
            $table->foreign('id_tipocita')->references('id')->on('tipo_citas');
            $table->foreign('id_proyecto')->references('id')->on('proyectos');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('citas_secundarias');
    }
}
