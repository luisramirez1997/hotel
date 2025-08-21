<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateProyectosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('proyectos', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');     //el campo name es la referencia de los proyectos
            $table->string('referencia')->nullable();     //el campo name es la referencia de los proyectos

            $table->unsignedBigInteger('id_servicio'); //agregue el tipo de urgencia y por defecto 1= regular
            $table->foreign('id_servicio')->references('id')->on('servicios');
            
            $table->unsignedBigInteger('id_tipourgencia')->default(1); //agregue el tipo de urgencia y por defecto 1= regular
            $table->foreign('id_tipourgencia')->references('id')->on('tipo_urgencias');

            $table->string('description')->nullable();  
            $table->unsignedBigInteger('id_created_by');
            $table->unsignedBigInteger('id_cita');
            $table->foreign('id_cita')->references('id')->on('citas')->onDelete('cascade');
            $table->foreign('id_created_by')->references('id')->on('users');
            $table->timestamp('fecha_inicio');
            $table->boolean('status')->default(1);
            $table->boolean('validacion')->nullable(); 
            $table->boolean('firma')->nullable(); 
            $table->boolean('tipo_modelo')->nullable(); 
            $table->boolean('pgr')->default(0);
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP on update CURRENT_TIMESTAMP'));
            
            // $table->unsignedBigInteger('id_proyecto');
            // $table->foreign('id_proyecto')->references('id')->on('proyectos');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('proyectos');
    }
}
