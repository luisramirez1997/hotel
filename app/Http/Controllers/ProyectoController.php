<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Proyecto;
use App\User;
use App\Asignacion_Proyecto;
use App\Models\Cita;
use App\Models\Observaciones;
use App\Models\TramiteCita;
use App\Models\Documento;
use App\Models\HistoricoProyecto;
use App\Models\Partida;
use App\Models\holiday;
use App\Models\Estado;
use App\Models\AsignacionCita;
use App\Models\TipoUrgencia;
use DB; 
use Carbon\Carbon;
use App\Solicitud;

class ProyectoController extends Controller
{

    public function index()
    {   


        switch(auth()->user()->id_rol){

            case 1: //SUPER ADMIN





                $data['proyectos']  =proyectos_ordenados();


                $data['resolutores']   = User::where('id_rol',5)->orderBy('created_at','DESC')->get();
                $data['referencias'] = [1=> "Estados", 2 => "Resolutores", 3 => "Urgencia", 4 => "Administradores",  5 => "En revisión"];
                $data['admins']   = User::where('id_rol',2)->orderBy('created_at','DESC')->get();

                $data['estados'] = Estado::where('tipo',0)->where('status',1)->select('id', 'name')->get();
                 $data['tipo_urgencias']   = TipoUrgencia::where('status',1)->select('id', 'name')->get();

                //  return $data;

                 return view('config.proyectos.index',$data);

            break;

            
            case 2: //administrador calidad
                
                $data['referencias'] = [1=> "Estados", 2 => "Resolutores", 3 => "Urgencia", 4 => "Administradores",  5 => "En revisión"];

                $data['tipo_urgencias']   = TipoUrgencia::where('status',1)->select('id', 'name')->get();
                $data['estados'] = Estado::where('tipo',0)->where('status',1)->select('id', 'name')->get();

                $data['proyectos']  =proyectos_ordenados();

                $data['resolutores']   = User::where('id_rol',5)->orderBy('created_at','DESC')->get();
                $data['admins']   = User::where('id_rol',2)->orderBy('created_at','DESC')->get();
                return view('config.proyectos.index',$data);

            break;
                        
            case 3: //notificador
                $data['referencias'] = [1=> "Estados", 2 => "En Revisión"];
                $data['tipo_urgencias']   = TipoUrgencia::where('status',1)->select('id', 'name')->get();

                $data['estados'] = Estado::where('tipo',0)
                ->whereIn('id', ['4','6','7','9','10','11','16','17']) // aca puedo filtar los id que quiero se vean segun rol
                ->select('id', 'name')->get();

                $data['proyectos']  =proyectos_ordenados();

           
                // return view('config.resolutor.index',$data);
                return view('config.proyectos.notificador-recepcionista.index',$data);


            break;

            
            case 4: //Recepcionista
                // $data['estados'] = Estado::where('tipo',0)->select('id', 'name')->where('status',1)->pluck('name','id');
                // $data['proyectos']   = Proyecto::orderBy('updated_at','DESC')->paginate(12);
                // return view('config.proyectos.notificador-recepcionista.index',$data);


                $data['referencias'] = [1=> "Estados", 2 => "En Revisión"];
                $data['tipo_urgencias']   = TipoUrgencia::where('status',1)->select('id', 'name')->get();

                $data['estados'] = Estado::where('tipo',0)
                ->whereIn('id', ['4','6','7','9','10','11','16']) // aca puedo filtar los id que quiero se vean segun rol
                ->select('id', 'name')->get();

                $data['proyectos']  =proyectos_ordenados();


                // return view('config.resolutor.index',$data);
                return view('config.proyectos.notificador-recepcionista.index',$data);

                

            break;

            case 5: //RESOLUTOR

                $data['referencias'] = [1=> "Estados", 2 => "Urgencia", 3 => "En Revisión"];
                $data['tipo_urgencias']   = TipoUrgencia::where('status',1)->select('id', 'name')->get();

                $data['estados'] = Estado::where('tipo',0)
                ->whereIn('id', ['4','6','7','9','10','11','16']) // aca puedo filtar los id que quiero se vean segun rol
                ->select('id', 'name')->get();

                
                $data['asignaciones']  = Asignacion_Proyecto::where('id_resolutor',auth()->user()->id)
                ->where('status',1)->pluck('id_proyecto');

                   //consigo el orden de lo que se ha hido haciendo en los proyectos y consigo sus id
						$data['id_proyectos'] = HistoricoProyecto::wherein('id_proyecto',$data['asignaciones'] )
                        ->orderby('created_at','desc')->pluck('id_proyecto');
                  
						//ahora solo consigo el valor de esos id que no sean repetidos, y  como ya esta ordenando el orden va perfecto
						$data['id_proyectos'] = array_unique($data['id_proyectos']->toArray());
	  
					  //////FUNCION DE INTERNET PARA ORDENAR SEGUN YA TENGO EN EL ARRAY PREVIO/////////////////
					   $ids = $data['id_proyectos'];
						 
					   $orders = array_map(function($item) {
						  return "id = {$item} desc";
						  }, $ids);
	  
					  $rawOrder = implode(', ', $orders);
					  ///////////////////////
	  
				     $data['proyectos']  = Proyecto::whereIn('id', $ids)->orderByRaw($rawOrder)->paginate(12);
           
                return view('config.resolutor.index',$data);
                

            break;

          

        }

    }


