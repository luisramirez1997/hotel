<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Observaciones extends Model
{
    
    protected $table = "observaciones";

    public function user(){
        return $this->hasOne('App\User','id','id_user');
    }

}
