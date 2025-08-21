<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Partida extends Model
{
    protected $table = "partidas";

    
    // protected $fillable = ['title','description','url','icon','order','type','id_menu','status','id_module','created_at','updated_at'];




    public function scopeSearch($query,$search){
        return $query->where('tramite_referencia','like','%'.$search.'%')->orWhere('nombre_segun_partida','like','%'.$search.'%');
    }


    public function status(){
        if ($this->status == 1) {
            return '<p class="text-success">Activo</p>';
        }else{
            return '<p class="text-danger">Inactivo</p>';
        }
    }

    

    public function tipo(){
        if ($this->principal == 1) {
            return '<p class="text-primary">Principal</p>';
        }else{
            return '<p class="text-secondary">Secundaria</p>';
        }
    }
    public function created_by(){
        return $this->hasOne('App\User','id','id_created_by');
    }


    public function usered(){
        return $this->hasOne('App\User','id','last_modified');
    }


    public function cita(){
        return $this->hasOne('App\Models\Cita','id','id_cita');
    }


    public function tramite(){
        return $this->hasOne('App\Models\Tramite','id','id_tramite');
    }


    public function actions(){
        $acciones = '<div class="dropdown">
                        <span class="bx bx-dots-vertical-rounded font-medium-3 dropdown-toggle nav-hide-arrow cursor-pointer" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" role="menu"></span>
                                <div class="dropdown-menu dropdown-menu-right" id="items">';

        // verificamos que tenga el permiso de editar 
        if (auth()->user()->rol->edit == 1) {
            $acciones .= '<a class="dropdown-item" href="/partidas/edit/'.$this->id.'">
                            <i class="bx bx-edit-alt mr-1" ></i>Editar
                        </a>';
        }
        // codigo para anular o activar el registro
        // si tiene procedemos a verificar en que estado esta para anular o activar el registro
        if ($this->status == 1) {
            $acciones .= '<a class="dropdown-item" href="#" id="2" data-id="'.$this->id.'">
                            <i class="bx bx-block mr-1" ></i>Anular
                        </a>';
        }else{
            $acciones .= '<a class="dropdown-item" href="#" id="3" data-id="'.$this->id.'">
                            <i class="bx bx-check-circle mr-1" ></i>Activar
                        </a>';
        }

        // verificamos que tenga el permisos de eliminar
        if (auth()->user()->rol->delete == 1) {
            // con esta condicion verificamos si tiene submenu asignados

            
                // si no seteamos el boton de eliminar
                $acciones .= '<a class="dropdown-item" href="#" id="4" data-id="'.$this->id.'">
                                <i class="bx bx-trash mr-1"></i>Eliminar
                            </a>';
            
        }

        $acciones .= ' </div>
                    </div>';

        return $acciones;
    }
}