    public function find2(Request $request)
    {

        switch( $request->estado ){
                   case 1: //busqueda avanzada para admins y super admin
                
                    
                            $data['referencias'] = [1=> "Estados", 2 => "Resolutores", 3 => "Urgencia", 4 => "Administradores",  5 => "En revisión"];

                            $data['admins']   = User::where('id_rol',2)->orderBy('created_at','DESC')->get();
                            $data['tipo_urgencias']   = TipoUrgencia::where('status',1)->select('id', 'name')->get();

                            $data['estados'] = Estado::where('tipo',0)->select('id', 'name')->get();
                            $data['resolutores']   = User::where('id_rol',5)->orderBy('created_at','DESC')->get();


                                switch($request->referencia_id){  //busqueda personalizada para admins y superadmin
                                    case 1://busqueda por estados de admins
                                    
                                        
                                        $data['proyectos'] = validados2($request->search);
                                        $data['proyectos'] = ordenar_proyectos($data['proyectos'] );
                                        return view('config.proyectos.index',$data);
                                        break;

                                        case 2://busqueda por resolutores de admins

                                            $data['asignaciones']  = Asignacion_Proyecto::where('id_resolutor',$request->search)->pluck('id_proyecto');
                                         //   $data['proyectos']   = Proyecto::whereIn('id',$data['asignaciones'] )->orderBy('created_at','DESC')->pluck('id');
                                            $data['proyectos'] = ordenar_proyectos($data['asignaciones'] );

                                             return view('config.proyectos.index',$data);
                                            break;

                                        case 3://busqueda por urgencia de admins
                                            $data['proyectos']   = Proyecto::where('id_tipourgencia',$request->search)->orderBy('created_at','DESC')->pluck('id');
                                            $data['proyectos'] = ordenar_proyectos($data['proyectos'] );
                                            return view('config.proyectos.index',$data);
                                            break;
                                       
                                        case 4://busqueda por user calidad de admins
                                            $data['asignaciones']  = Asignacion_Proyecto::where('id_calidad',$request->search)->pluck('id_proyecto');
                                            $data['proyectos']   = Proyecto::whereIn('id',$data['asignaciones'] )->orderBy('created_at','DESC')->pluck('id');
                                            $data['proyectos'] = ordenar_proyectos($data['proyectos'] );
                                            return view('config.proyectos.index',$data);
                                            break;

                                        case 5: //busqueda por proyecto validado u observado

                                            if($request->search == 2){ //valido que estoy buscando todos los proyectos y que no se han observado
                                                $data['proyectos']  = Proyecto::where('validacion',1)->orWhere('validacion',0)
                                                ->orderBy('created_at','DESC')->pluck('id');
                                                
                                            }else{ //aca busco segun seleccion de validado u observado
                                                $data['proyectos']   = Proyecto::where('validacion',$request->search)->orderBy('created_at','DESC')->pluck('id');
                                            }
                                            
                                            $data['proyectos'] = ordenar_proyectos($data['proyectos'] );

                                            return view('config.proyectos.index',$data);



                                    }


                    case 2: // busqueda avanzada para resolutores
                             
                        switch($request->referencia_id){
                            case 1: // busqueda por estados

                                    //  //retornamos por ultimo los proyectos que si estan en esa estado como ultimo peldaño
                                    
                                    $data['proyectos'] = validados2($request->search);
                                    $data['proyectos'] = ordenar_proyectos($data['proyectos'] );

                                  //  $data['proyectos'] = ordenar_proyectos($data['proyectos'] );
                                    break;

                            case 2: //busqueda por tipo urgencia
                              
                                $data['asignaciones'] = Asignacion_Proyecto::select('id_proyecto')
                                ->where('id_resolutor',auth()->user()->id)->pluck('id_proyecto');

                                  $data['proyectos'] = Proyecto::whereIn('id',$data['asignaciones'] )
                                  ->where('id_tipourgencia',$request->search)->orderby('created_at','DESC')
                                  ->pluck('id');

                                  $data['proyectos'] = ordenar_proyectos($data['proyectos'] );

                                break;
                            
                            case 3: //busqueda por proyecto observado o validado

                                $data['asignaciones'] = Asignacion_Proyecto::select('id_proyecto')
                                ->where('id_resolutor',auth()->user()->id)->pluck('id_proyecto');

                                if($request->search == 2){ //valido que estoy buscando todos los proyectos y que no se han observado
                                    $data['proyectos'] = Proyecto::whereIn('id',$data['asignaciones'] )
                                    ->where('validacion',1)->orWhere('validacion',0)->orderby('created_at','DESC')
                                    ->pluck('id');

                                    $data['proyectos'] = ordenar_proyectos($data['proyectos'] );
                                    
                                }else{ //aca busco segun seleccion de validado u observado
                                    $data['proyectos'] = Proyecto::whereIn('id',$data['asignaciones'] )
                                    ->where('validacion',$request->search)->orderby('created_at','DESC')
                                    ->pluck('id');

                                    $data['proyectos'] = ordenar_proyectos($data['proyectos'] );
                                }

                                break;

                        }

                             $data['estados'] = Estado::where('tipo',0)->select('id', 'name')
                                        ->whereIn('id', ['4','6','7','9','10','11','16']) // aca puedo filtar los id que quiero se vean segun rol
                                        ->get();
                             $data['referencias'] = [1=> "Estados", 2 => "Urgencia", 3 => "En Revisión"];
                             $data['tipo_urgencias']   = TipoUrgencia::where('status',1)->select('id', 'name')->get();

         
                      return view('config.resolutor.index',$data);
                        break;

                    
                    case 3: //buscamos por estado de notificadores y recepcionistas


                        // return $request;

                        switch($request->referencia_id){
                            case 1: // busqueda por estados

                                    //  //retornamos por ultimo los proyectos que si estan en esa estado como ultimo peldaño
                                    
                                    $data['proyectos'] = validados2($request->search);
                                break;
                            
                            case 2: //busqueda por proyecto observado o validado

                                
                                if($request->search == 2){ //valido que estoy buscando todos los proyectos y que no se han observado
                                    $data['proyectos'] = Proyecto::where('validacion',1)->orWhere('validacion',0)
                                    ->orderby('created_at','DESC')
                                    ->paginate(12);
                                    
                                }else{ //aca busco segun seleccion de validado u observado
                                    $data['proyectos'] = Proyecto::where('validacion',$request->search)->orderby('created_at','DESC')
                                    ->paginate(12);
                                }

                                break;

                        }
   
                      //  $data['proyectos'] = validados2($request->referencia_id); //busco proyectos con este estado de ultimo en historico
                    //    $data['estados'] = Estado::where('tipo',0)->select('id', 'name')->pluck('name','id');
                
                        
                        $data['referencias'] = [1=> "Estados", 2 => "En Revisión"];
                        $data['tipo_urgencias']   = TipoUrgencia::where('status',1)->select('id', 'name')->get();

                        $data['estados'] = Estado::where('tipo',0)
                        ->whereIn('id', ['4','6','7','9','10','11','16']) // aca puedo filtar los id que quiero se vean segun rol
                        ->select('id', 'name')->get();

                        //$data['proyectos']   = Proyecto::orderBy('updated_at','DESC')->paginate(12);

                        return view('config.proyectos.notificador-recepcionista.index',$data);

                        break;


                  

         }
    }


