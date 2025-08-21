<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cita extends Model
{
    protected $table = "citas";

    
    // protected $fillable = ['title','description','url','icon','order','type','id_menu','status','id_module','created_at','updated_at'];

    public function scopeSearch($query,$search){
        return $query->where('numero_referencia','like','%'.$search.'%')->orWhere('nombre_notario','like','%'.$search.'%')
        ->orWhere('nombre_interesado','like','%'.$search.'%');
    }




    public function estados(){
        return $this->hasOne('App\Models\Estado','id','id_estado');
    }


    public function historico(){
        return $this->hasOne('App\Models\Historico','id_cita','id')->where('status',1);
    }


    public function updated_by(){
        return $this->hasOne('App\User','id','id_updated_by');
    }

    public function created_by(){
        return $this->hasOne('App\User','id','id_ingresadaby'); // aca podria poner created_by
    }

    
    public function asignacion(){
        return $this->hasOne('App\Models\AsignacionCita','id_cita','id_cita');
    }


    public function tramites(){
        return $this->hasMany('App\Models\TramiteCita','id_cita','id');
    }

    public function proyectos(){
        return $this->hasMany('App\Models\Proyecto','id_cita','id');
    }



    
    public function tipo_cita(){
        return $this->hasOne('App\Models\TipoCita','id','id_tipocita'); // aca podria poner created_by
    }




    public function status(){
        if ($this->status == 1) {
            return '<p class="text-success">Activo</p>';
        }else{
            return '<p class="text-danger">Inactivo</p>';
        }
    }
public function verlo()
{
        $btn = '<div class="invoice-action">
                <a href="/citas/detalleunico/'.$this->id.'" class="invoice-action-view mr-1">
                    <i class="bx bx-show-alt"></i>
                </a>
                </div>';
    return $btn;
}
    public function notificacion(){
        if ($this->notificacion == 1) {
            return '<p class="text-success">Notificada</p>';
        }else{
            return '<p class="text-danger">Sin Notificar</p>';
        }
    }

    public function pagada(){
        if ($this->pagada == 1) {
            return '<p class="text-success">Cita Finalizada</p>';
        }else{
            return '<p class="text-danger">Cita No Finalizada</p>';
        }
    }

    public function ver(){

        $ver = $this->hasMany('App\Models\Historico','id_cita','id')->where('status',1);

        if ($ver->count() == 1) {
            return 'Re agendar';
        }else{
            return 'Agendar';
        }
    }

    
    public function filtro1(){
        if ($this->filtro_1 == 1) {
        return '<p class="text-success">Validado</p>';
        }else{
            return '<p class="text-danger">Sin Validar</p>';
        }
    }

    
    public function filtro2(){
        if ($this->filtro_2 == 1) {
            return '<p class="text-success">Validado</p>';
        }else{
            return '<p class="text-danger">Sin Validar</p>';
        }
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


}
