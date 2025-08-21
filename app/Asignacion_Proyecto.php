<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Asignacion_Proyecto extends Model
{
    protected $table = "asignacion_proyectos";

    public function resolutor(){
        return $this->hasOne('App\User','id','id_resolutor');
    }

    public function calidad(){
        return $this->hasOne('App\User','id','id_calidad');
    }


}