    public function find(Request $request)
    {
             
        switch(auth()->user()->id_rol){

            case 1: //super admin y admin
                $data['tipo_urgencias']   = TipoUrgencia::where('status',1)->select('id', 'name')->get();
                
                $data['referencias'] = [1=> "Estados", 2 => "Resolutores", 3 => "Urgencia", 4 => "Administradores",  5 => "En revisión"];

                
                $data['estados'] = Estado::where('tipo',0)->where('status',1)->select('id', 'name')->get();
                $data['admins']   = User::where('id_rol',2)->orderBy('created_at','DESC')->get();
                $data['proyectos'] = Proyecto::Search($request->search)->orderBy('created_at','DESC')->paginate(12);
                $data['resolutores']   = User::where('id_rol',5)->orderBy('created_at','DESC')->get();
 
              return view('config.proyectos.index',$data);
             break;

             case 2: //super admin y admin
                $data['tipo_urgencias']   = TipoUrgencia::where('status',1)->select('id', 'name')->get();
                
                $data['referencias'] = [1=> "Estados", 2 => "Resolutores", 3 => "Urgencia", 4 => "Administradores",  5 => "En revisión"];

                $data['admins']   = User::where('id_rol',2)->orderBy('created_at','DESC')->get();
                $data['estados'] = Estado::where('tipo',0)->where('status',1)->select('id', 'name')->get();

                $data['proyectos'] = Proyecto::Search($request->search)->orderBy('created_at','DESC')->paginate(12);
                $data['resolutores']   = User::where('id_rol',5)->orderBy('created_at','DESC')->get();
 
              return view('config.proyectos.index',$data);
             break;

             case 3: //notificador
                $data['referencias'] = [1=> "Estados", 2 => "En Revisión"];
                $data['estados'] = Estado::where('tipo',0)
                ->whereIn('id', ['4','6','7','9','10','11','16']) // aca puedo filtar los id que quiero se vean segun rol
                ->select('id', 'name')->get();
                $data['tipo_urgencias']   = TipoUrgencia::where('status',1)->select('id', 'name')->get();

                $data['proyectos'] = Proyecto::Search($request->search)->orderBy('created_at','DESC')->paginate(12);
              return view('config.proyectos.notificador-recepcionista.index',$data);
              
             break;

             case 4: //recepcionista
                $data['tipo_urgencias']   = TipoUrgencia::where('status',1)->select('id', 'name')->get();

                $data['referencias'] = [1=> "Estados", 2 => "En Revisión"];
                $data['estados'] = Estado::where('tipo',0)
                ->whereIn('id', ['4','6','7','9','10','11','16']) // aca puedo filtar los id que quiero se vean segun rol
                ->select('id', 'name')->get();
                $data['proyectos'] = Proyecto::Search($request->search)->orderBy('created_at','DESC')->paginate(12);
              return view('config.proyectos.notificador-recepcionista.index',$data);
             break;

             case 5: //resolutor

                $data['estados'] = Estado::where('tipo',0)->select('id', 'name')
                ->whereIn('id', ['6,','9','11','14,','16']) // aca puedo filtar los id que quiero se vean segun rol
                ->get();

                $data['tipo_urgencias']   = TipoUrgencia::where('status',1)->select('id', 'name')->get();

                $data['referencias'] = [1=> "Estados", 2 => "Urgencia", 3 => "En Revisión"];

                $data['tipo_urgencias']   = TipoUrgencia::where('status',1)->select('id', 'name')->get();


                $data['asignaciones']  = Asignacion_Proyecto::where('id_resolutor',auth()->user()->id)->pluck('id_proyecto');
                $data['proyectos'] = Proyecto::Search($request->search)->whereIn('id',$data['asignaciones'] )
                ->orderBy('created_at','DESC')->paginate(12);
 
              return view('config.resolutor.index',$data);
             break;
             }


    }



    ///

