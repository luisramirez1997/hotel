<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AsignacionCita extends Model
{
    protected $table = "asignacion_citas";

    public function resolutor(){
        return $this->hasOne('App\User','id','id_resolutor');
    }


    



}
