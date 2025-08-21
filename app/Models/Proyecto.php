<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proyecto extends Model
{
    protected $table = "proyectos";

    
    // protected $fillable = ['title','description','url','icon','order','type','id_menu','status','id_module','created_at','updated_at'];




    public function scopeSearch($query,$search){
        return $query->where('referencia','like','%'.$search.'%')->orWhere('name','like','%'.$search.'%')->orWhere('description','like','%'.$search.'%');
    }


    //funcion que uso para saber si tengo que crear una cita de subsanar o solo reagendo en su historico
    public function citar($tipocita){
        $ver = $this->hasOne('App\Models\CitasSecundaria','id_proyecto','id')->where('id_tipocita',$tipocita);//1 de subsanar // 2 de retiro

       if ($ver->count() >= 1) { //si hay una cita ya creada para subsanar o retirar
           $boton = '<a class="btn btn-outline-dark btn-lg btn-block" href="#"  data-toggle="modal" data-target="#agendar" type="submit"> Re Agendar</a>';
      
        }else{
           //EN CASO NO HAY CITA VAMOS A reagendar
           $boton = '<a class="btn btn-outline-dark btn-lg btn-block" href="#"  data-toggle="modal" data-target="#agendar" type="submit">Agendar</a>';
       }
       return $boton;
   }

       //funcion que uso para saber si tengo que crear una cita de subsanar o solo reagendo en su historico
       public function cita_subsanar(){
        return $this->hasOne('App\Models\CitasSecundaria','id_proyecto','id')->where('id_tipocita',1)->where('status',0);
        }

        public function cita_retiro(){
            return $this->hasOne('App\Models\CitasSecundaria','id_proyecto','id')->where('id_tipocita',2)->where('status',0);
            }


        //prueba citas secundarias generalizado
        public function cita_secundaria($tipo_cita){
            return $this->hasOne('App\Models\CitasSecundaria','id_proyecto','id')->where('id_tipocita',$tipo_cita)->where('status',0);
            }

            public function checking2($tipocita){

                $ver = $this->hasOne('App\Models\CitasSecundaria','id_proyecto','id')->where('id_tipocita',$tipocita)->first();//1 de subsanar
    
                if ($ver) { //si hay una cita ya creada para retiro 
                    
                    if($this->cita_retiro->notificacion == 0 ){ // no ha sido notificado su cita
                        $a = 1;
                    }else{
                        $a = 2; //SI ha sido notificado su cita
                    }
                
    
                }else{ //no hay cita creada aun
                  $a = 3;
                }
                return $a;
                // dd($a);
            }
        //prueba citas secundarias generalizado
    

        
        public function citar2(){
            return $this->hasOne('App\Models\CitasSecundaria','id_proyecto','id')->where('id_tipocita',1);//1 de subsanar

        }

        public function checking($tipocita){

            $ver = $this->hasOne('App\Models\CitasSecundaria','id_proyecto','id')->where('id_tipocita',$tipocita)->first();//1 de subsanar

            if ($ver) { //si hay una cita ya creada para subsanar 
                
                if($this->cita_subsanar->notificacion == 0 ){ // no ha sido notificado su cita
                    $a = 1;
                }else{
                    $a = 2; //SI ha sido notificado su cita
                }
            

            }else{ //no hay cita creada aun
              $a = 3;
            }
            return $a;
            // dd($a);
        }



    public function status(){
        if ($this->status == 1) {
            return '<p class="text-success">Activo</p>';
        }else{
            return '<p class="text-danger">Inactivo</p>';
        }
    }


    public function costo()
    {
        $base = 0;

        //1 de regular 
        //2 de Urgente
        if($this->tipo_urgencia->id == 2){ // de urgente
            $base = $base + 20 ; //sumamos porque pago por hacerlo urgente
        }

        $base += $this->servicio->costo;

        if ($this->pgr == 1) {
            $base = 3.5; // dejamos a 3.5 por ser PGR
        }
        return $base;
    }



    public function pgr(){

        if ($this->pgr == 1) {
            return 'DES HABILITAR PGR';
        }else{
            return 'HABILITAR PGR';
        }
    }

    
    public function tipo_modelo(){

        if ($this->tipo_modelo === 1) {
            return 'Modelo de observacion';
        }else if($this->tipo_modelo === 2) {
            return 'Modelo Resuelto';
        }else if($this->tipo_modelo === 3) {
            return 'Modelo de Oposicion';
        }else{
            return 'Sin Seleccionar aún';
        }
    }


    
    
        public function modelo(){

        
                    if( $this->tipo_modelo === 1){
                        $boton = '<a class="btn btn-block btn-primary mt-2" href="/proyectos/observar/'.$this->id.'" target="blank">
                        Diligencia tipo Observado</a>';
                    
                        }else if( $this->tipo_modelo === 2  ){
                        $boton = '<a class="btn btn-block btn-primary mt-2" href="/proyectos/resuelto/'.$this->id.'" target="blank">
                        Diligencia tipo Resuelto</a>';
                    
                    }else if( $this->tipo_modelo === 3 ){
                        $boton = '<a class="btn btn-block btn-primary mt-2" href="/proyectos/oposicion/'.$this->id.'" target="blank">
                        Diligencia tipo Oposición</a>';
                    }else{
                        $boton = '';
                    }
                    return $boton;

        }

  
    // //switch para ver que articulos necesita el pdf
    // switch ($proyecto->id_servicio) {
    //     case 1:  //servicio de rectificacion  1 (nacimiento, defuncion ,matrimonio) todos tiene el mismo articulo
    //         $data['articulos_inferior']        = " 11";
    //         $data['articulos_superior']        = " 11";
    //         break;
        
    //     case 2:  // servicio de subsidiarios 2 (nacimiento y defuncion)

    //         if( $data['mi_tramite']->id_tramite == 5){ // si es nacimiento

    //             $data['articulos_superior']        = " 12";
    //             $data['articulos_inferior']        = " 11 y 12";
    //         }else if($data['mi_tramite']->id_tramite == 6){ // si es defuncion

    //             $data['articulos_superior']        = " 12 y 13";
    //             $data['articulos_inferior']        = " 11 ,12 y 13";
    //         }
    //         break;
  
    // }
  



    public function validacion(){
        if ($this->validacion === 0) {
            return '<p class="text-danger">Proyecto Observado</p>';
        }else if($this->validacion === 1){
            return '<p class="text-primary">Proyecto Validado</p>';
        }else{
            return '<p class="text-info">Proyecto Sin Validar</p>';
        }
    
    }

        
        // <!-- aca validamos que ya calidad y sra sindica valido  Y QUE EL tipo de modelo sea 1 osease de observacion para luego notifcar una subsanacion 
        // o haya  excepcion enviando el tipo 1 que es de notificacion  -->
        public function notificacion_subsanar(){
            if($this->validacion === 1 && $this->firma === 1 &&  $this->tipo_modelo === 1 || $this->solicitudes_aprobadas(1) >= 1 &&  $this->tipo_modelo === 1  ){
           return  $boton = '<a class="btn btn-block btn-primary mt-2" href="/citatorios/notificacion_subsanar/'.$this->id.'" target="blank">
            Enviar Notificación de Subsanación</a>';
            }
        }

        //tipo de modelo 2 es el de resuelto 
        public function citatorio_retirar(){
            if($this->validacion === 1 && $this->firma === 1 &&  $this->tipo_modelo === 2 || $this->solicitudes_aprobadas(1) >= 1 &&  $this->tipo_modelo === 2  ){
           return  $boton = '<a class="btn btn-block btn-primary mt-2" href="/citatorios/retirar/'.$this->id.'" target="blank">
            Obtener Citatorio de Retiro</a>';
            }
        }
    
        

        //funcion para ver si ya hay notificacion de subsanar en el proyecto
        public function ver_notificaciones(){
            return $this->hasOne('App\Models\Notificacion_Subsanar','id_proyecto','id');
        }



    //aca contamos las solicitudes aprobadas segun el tipo que se nos indique util para nuestra funcion de notificacion subsnar
         // <option value="0" >Cambio de Urgencia</option>
        // <option value="1">Envio de Notificación</option>
        public function solicitudes_aprobadas($tipo){
            return $this->hasMany('App\Solicitud','id_proyecto','id')->where('tipo',$tipo)->where('status',1)->count();
        }

         // <option value="0" >Cambio de Urgencia</option>
        // <option value="1">Envio de Notificación</option>
        //esta funcion sirve para traerme las solicitudes aprobadas de un proyecto
        public function solicitudes_aprobadas2(){
            return $this->hasMany('App\Solicitud','id_proyecto','id')->where('tipo',1)->where('status',1);
        }
    


        public function created_by(){
            return $this->hasOne('App\User','id','id_created_by');
        }


        //conseguimos todas las citas que hayan para este proyecto
        public function citas(){
            return $this->hasMany('App\Models\Cita','id','id_cita');
        }    
        
        //CITA INICIAL de la diligencia / proyecto cuando INICIo el TRAMITE
        public function cita(){
            return $this->hasOne('App\Models\Cita','id','id_cita');
        }

        //HISTORICO PARA GUARDAR Y VER LO QUE PASA EN el PROYECTO
        public function Historico(){
            return $this->hasMany('App\Models\HistoricoProyecto','id_proyecto','id');
        }

      



    public function asignacion(){
        return $this->hasOne('App\Models\AsignacionCita','id_cita','id_cita');
    }
    
    public function asignacionProyecto(){
        return $this->hasMany('App\Asignacion_Proyecto','id_proyecto','id')
        ->where('status',1); //agregue para retornar la ultima asignacion que es la mas actual
    }


    public function tipo_urgencia(){
        return $this->hasOne('App\Models\TipoUrgencia','id','id_tipourgencia'); 
    } 


    
    public function servicio(){
        return $this->hasOne('App\Models\Servicio','id','id_servicio'); 
    } 



    public function actions(){
        $acciones = '<div class="dropdown">
                        <span class="bx bx-dots-vertical-rounded font-medium-3 dropdown-toggle nav-hide-arrow cursor-pointer" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" role="menu"></span>
                                <div class="dropdown-menu dropdown-menu-right" id="items">';

        // verificamos que tenga el permiso de editar 
        if (auth()->user()->rol->edit == 1) {
            $acciones .= '<a class="dropdown-item" href="/proyectos/edit/'.$this->id.'">
                            <i class="bx bx-edit-alt mr-1" ></i>Editar
                        </a>';
        }

        if (auth()->user()->id_rol == 1 || auth()->user()->id_rol == 2 ) {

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

    }




        $acciones .= ' </div>
                    </div>';

        return $acciones;
    }
}