    public function find_citas_hoy(Request $request)
    {
             
        switch(auth()->user()->id_rol){

            case 1: //super admin y admin
                $data['tipo_urgencias']   = TipoUrgencia::where('status',1)->select('id', 'name')->get();
                
                $data['referencias'] = [1=> "Estados", 2 => "Resolutores", 3 => "Urgencia", 4 => "Administradores",  5 => "En revisión"];

                
                $data['estados'] = Estado::where('tipo',0)->where('status',1)->select('id', 'name')->get();
                $data['admins']   = User::where('id_rol',2)->orderBy('created_at','DESC')->get();
                $data['proyectos'] = Proyecto::Search($request->search)->orderBy('created_at','DESC')->paginate(12);
                $data['resolutores']   = User::where('id_rol',5)->orderBy('created_at','DESC')->get();
 
              return view('config.proyectos.index',$data);
             break;

             case 2: //super admin y admin
                $data['tipo_urgencias']   = TipoUrgencia::where('status',1)->select('id', 'name')->get();
                
                $data['referencias'] = [1=> "Estados", 2 => "Resolutores", 3 => "Urgencia", 4 => "Administradores",  5 => "En revisión"];

                $data['admins']   = User::where('id_rol',2)->orderBy('created_at','DESC')->get();
                $data['estados'] = Estado::where('tipo',0)->where('status',1)->select('id', 'name')->get();

                $data['proyectos'] = Proyecto::Search($request->search)->orderBy('created_at','DESC')->paginate(12);
                $data['resolutores']   = User::where('id_rol',5)->orderBy('created_at','DESC')->get();
 
              return view('config.proyectos.index',$data);
             break;

             case 3: //notificador
                $data['referencias'] = [1=> "Estados", 2 => "En Revisión"];
                $data['estados'] = Estado::where('tipo',0)
                ->whereIn('id', ['4','6','7','9','10','11','16']) // aca puedo filtar los id que quiero se vean segun rol
                ->select('id', 'name')->get();
                $data['tipo_urgencias']   = TipoUrgencia::where('status',1)->select('id', 'name')->get();

                $data['proyectos'] = Proyecto::Search($request->search)->orderBy('created_at','DESC')->paginate(12);
              return view('config.proyectos.notificador-recepcionista.index',$data);
              
             break;

             case 4: //recepcionista
                $data['tipo_urgencias']   = TipoUrgencia::where('status',1)->select('id', 'name')->get();

                $data['referencias'] = [1=> "Estados", 2 => "En Revisión"];
                $data['estados'] = Estado::where('tipo',0)
                ->whereIn('id', ['4','6','7','9','10','11','16']) // aca puedo filtar los id que quiero se vean segun rol
                ->select('id', 'name')->get();
                $data['proyectos'] = Proyecto::Search($request->search)->orderBy('created_at','DESC')->paginate(12);
              return view('config.proyectos.notificador-recepcionista.index',$data);
             break;

             case 5: //resolutor

                $data['estados'] = Estado::where('tipo',0)->select('id', 'name')
                ->whereIn('id', ['6,','9','11','14,','16']) // aca puedo filtar los id que quiero se vean segun rol
                ->get();

                $data['tipo_urgencias']   = TipoUrgencia::where('status',1)->select('id', 'name')->get();

                $data['referencias'] = [1=> "Estados", 2 => "Urgencia", 3 => "En Revisión"];

                $data['tipo_urgencias']   = TipoUrgencia::where('status',1)->select('id', 'name')->get();


                $data['asignaciones']  = Asignacion_Proyecto::where('id_resolutor',auth()->user()->id)->pluck('id_proyecto');
                $data['proyectos'] = Proyecto::Search($request->search)->whereIn('id',$data['asignaciones'] )
                ->orderBy('created_at','DESC')->paginate(12);
 
              return view('config.resolutor.index',$data);
             break;
             }


    }

    public function detalle(Request $request){ // metodo para ver los proyectos de cada resolutor
        

        $data['resolutor']  = User::find($request->id_resolutor);

        $asignaciones = asignaciones($request->id_resolutor); // aca obtenco un array con las citas que se han asigando al resolutor


        switch(auth()->user()->id_rol){
            case 1:
                $data['proyectos']   = Proyecto::wherein('id',$asignaciones)->orderBy('created_at','DESC')->paginate(10);
            break;

            case 2:
                $data['proyectos']   = Proyecto::wherein('id',$asignaciones)->orderBy('created_at','DESC')->paginate(10);
            break;

            
            case 3: //NOTIFICADOR
                $data['proyectos']   = Proyecto::wherein('id',$asignaciones)->orderBy('created_at','DESC')->paginate(10);
            break;

            default:
        }
        // return $data;

        return view('config.proyectos.detalle_resolutor',$data);
    }

    public function comentarios(Request $request){

        // return $request;
        DB::beginTransaction();
       
        try {

                $comentario                            = new Observaciones();
                $comentario->id_proyecto                  = $request->id_proyecto;    
                $comentario->id_user                      = auth()->user()->id;    
                $comentario->description                = $request->comentario;
                
                $comentario->save();



            DB::commit();

            return response()->json(['type'=>'success','title'=> 'Registro Agregado Exitosamente'], 200);

            // $request->session()->flash('alert-success', 'Comentario Ingresado Exitosamente');
            // return redirect('proyectos');
            return redirect()->back();

        } catch (\Exception $e) {

            DB::rollback();
            $request->session()->flash('alert-error', 'Error: Intente nuevamente');
            return redirect()->back();

        } catch (\Throwable $e) {

            DB::rollback();
            $request->session()->flash('alert-error', 'Error: Intente nuevamente');
            return redirect()->back();

        }catch (\ModelNotFoundException $exception) {

            DB::rollback();
            $request->session()->flash('alert-error', 'Error: Intente nuevamente');
            return redirect()->back();

        }
    }

