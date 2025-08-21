<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CitasSecundaria extends Model
{
    
    protected $table = "citas_secundarias";

    //tengo id_proyecto y asi tengo acceso al proyecto, luego ahi al id_cita de la cita inicial para sacar los datos originales
    public function scopeSearch($query,$search){
        return $query->where('numero_referencia','like','%'.$search.'%');
    }

    public function proyecto(){
        return $this->hasOne('App\Models\Proyecto','id','id_proyecto');
    }


    public function estados(){
        return $this->hasOne('App\Models\Estado','id','id_estado');
    }

    
    public function pagada(){
            return '<p class="text-success"></p>';

    }


    public function tipo_cita(){
        return $this->hasOne('App\Models\TipoCita','id','id_tipocita'); // aca podria poner created_by
    }

    
    public function status(){
        if ($this->status == 1) {
            return '<p class="text-success">Finalizada</p>';
        }else{
            return '<p class="text-danger">Sin Finalizar</p>';
        }
    }

    public function notificacion(){
        if ($this->notificacion == 1) {
            return '<p class="text-success">Notificada</p>';
        }else{
            return '<p class="text-danger">Sin Notificar</p>';
        }
    }

    public function proyectos(){
        return $this->hasMany('App\Models\Proyecto','id_cita','id');
    }

    public function verlo()
    {
            $btn = '<div class="invoice-action">
                    <a href="/citatorios/subsanar/'.$this->proyecto->id.'" class="invoice-action-view mr-1">
                        <i class="bx bx-show-alt"></i>
                    </a>
                    </div>';
        return $btn;
    }

    public function historico(){
        return $this->hasOne('App\Models\HistoricoCitasSecundaria','id_cita_secundaria','id')->where('status',1);
    }

    public function actions(){
        $acciones = '<div class="dropdown">
                        <span class="bx bx-dots-vertical-rounded font-medium-3 dropdown-toggle nav-hide-arrow cursor-pointer" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" role="menu"></span>
                                <div class="dropdown-menu dropdown-menu-right" id="items">';

        // verificamos que la cita no tenga proyectos ya creados asi no removemos 
        // los tramites y diligencias creadas previas validadas en una cita
        if ($this->proyectos->count() == 0 ) {

            // 
            $acciones .= '<a class="dropdown-item" href="/citas/edit/'.$this->id.'">
            <i class="bx bx-edit-alt mr-1" ></i>Editar
        </a>';
        }

        // codigo para ver si notifico o no el registro
        // si tiene procedemos a verificar en que estado esta para anular o activar el registro
        if ($this->notificacion == 1) {
            $acciones .= '<a class="dropdown-item" href="#" id="7" data-id="'.$this->id.'">
                            <i class="bx bx-block mr-1" ></i>No Notificada
                        </a>';
        }else{
            $acciones .= '<a class="dropdown-item" href="#" id="6" data-id="'.$this->id.'">
                            <i class="bx bx-check-circle mr-1" ></i>Notificada
                        </a>';
        }

        $acciones .= ' </div>
                    </div>';

        return $acciones;
    }



    // public function user(){
    //     return $this->hasOne('App\User','id','id_user');
    // }

    // public function created_by(){
    //     return $this->hasOne('App\User','id','id_ingresadaby'); // aca podria poner created_by
    // }

}
