<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notificacion_Subsanar extends Model
{
    protected $table = "Notificaciones_Subsanar";
    
    public function created_by(){
        return $this->hasOne('App\User','id','id_notificador');
    }
}