    public function individual(Proyecto $proyecto)  // aca visualizamos el detallado del proyecto indivual a ver
    {


        // if(count(permiso($proyecto->id_cita)) > 0 && auth()->user()->id_rol == 5){
        //     return redirect()->back();
        // }
                
        $data['estados'] = estados_proyectos(); //buscar en helper2

        $data['tipos_modelo'] = [  1=> "Modelo de observacion", 2 => "Modelo Resuelto", 3 => "Modelo de Oposicion"];

        $data['comentarios']  =  Observaciones::where('id_proyecto',$proyecto->id)->orderBy('created_at','DESC')->get();
  
        $data['tramite_cita']  =  TramiteCita::where('referencia',$proyecto->referencia)->first();
        $tramite = $data['tramite_cita'];

        // return $data;

        //  $data['tramites_cita']  =  TramiteCita::where('id_cita',$proyecto->id_cita)->orderBy('created_at','DESC')->get();
     //   $data['partidas']  =  Partida::where('id_cita',$proyecto->id_cita)->orderBy('created_at','DESC')->get();
        $data['historicos']  =  HistoricoProyecto::where('id_proyecto',$proyecto->id)->orderBy('created_at','DESC')->get();
        $data['resolutores']    = User::where('id_rol',5)->where('status',1)->pluck('name','id');
        $data['calidades']    = User::where('id_rol',2)->where('status',1)->pluck('name','id');

        $data['urgencias']    = TipoUrgencia::where('status',1)->pluck('name','id');

        $data['proyecto']  = $proyecto;
        // return $data;

          //enviamos las partidas que si sean del tramite de cuando se genero la cita
          $data['partidas']  =  Partida::join('tramite_citas', 'tramite_citas.id_cita', 'partidas.id_cita')
          ->where('tramite_citas.referencia',$proyecto->referencia)
          ->where('partidas.id_tramite',$tramite->id_tramite)
         ->get();


         $data['adjuntos']  =  Documento::join('tramite_citas', 'tramite_citas.id_cita', 'documentos.id_cita')
         ->where('tramite_citas.referencia',$proyecto->referencia)
         ->where('documentos.tramite_referencia',$tramite->referencia)
        ->get();

       $data['adjuntos2']  =  Documento::where('id_cita', $proyecto->id_cita)->orderBy('created_at', 'DESC')->get();
         


        return view('config.proyectos.individual',$data);
    }

    
    public function verindividual($tramite_cita)  // aca recibe el numero referencia del proyecto
    {
        ////

        $data['tramite_cita']  =  TramiteCita::where('referencia',$tramite_cita)->first();
        $tramite = $data['tramite_cita'];

        $cita =  $data['tramite_cita']->id_cita;
        $data['tipos_modelo'] = [  1=> "Modelo de observacion", 2 => "Modelo Resuelto", 3 => "Modelo de Oposicion",];
        $data['estados'] = estados_proyectos(); //buscar en helper2


            //  if(count(permiso($cita)) > 0 && auth()->user()->id_rol == 5){
            //         return redirect()->back();
            //     }
            
                $data['proyecto']  =  Proyecto::where('referencia', $data['tramite_cita']->referencia)->first();
                $proyecto =  $data['proyecto'] ; 


        // return $data;

        $data['calidades']    = User::where('id_rol',2)->where('status',1)->pluck('name','id');
        $data['resolutores']    = User::where('id_rol',5)->where('status',1)->pluck('name','id');
        $data['comentarios']  =  Observaciones::where('id_proyecto',$data['proyecto']->id)->orderBy('created_at','DESC')->get();
        $data['historicos']  =  HistoricoProyecto::where('id_proyecto',$data['proyecto']->id)->orderBy('created_at','DESC')->get();
        $data['urgencias']    = TipoUrgencia::where('status',1)->pluck('name','id');

       // $data['partidas']  =  Partida::where('id_cita',$cita)->orderBy('created_at','DESC')->get();

        //enviamos las partidas que si sean del tramite de cuando se genero la cita
        $data['partidas']  =  Partida::join('tramite_citas', 'tramite_citas.id_cita', 'partidas.id_cita')
        ->where('tramite_citas.referencia',$proyecto->referencia)
        ->where('partidas.id_tramite',$tramite->id_tramite)
       ->get();

       $data['adjuntos']  =  Documento::where('id_cita', $proyecto->id_cita)->orderBy('created_at', 'DESC')->get();


                // return $data;


        return view('config.proyectos.individual',$data);
    }

    public function resolutor(Request $request)
    {

        DB::beginTransaction();
        try {

        $data['proyecto']  =  Proyecto::find($request->id_proyecto);
        $data['ultima_asignacion'] = $data['proyecto']->asignacionProyecto->first(); 
        $data['ultimo_calidad'] = $data['ultima_asignacion']->id_calidad;

        //////////////////////////////////

            setAsignacionProyectos($request->id_proyecto); //cambiaremos el estado de las previas asignaciones de este proyecto
            $proyecto                            = new Asignacion_Proyecto();
            $proyecto->id_proyecto                  = $request->id_proyecto;
            $proyecto->id_resolutor               = $request->resolutor;
            $proyecto->id_calidad               = $data['ultimo_calidad'];

            $proyecto->save();
            reasignarResolutor2($request->id_proyecto); // funcion para reasignar resoluor

            DB::commit();

            return response()->json(['type' => 'success', 'title' => 'Asignación Exitosa'], 200);
        } catch (\Exception $e) {

            DB::rollback();
            return response()->json(['type' => 'error', 'title' => 'Error, Intente nuevamente'], 200);
        } catch (\Throwable $e) {

            DB::rollback();
            return response()->json(['type' => 'error', 'title' => 'Error, Intente nuevamente'], 200);
        } catch (\ModelNotFoundException $exception) {

            DB::rollback();
            return response()->json(['type' => 'error', 'title' => 'Error, Intente nuevamente'], 200);
        }
    }


