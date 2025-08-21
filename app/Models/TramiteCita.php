<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TramiteCita extends Model
{
    protected $table = "tramite_citas";


    public function tramite(){
        return $this->hasOne('App\Models\Tramite','id','id_tramite');
    }

    
}
