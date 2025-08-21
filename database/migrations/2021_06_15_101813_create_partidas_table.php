<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePartidasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('partidas', function (Blueprint $table) {
            $table->bigIncrements('id');
                        
            $table->unsignedBigInteger('id_tramite')->nullable();
            $table->foreign('id_tramite')->references('id')->on('tramites')->onDelete('cascade');

            $table->unsignedBigInteger('id_cita')->nullable();
            $table->foreign('id_cita')->references('id')->on('citas')->onDelete('cascade');

            $table->string('tramite_referencia')->nullable();

            $table->string('nombre_segun_partida');
            $table->string('npartida');
            $table->string('libro');
            $table->string('folio');
            $table->string('anio');
            $table->string('description')->nullable();    
            $table->boolean('status')->default(1);

            $table->boolean('principal')->nullable();

            $table->unsignedBigInteger('last_modified')->nullable();
            $table->foreign('last_modified')->references('id')->on('users')->onDelete('cascade');

            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP on update CURRENT_TIMESTAMP'));
            
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('partidas');
    }
}