    public function solicitud(Request $request)
    {

        // <option value="0" >Cambio de Urgencia</option>
        // <option value="1">Envio de Notificación</option>

        DB::beginTransaction();
        try {

        $solicitud                                = new Solicitud();
        $solicitud->id_proyecto                  = $request->id_proyecto;
        $solicitud->description                  = $request->description;
        $solicitud->tipo                          = $request->tipo;
        $solicitud->id_operador                  = auth()->user()->id;
        $solicitud->save();
        DB::commit();

        

        $request->session()->flash('alert-success', 'Solicitud Enviada Exitosamente');
        return redirect()->back();

        } catch (\Exception $e) {

            DB::rollback();
            $request->session()->flash('alert-success', 'Error, Intente nuevamente');
            return redirect()->back();

        } catch (\Throwable $e) {

            DB::rollback();
            $request->session()->flash('alert-success', 'Error, Intente nuevamente');
            return redirect()->back();
        } catch (\ModelNotFoundException $exception) {

            DB::rollback();
            $request->session()->flash('alert-success', 'Error, Intente nuevamente');
            return redirect()->back();
        }

    }
    


    public function calidad(Request $request)
    {

        DB::beginTransaction();
        try {

            $data['proyecto']  =  Proyecto::find($request->id_proyecto);
            $data['ultima_asignacion'] = $data['proyecto']->asignacionProyecto->first(); 

            setAsignacionProyectos($request->id_proyecto); //cambiaremos el estado de las previas asignaciones de este proyecto
            $proyecto                            = new Asignacion_Proyecto();
            $proyecto->id_proyecto                  = $request->id_proyecto;
            $proyecto->id_calidad                  = $request->calidad;
            $proyecto->id_resolutor               = $data['ultima_asignacion']->id_resolutor;
            $proyecto->save();
            reasignarResolutor2($request->id_proyecto); // funcion para reasignar resoluor

            DB::commit();

            return response()->json(['type' => 'success', 'title' => 'Asignación Exitosa'], 200);
        } catch (\Exception $e) {

            DB::rollback();
            return response()->json(['type' => 'error', 'title' => 'Error, Intente nuevamente'], 200);
        } catch (\Throwable $e) {

            DB::rollback();
            return response()->json(['type' => 'error', 'title' => 'Error, Intente nuevamente'], 200);
        } catch (\ModelNotFoundException $exception) {

            DB::rollback();
            return response()->json(['type' => 'error', 'title' => 'Error, Intente nuevamente'], 200);
        }
    }

    public function create()
    {

        switch(auth()->user()->id_rol){
            case 1:
                // $data['citas'] = Cita::where('status',1)->pluck('name','id');
                return view('config.proyectos.create');
            break;

            case 2:
                return view('config.proyectos.nivel2.create');
            break;
        }
    }

    public function store(Request $request)
    {
    //    return $request;     

          DB::beginTransaction();
       
        try {

                $proyecto                            = new Proyecto();
                $proyecto->name                      = $request->name;
                $proyecto->id_created_by             = auth()->user()->id;    
                $proyecto->description               = $request->description;
                
                $proyecto->save();



            DB::commit();

            $request->session()->flash('alert-success', 'Registro Ingresado Exitosamente');
            return redirect('proyectos');

        } catch (\Exception $e) {

            DB::rollback();
            $request->session()->flash('alert-error', 'Error: Intente nuevamente');
            return redirect()->back();

        } catch (\Throwable $e) {

            DB::rollback();
            $request->session()->flash('alert-error', 'Error: Intente nuevamente');
            return redirect()->back();

        }catch (\ModelNotFoundException $exception) {

            DB::rollback();
            $request->session()->flash('alert-error', 'Error: Intente nuevamente');
            return redirect()->back();

        }
    }
    public function edit(Proyecto $proyecto)
    {
        
         $data['urgencias']  = TipoUrgencia ::where('status',1)->pluck('name','id');
         $data['proyecto']  = $proyecto;

        return view('config.proyectos.edit',$data);
    }
    public function update(Request $request, Proyecto $proyecto)
    {
        //return $request;
        DB::beginTransaction();
 
        try {
            $proyecto->name     = $request->name;
            $proyecto->description  = $request->description;
            $proyecto->id_tipourgencia  = $request->id_urgencia;
            $proyecto->save();
            
            DB::commit();

            $request->session()->flash('alert-success', 'Registro Actualizado Exitosamente');
            return redirect('proyectos');

        } catch (\Exception $e) {

            DB::rollback();
            $request->session()->flash('alert-error', 'Error: Intente nuevamente');
            return redirect()->back();

        } catch (\Throwable $e) {

            DB::rollback();
            $request->session()->flash('alert-error', 'Error: Intente nuevamente');
            return redirect()->back();

        }catch (\ModelNotFoundException $exception) {

            DB::rollback();
            $request->session()->flash('alert-error', 'Error: Intente nuevamente');
            return redirect()->back();

        }
    }
    public function anular(Proyecto $proyecto)
    {
        DB::beginTransaction();
 
        try {
            $proyecto->status   = 0;
            $proyecto->save();
    
            DB::commit();

            return response()->json(['type'=>'success','title'=> 'Proyecto Anulado Exitosamente'], 200);

        } catch (\Exception $e) {

            DB::rollback();
            return response()->json(['type'=>'error','title'=> 'Error, Intente nuevamente'], 200);

        } catch (\Throwable $e) {

            DB::rollback();
            return response()->json(['type'=>'error','title'=> 'Error, Intente nuevamente'], 200);

        }catch (\ModelNotFoundException $exception) {

            DB::rollback();
            return response()->json(['type'=>'error','title'=> 'Error, Intente nuevamente'], 200);

        }
    }

    public function pgr(Proyecto $proyecto)
    {
        DB::beginTransaction();
 
        try {
            $proyecto->pgr   = 1;
            $proyecto->save();
    
            DB::commit();

            return response()->json(['type'=>'success','title'=> 'PGR Habilitado Exitosamente'], 200);

        } catch (\Exception $e) {

            DB::rollback();
            return response()->json(['type'=>'error','title'=> 'Error, Intente nuevamente'], 200);

        } catch (\Throwable $e) {

            DB::rollback();
            return response()->json(['type'=>'error','title'=> 'Error, Intente nuevamente'], 200);

        }catch (\ModelNotFoundException $exception) {

            DB::rollback();
            return response()->json(['type'=>'error','title'=> 'Error, Intente nuevamente'], 200);

        }
    }

