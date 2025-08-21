<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistoricoProyecto extends Model
{
    protected $table = "historico_proyectos";

    public function estado(){
        return $this->hasOne('App\Models\Estado','id','id_estadohistorico');
    }

    public function user(){
        return $this->hasOne('App\User','id','id_user');
    }
    public function Proyecto(){
        return $this->hasOne('App\Models\Proyecto','id','id_proyecto');
    }

}
