<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCitasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('citas', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('numero_referencia')->unique()->nullable();  
            
            $table->unsignedBigInteger('id_tipocita');
            $table->string('id_tipourgencia')->default(1);
            $table->unsignedBigInteger('id_estado');
            $table->unsignedBigInteger('id_ingresadaby');
            $table->string('nombre_notario');  
            $table->string('nombre_interesado');  
            $table->string('description')->nullable();   
            $table->string('correo_user');  
            $table->string('telefono');     
            $table->boolean('pagada')->default(0);
            $table->boolean('status')->default(1);
            $table->boolean('notificacion')->default(0);
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP on update CURRENT_TIMESTAMP'));

            $table->foreign('id_ingresadaby')->references('id')->on('users');
            $table->foreign('id_tipocita')->references('id')->on('tipo_citas');
            // $table->foreign('id_tipourgencia')->references('id')->on('tipo_urgencias');
            $table->foreign('id_estado')->references('id')->on('estados');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('citas');
    }
}