    //falta agregar algo en la bd xq ahorita el status cambio no a pgr
    public function no_pgr(Proyecto $proyecto)
    {
        DB::beginTransaction();
 
        try {
            $proyecto->pgr   = 0;
            $proyecto->save();
    
            DB::commit();

            return response()->json(['type'=>'success','title'=> 'PGR Des Habilitado Exitosamente'], 200);

        } catch (\Exception $e) {

            DB::rollback();
            return response()->json(['type'=>'error','title'=> 'Error, Intente nuevamente'], 200);

        } catch (\Throwable $e) {

            DB::rollback();
            return response()->json(['type'=>'error','title'=> 'Error, Intente nuevamente'], 200);

        }catch (\ModelNotFoundException $exception) {

            DB::rollback();
            return response()->json(['type'=>'error','title'=> 'Error, Intente nuevamente'], 200);

        }
    }

    public function activar(Proyecto $proyecto)
    {
        DB::beginTransaction();
 
        try {
            $proyecto->status   = 1;
            $proyecto->save();
    
            DB::commit();

            return response()->json(['type'=>'success','title'=> 'Proyecto Activado Exitosamente'], 200);

        } catch (\Exception $e) {

            DB::rollback();
            return response()->json(['type'=>'error','title'=> 'Error, Intente nuevamente'], 200);

        } catch (\Throwable $e) {

            DB::rollback();
            return response()->json(['type'=>'error','title'=> 'Error, Intente nuevamente'], 200);

        }catch (\ModelNotFoundException $exception) {

            DB::rollback();
            return response()->json(['type'=>'error','title'=> 'Error, Intente nuevamente'], 200);

        }
    }

    
    
    //consigo el tramite cita que se creo al añadir tramites ala cita en base ala cita y tramite que se esta guardando en modal partida
	// $referencia_tramite = TramiteCita::where('id_cita', $request->id_cita)->where('id_tramite',$request->id_tramite)->first();

    
    public function eliminartramite(TramiteCita $tramite_cita)
    {
        DB::beginTransaction();
 
        try {

            deletePartidas($tramite_cita->id_cita, $tramite_cita->id_tramite, $tramite_cita->id);
            $tramite_cita->delete();
    
            DB::commit();

            return response()->json(['type'=>'success','title'=> 'Tramite Eliminado Exitosamente'], 200);

        } catch (\Exception $e) {

            DB::rollback();
            return response()->json(['type'=>'error','title'=> 'Error, Intente nuevamente'], 200);

        } catch (\Throwable $e) {

            DB::rollback();
            return response()->json(['type'=>'error','title'=> 'Error, Intente nuevamente'], 200);

        }catch (\ModelNotFoundException $exception) {

            DB::rollback();
            return response()->json(['type'=>'error','title'=> 'Error, Intente nuevamente'], 200);

        }
    }

    public function tipo_modelo(Request $request){


        ///funcion para actulizar que tipo de modelo es la diligencia
        $proyecto = Proyecto::find($request->id_proyecto);
        $proyecto->tipo_modelo = $request->tipo_modelo;
        $proyecto->save();


                //este historico me esta siriviendo para lllevar un flujo de todo lo que se hace en el proyecto
                    //aca estamos ahora guardando el estado que selecciono un tipo de modelo
                $historico 			                         = new HistoricoProyecto();
                $historico->id_proyecto             		 = $request->id_proyecto;
                $historico->id_user             		     = auth()->user()->id;
                $historico->id_estadohistorico	     		  = 18; //este estado es para dejar que se actulizo el modelo de la diligencia
                $historico->save();

        $request->session()->flash('alert-success', 'Diligencia Actualizada Exitosamente');
        return redirect()->back();

    }
    public function estado(Request $request){ // funcion para ir guardando nuestros estados

        // return $request;
            DB::beginTransaction();
     
            try {
                //este historico me esta siriviendo para lllevar un flujo de todo lo que se hace en el proyecto
                $historico 			                         = new HistoricoProyecto();
                $historico->id_proyecto             		 = $request->id_proyecto;
                $historico->id_user             		     = auth()->user()->id;
                $historico->id_estadohistorico	     		  = $request->id_estado;
                $historico->save();
    

                //verifico si el estado es a obeservar o validar  o firma del proyectto 
                    //para ser corregido by resolutor o entregado al notificador en caso de ser ya firmado
                if($request->id_estado == 8 || $request->id_estado == 10  || $request->id_estado == 17 ){
                    observacion_validacion_firma($request->id_proyecto, $request->id_estado);


                //hago esto cuando guarda una anulacion o reactivacion
                }else if($request->id_estado == 14  || $request->id_estado == 15 ){
                    anulacion_activacion($request->id_proyecto, $request->id_estado );
                }


                DB::commit();
                $request->session()->flash('alert-success', 'Registro Actualizado Exitosamente');
                return redirect()->back();
    
            } catch (\Exception $e) {
    
               
                DB::rollback();
                $request->session()->flash('alert-error', 'Error: Intente nuevamente');
                return redirect()->back();
        
            } catch (\Throwable $e) {
    
               
                DB::rollback();
                $request->session()->flash('alert-error', 'Error: Intente nuevamente');
                return redirect()->back();
    
            }catch (\ModelNotFoundException $exception) {
    
              
                 DB::rollback();
                 $request->session()->flash('alert-error', 'Error: Intente nuevamente');
                 return redirect()->back();
            
            }
    }

