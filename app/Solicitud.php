<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Solicitud extends Model
{
    protected $table = "solicitudes";


    
    public function scopeSearch($query,$search){
        return $query->Where('description','like','%'.$search.'%');
    }


    public function cita()
    {
        return $this->hasOne('App\Models\Cita', 'id', 'id_cita');
    }


    public function proyecto()
    {
        return $this->hasOne('App\Models\Proyecto', 'id', 'id_proyecto');
    }


    
    public function operador()
    {
        return $this->hasOne('App\User', 'id', 'id_operador');
    }

    
    public function validador()
    {
        return $this->hasOne('App\User', 'id', 'id_admin');
    }


    public function status()
    {
        if ($this->status == 0  ) {
            return '<p class="text-primary">Emitida</p>';
        } else {
            return '<p class="text-success">Resuelta</p>';
        }
    }

    

    public function tipo()
    {
        if ($this->tipo === 1  ) {
            return '<p class="text-secondary">Envio de Notificación</p>';
        } else if ($this->tipo === 0  ) {
            return '<p class="text-secondary">Cambio de urgencia</p>';
        }
    }




    public function actions()
    {
        $acciones = '<div class="dropdown">
                        <span class="bx bx-dots-vertical-rounded font-medium-3 dropdown-toggle nav-hide-arrow cursor-pointer" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" role="menu"></span>
                                <div class="dropdown-menu dropdown-menu-right" id="items">';

        
        // aca condicionamos que solo puedan validar los admins o el user con permiso
        if(auth()->user()->id_rol == 1 || auth()->user()->id_rol == 2 || auth()->user()->solicitudes == 1 ){


        if ($this->status == 0  ) {
                    $acciones .= '<a class="dropdown-item" href="#" id="2" data-id="'.$this->id.'">
                                         <i class="bx bx-check-circle mr-1" ></i>Resuelta
                                     </a>';
            } else {
                $acciones .= '<a class="dropdown-item" href="#" id="3" data-id="'.$this->id.'">
                                     <i class="bx bx-check-circle mr-1" ></i>Sin Resolver
                                </a>';
            }
        

        }


        $acciones .= ' </div>
                    </div>';

        return $acciones;
    }

    
}
