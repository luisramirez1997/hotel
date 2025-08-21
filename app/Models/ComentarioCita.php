<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ComentarioCita extends Model
{
    protected $table = "comentarios_citas";

    public function user(){
        return $this->hasOne('App\User','id','id_user');
    }
}