    public function recibido(Proyecto $proyecto) // esta funcion es ocupada cuando se valida que cita esta bien con sus papeles y pagada
    {
        DB::beginTransaction();
 
        try {

            $historico 			                         = new HistoricoProyecto();
            $historico->id_proyecto             		 = $proyecto->id;
            $historico->id_user             		     = auth()->user()->id;
            $historico->id_estadohistorico	     		  = 6; //este id es manual el que guardamos de recibido proyecto
            $historico->save();

      
            // setResolutor($cita->id); //este debe hacerse hasta que se valida por ricardo papeles de pago y documentos


            DB::commit();
            return response()->json(['type'=>'success','title'=> 'Registro Actualizado'], 200);

        } catch (\Exception $e) {

            DB::rollback();
            return response()->json(['type'=>'error','title'=> 'Error, Intente nuevamente'], 200);

        } catch (\Throwable $e) {

            DB::rollback();
            return response()->json(['type'=>'error','title'=> 'Error, Intente nuevamente'], 200);

        }catch (\ModelNotFoundException $exception) {

            DB::rollback();
            return response()->json(['type'=>'error','title'=> 'Error, Intente nuevamente'], 200);

        }
    }

    public function terminado(Proyecto $proyecto) // esta funcion es ocupada cuando se valida que cita esta bien con sus papeles y pagada
    {
        DB::beginTransaction();
 
        try {

            $historico 			                         = new HistoricoProyecto();
            $historico->id_proyecto             		 = $proyecto->id;
            $historico->id_user             		     = auth()->user()->id;
            $historico->id_estadohistorico	     		  = 9; //este id es manual el que guardamos de terminado proyecto
            $historico->save();

      
            // setResolutor($cita->id); //este debe hacerse hasta que se valida por ricardo papeles de pago y documentos


            DB::commit();
            return response()->json(['type'=>'success','title'=> 'Registro Actualizado'], 200);

        } catch (\Exception $e) {

            DB::rollback();
            return response()->json(['type'=>'error','title'=> 'Error, Intente nuevamente'], 200);

        } catch (\Throwable $e) {

            DB::rollback();
            return response()->json(['type'=>'error','title'=> 'Error, Intente nuevamente'], 200);

        }catch (\ModelNotFoundException $exception) {

            DB::rollback();
            return response()->json(['type'=>'error','title'=> 'Error, Intente nuevamente'], 200);

        }
    }


    public function urgencia(Request $request, Proyecto $proyecto)
    {
        // return $cita;
        DB::beginTransaction();

        try {

            //validamos que la urgenica que estamos enviando sea diferente para evitar el cambio de fecha inicio en nuestra bd
            if($proyecto->id_tipourgencia == $request->id_urgencia){

                return response()->json(['type' => 'success', 'title' => 'Urgencia Actual'], 200);

            }else{

                 $proyecto->id_tipourgencia   = $request->id_urgencia;
     
                  actualizarfecha_inicio($request->id_proyecto); // para actualizar la fecha inicion cuando el tipo de uregencia es cambiado
                  actualizacion_urgencia($request->id_proyecto); // para ingresar el historico de nuestra urgencia actualizada
                  
                  $proyecto->save();
                  DB::commit();
                 return response()->json(['type' => 'success', 'title' => 'Urgencia Actualizada'], 200);
            }

        } catch (\Exception $e) {

            DB::rollback();
            return response()->json(['type' => 'error', 'title' => 'Error, Intente nuevamente'], 200);
        } catch (\Throwable $e) {

            DB::rollback();
            return response()->json(['type' => 'error', 'title' => 'Error, Intente nuevamente'], 200);
        } catch (\ModelNotFoundException $exception) {

            DB::rollback();
            return response()->json(['type' => 'error', 'title' => 'Error, Intente nuevamente'], 200);
        }
    }


    public function eliminar_diligencias(Request $request, Proyecto $proyecto)
    {
        // return $cita;
        DB::beginTransaction();

        try {

            //esta funcion es creada para borrar las partidas y tramitecita en tabla pivote
            deletePartidas2($proyecto->referencia);
        
            
            $proyecto->delete();
            DB::commit();

            return response()->json(['type' => 'success', 'title' => 'Proyecto Eliminado Exitosamente'], 200);

        } catch (\Exception $e) {

            DB::rollback();
            return response()->json(['type' => 'error', 'title' => 'Error, Intente nuevamente'], 200);
        } catch (\Throwable $e) {

            DB::rollback();
            return response()->json(['type' => 'error', 'title' => 'Error, Intente nuevamente'], 200);
        } catch (\ModelNotFoundException $exception) {

            DB::rollback();
            return response()->json(['type' => 'error', 'title' => 'Error, Intente nuevamente'], 200);
        }
    }


    
    public function validar(TramiteCita $tramite_cita) // esta funcion es ocupada cuando se valida que proyecto esta bien con sus papeles y cita pagada
    {

        // $tramiteCita aca capturo el modelo del tramite/diligencia que vamos a usar para nuevo proyecto
        DB::beginTransaction();

        try {
            setResolutor($tramite_cita->referencia); //este debe hacerse hasta que se valida que papeles de pago y documentos
            
            // aca debo setear ahora a que calidad se asignara el proyecto
            
            DB::commit();
            return response()->json(['type' => 'success', 'title' => 'Proyeto Creado'], 200);
        } catch (\Exception $e) {

            DB::rollback();
            return response()->json(['type' => 'error', 'title' => 'Error, Intente nuevamente'], 200);
        } catch (\Throwable $e) {

            DB::rollback();
            return response()->json(['type' => 'error', 'title' => 'Error, Intente nuevamente'], 200);
        } catch (\ModelNotFoundException $exception) {

            DB::rollback();
            return response()->json(['type' => 'error', 'title' => 'Error, Intente nuevamente'], 200);
        }
    }

    //fin
}
