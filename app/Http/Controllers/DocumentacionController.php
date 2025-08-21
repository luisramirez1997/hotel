<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;

use Carbon\Carbon;
use App\Documentacion;
use App\Models\Cita;
use App\Models\Historico;
use App\Models\Tramite;
use Illuminate\Http\Request;
use PhpOffice\PhpWord\PhpWord;
use App\Models\TipoCita;
use Illuminate\Support\Arr;
use App\Models\Notificacion_Subsanar;
use App\Models\CitasSecundaria;
use App\Models\HistoricoProyecto;
use App\Models\HistoricoCitasSecundaria;


use DB;
use PDF;


class DocumentacionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function __construct()
    {
        $this->middleware('auth');
    }


    


    public function index()
    {

        //mando todos los tipos a excepcion de la asesoria
        $data['tipocitas']    = TipoCita::orderBy('created_at', 'DESC')->get();
        $data['proyectos']   = Proyecto::orderBy('updated_at','DESC')->paginate(8);

        return view('config.documentacion.index',$data);

        
    }
    
    public function find(Request $request)
    {

        $data['referencias'] = [1=> "Estados"];
        $data['tipo']        = TipoCita::find($request->tipo);
        $tipo           =       $data['tipo']  ;

      
        switch($tipo->id){

                    
                    case 1: //TIPO SUBSANAR
                            $data['proyectos']   = Proyecto::where('tipo_modelo',$tipo->id)
                            ->whereHas('solicitudes_aprobadas2', function($query) {
                                $query->where('status', 1); // where solicitud status 1 igual a que ya fue resuelta por alguien
                                        })

                                //sino tambien me traigo todos los proyectos pero con estos otras condiciones
                            ->orWhere( [
                                ['validacion',1], //validamos que este validado por admin
                                ['firma',1],    //validamos que ya se valido la firma de la sra sindica
                                ['tipo_modelo',$tipo->id],    //validamos que ya se valido la firma de la sra sindica
                                ])
                            ->orderBy('created_at','DESC')->paginate(4);

                            $data['proyectos_id'] = $data['proyectos']->pluck('id');
                       
                                     //validamos excepcion cuando estamos filtrando por referencia 1 osea si notificados
                                    if($request->estado == 1 && $request->search == 1  ){
                           
                                        //aca conseguiremos los proyectos que sihan sido proyectos_notificados
                                           $data['proyectos_notificados'] = proyectos_notificados_subsanar($data['proyectos_id']);

                                        //luego los mando para evitar problemas con las relaciones del previo join
                                        $data['proyectos'] = proyectos_lista($data['proyectos_notificados']);



                                    }else if($request->estado == 1 && $request->search == 0 ){ //proyectos que no han sido notificados

                                        $data['proyectos_notificados'] = proyectos_notificados_subsanar($data['proyectos_id']);
                                        $data['proyectos_no_notificados'] = array_diff( $data['proyectos_id']->toArray(), $data['proyectos_notificados']->toArray());
                                      
                                        //luego los mando para evitar problemas con las relaciones del previo join
                                         $data['proyectos'] = proyectos_lista($data['proyectos_no_notificados']);

                                    }
                            return view('config.documentacion.creacion', $data);
                        
                        break;

                    default:
                    return "Falta este caso";
                    break;

                }





    }

    public function creacion(TipoCita $tipo){

		$data['tipo']        = $tipo;
        $data['referencias'] = [1=> "Estados"];

        switch($tipo->id){

            
            case 1: //TIPO SUBSANAR
                  $data['proyectos']   = Proyecto::where('tipo_modelo',$tipo->id)
                  ->whereHas('solicitudes_aprobadas2', function($query) {
                       $query->where('status', 1); // where solicitud status 1 igual a que ya fue resuelta por alguien
                            })

                    //sino tambien me traigo todos los proyectos pero con estos otras condiciones
                  ->orWhere( [
                    ['validacion',1], //validamos que este validado por admin
                    ['firma',1],    //validamos que ya se valido la firma de la sra sindica
                    ['tipo_modelo',$tipo->id],    //validamos que ya se valido la firma de la sra sindica
                    ])
                  ->orderBy('updated_at','DESC')->pluck('id');
                    
                  $data['proyectos'] = ordenar_proyectos($data['proyectos'] );

                    return view('config.documentacion.creacion', $data);
                  
                  break;

            case 2: //TIPO retiro  2 
                    $data['proyectos']   = Proyecto::where('tipo_modelo',$tipo->id)
                    ->whereHas('solicitudes_aprobadas2', function($query) {
                         $query->where('status', 1); // where solicitud status 1 igual a que ya fue resuelta por alguien
                              })
    
                      //sino tambien me traigo todos los proyectos pero con estos otras condiciones
                      ->orWhere( [
                        ['validacion',1], //validamos que este validado por admin
                        ['firma',1],    //validamos que ya se valido la firma de la sra sindica
                        ['tipo_modelo','!=',1],    //validamos que no se de inicio el tipo modelo 1
                        ])

                    //  ->orWhere( [
                    //      ['validacion',1], //validamos que este validado por admin
                    //      ['firma',1],    //validamos que ya se valido la firma de la sra sindica
                    //      ['tipo_modelo',3],    //validamos que ya se valido la firma de la sra sindica
                    //      ])
                    ->orderBy('updated_at','DESC')->pluck('id');
                      
                    $data['proyectos'] = ordenar_proyectos($data['proyectos'] );
    
                      return view('config.documentacion.creacion', $data);
                        return "retiro";
    
                    break;

                    
                    

                  default:
                  return "Falta este caso";
                  break;
                }
                
    }



    //si ocupo
    
    public function iniciar(Cita $cita)
    {   
        $data['cita']        = $cita;
    
        $data['horas'] = Historico::select('fecha_agendada')->where('id_cita', $cita->id )
        ->where('status',1)
        ->first();// con esto puedo mandar un array de horas

        $data['diligencia'] = $cita->tramites->first();
        $data['servicio'] =  $data['diligencia']->tramite->servicio; 
 
        $data['nombre']  = 'Iniciar_Tramite_' . $cita->numero_referencia ;

        return view('config.documentacion.iniciar', $data);
    }

    //si ocupo

    public function iniciarpdf(Request $request)
    {
        
        $data['cita']        = Cita::find($request->cita);
        $cita =     $data['cita'] ;
    
        $data['horas'] = Historico::select('fecha_agendada')->where('id_cita', $cita->id )
        ->where('status',1)
        ->first();// con esto puedo mandar un array de horas

        $data['diligencia'] = $cita->tramites->first();
        $data['servicio'] =  $data['diligencia']->tramite->servicio; 

        $nombre = 'Iniciar_Tramite_' . $cita->numero_referencia . '.pdf';

        $data['nombre']  =  $nombre;
        return PDF::loadView('config.documentacion.iniciarpdf', $data)->stream($nombre);
    }

    //si ocupo
    public function notificacion_subsanar(Proyecto $proyecto){

  
        $data['proyecto'] = $proyecto;
        $data['cita'] = Cita::find($proyecto->id_cita);
  
        $data['horas'] = Historico::select('fecha_agendada')->where('id_cita',  $data['cita']->id )
        ->where('status',1)
        ->first();// con esto puedo mandar un array de horas

      return view('config.documentacion.notificacion_subsanar',$data);

    }

    //si ocupo

    public function notificacion_subsanar_pdf(Proyecto $proyecto){

        $data['proyecto'] = $proyecto;
        
        $nombre = $proyecto->referencia;


        $data['cita'] = Cita::find($proyecto->id_cita);
        $data['horas'] = Historico::select('fecha_agendada')->where('id_cita',  $data['cita']->id )
        ->where('status',1)
        ->first();// con esto puedo mandar un array de horas

      return PDF::loadView('config.documentacion.notificacion_subsanar_pdf', $data)->stream('Notificacion_Subsanar_'.$nombre.'.pdf');


    }


    


    //ocupo funcion para crear la notificacion ya que no esta la diligencia notificada
    public function observacion_no_notificada(Proyecto $proyecto)
    {
        DB::beginTransaction();
 
        try {
            $notificacion 			        = new Notificacion_Subsanar();
            $notificacion->id_proyecto 	    = $proyecto->id;
            $notificacion->id_notificador    = auth()->user()->id;
            $notificacion->save();
    
            actualizacion_notificacion( $proyecto->id); // para ingresar el histori que la diligencia ya fue notificada

            DB::commit();

            return response()->json(['type'=>'success','title'=> 'Registro notificado Exitosamente'], 200);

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
  
    //ocupo funcion para borrar la notificacion 
    public function observacion_notificada(Proyecto $proyecto)
    {
        DB::beginTransaction();
 
        try {

            //borramos en caso hayan varias notificaciones
            $notificaciones = Notificacion_Subsanar::where('id_proyecto', $proyecto->id)->get();
                foreach ($notificaciones as $value) {
                    $value->delete();
                }
    
            DB::commit();

            return response()->json(['type'=>'success','title'=> 'Registro actualizado Exitosamente'], 200);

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


    public function subsanar(Proyecto $proyecto) // recipo id de la cita que vamos a ver
    {   
        $data['proyecto']        = $proyecto;
        $data['cita']        = $proyecto->cita;

        
        $data['diligencia'] =  $data['cita']->tramites->first();
        $data['servicio'] =  $data['diligencia']->tramite->servicio; 
    
        //revisar si ya existe alguna cita

        $data['horas'] = HistoricoCitasSecundaria::select('fecha_agendada')->where('id_proyecto', $data['proyecto']->id )
        ->where('status',1)
        ->orderby('created_at','DESC')
        ->first();// con esto puedo mandar un array de horas

        // return $data;


        return view('config.documentacion.subsanar', $data);
    }

    public function subsanarpdf(Request $request)
    {

        $data['proyecto']        = Proyecto::find($request->proyecto);
        $proyecto =     $data['proyecto'] ;
        $data['cita']        = $proyecto->cita;
        $cita =    $data['cita'];
 
        
        $data['horas'] = HistoricoCitasSecundaria::select('fecha_agendada')->where('id_proyecto', $data['proyecto']->id )
        ->where('status',1)
        ->orderby('created_at','DESC')
        ->first();// con esto puedo mandar un array de horas


        $data['diligencia'] = $cita->tramites->first();
        $data['servicio'] =  $data['diligencia']->tramite->servicio; 

        $nombre = 'Subsanacion_Tramite' . $proyecto->referencia . '.pdf';

        //me falta crear el archivo pdf para mostrar el pdf
        return PDF::loadView('config.documentacion.subsanarpdf', $data)->stream($nombre);
    }



        //esta funcion estoy utilizando para agendar o reagendar las citas secundarias (inicio  y retiro de diligencias)
    public function agendar_citasecundaria(Request $request)
    {
        
        // return $request;
        $data['tipo_cita'] = $request->tipo_cita; //1 subsanar / 2 retiro
        $data['proyecto'] = Proyecto::find($request->id_proyecto);

        //consulto si el ultimo historico de este proyecto para guardar en caso es una reagendacion 
            // if($data['proyecto']->historico->last()->id_estadohistorico != 20) {
            //     actualizacion_reagenda($data['proyecto']->id);  
            // }

        $data['cita_inicial'] = $data['proyecto']->cita; //consigo la info de la cita inicial
        $data['cita_secundaria'] = CitasSecundaria::where('id_proyecto',$data['proyecto']->id)
        ->where('id_tipocita', $data['tipo_cita'])->first(); //get citas de subsanar

        $a = validarDisponibilidad2($request->fecha_agendada, $request->hora); // VER SI YA HAY CITAS SUBSANAR/RETIRO PARA ESE DIA Y HORA
        $b = validarDisponibilidad($request->fecha_agendada, $request->hora); // VER SI YA HAY CITAS INICAR TRAMITE PARA ESE DIA Y HORA

        if ($a->count() || $b->count()) { // valido que el codigo pregunte si ya hay una cita agendada ese dia y hora
            $request->session()->flash('alert-error', 'Intenta cambiando de hora');
            return redirect()->back();
        }

                //añadimos al historico del proyecto que se esta reagendando este proyecto para una cita de subsanar
                actualizacion_reagenda($data['proyecto']->id);  
              

                //validamos que no haya una cita existente para subsanar este proyecto
            if($data['cita_secundaria']){

                             //cambiaremos el estado de los historicos en caso ya existan citas previas para subsanar
                             setHistoricos2($data['cita_secundaria']->id); 

                    //guardamos un historico solamente
                    $cita_secundaria_historico                            = new HistoricoCitasSecundaria();
                    $cita_secundaria_historico->id_cita_secundaria                   = $data['cita_secundaria']->id; //obtengo el id de la cita original
                    $cita_secundaria_historico->id_proyecto                   = $request->id_proyecto;
                    $cita_secundaria_historico->fecha_agendada            = $request->fecha_agendada . " " . $request->hora;
                    $cita_secundaria_historico->hora                       = $request->hora;
                    $cita_secundaria_historico->description               = "Cita  Secundaria agendada";
                    $cita_secundaria_historico->save();

                    
                
            }else{
                    //no hay cita secundaria previa para subsanar o retirar , so creamos una cita y un historico 
                    $cita_secundaria                            = new CitasSecundaria();
                    $cita_secundaria->id_tipocita                   = $data['tipo_cita']; //1 de tipo subsanar // 2 retiro
                    $cita_secundaria->id_estado                   = 2; //2 de agendado
                    $cita_secundaria->id_ingresadaby                   = auth()->user()->id;
                    $cita_secundaria->id_proyecto                   = $request->id_proyecto;
                    $cita_secundaria->numero_referencia         = num_referencia();
                    $cita_secundaria->save();

                    $cita_secundaria_historico                            = new HistoricoCitasSecundaria();
                    $cita_secundaria_historico->id_cita_secundaria        =  $cita_secundaria->id; //agarro el id de la cita recien creada
                    $cita_secundaria_historico->id_proyecto                = $request->id_proyecto;
                    $cita_secundaria_historico->fecha_agendada            = $request->fecha_agendada . " " . $request->hora;
                    $cita_secundaria_historico->hora                       = $request->hora;
                    $cita_secundaria_historico->description               = "Cita  Secundaria agendada";
                    $cita_secundaria_historico->save();
            }

          

             $request->session()->flash('alert-success', 'Registro Exitoso');
             return redirect()->back();

    }

    public function cita_enviada(CitasSecundaria $cita_secundaria){
        DB::beginTransaction();
 
        try {
            $cita_secundaria->notificacion   = 1;
            $cita_secundaria->save();
    
            DB::commit();

            return response()->json(['type'=>'success','title'=> 'Registo Actualizado Exitosamente'], 200);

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

    
    public function cita_noenviada(CitasSecundaria $cita_secundaria){
        DB::beginTransaction();
 
        try {
            $cita_secundaria->notificacion   = 0;
            $cita_secundaria->save();


            DB::commit();

            return response()->json(['type'=>'success','title'=> 'Registo Actualizado Exitosamente'], 200);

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


    public function fin_citasecundaria(CitasSecundaria $cita_secundaria){

        DB::beginTransaction();
 
        try {
            $cita_secundaria->id_estado   = 3; //dejamos cita como finalizada
            $cita_secundaria->save();
    
            // cambiamos el valor del proyecto porque fue subsanado 
            $proyecto = Proyecto::find($cita_secundaria->id_proyecto);
            $proyecto->firma = null;
            $proyecto->validacion = null;
            $proyecto->save();
    
            //vemos tipo de modelo
            if($proyecto->tipo_modelo == 1){
                $estado_terminado = 11; //porque finalizao subsanacion
            }else{
                $estado_terminado = 3; //porque finalizao el retiro de las diligencias

            }

           //usamos funcion para cuando termina nuestra cita de subsanacion  
	        //posiblemente luego sea un for porque abre subsanado varios proyectos
                //Y cambiara segun termino cita de subsanar o de retiro

	            $historico                          	 	 = new HistoricoProyecto();
	            $historico->id_proyecto                      = $cita_secundaria->id_proyecto;
	            $historico->id_user            				 = auth()->user()->id;
	            $historico->id_estadohistorico               = $estado_terminado; 
                    
	            $historico->save();


                
            DB::commit();

            // $request->session()->flash('alert-success', 'Cita Finalizada Exitosamente');

            // return redirect('/proyectos/individual/'. $proyecto->id);

            return response()->json(['type'=>'success','title'=> 'Cita Finalizada Exitosamente'], 200);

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

    public function nofin_citasecundaria(CitasSecundaria $cita_secundaria){

        DB::beginTransaction();
 
        try {
            $cita_secundaria->id_estado   = 2; //Agendada
            $cita_secundaria->save();
    
          // cambiamos el valor del proyecto porque NO fue subsanado o retirado aun
          $proyecto = Proyecto::find($cita_secundaria->id_proyecto);
          $proyecto->firma = 1;
          $proyecto->validacion = 1;
          $proyecto->save();

            DB::commit();

            return response()->json(['type'=>'success','title'=> 'Cita Actualizada Exitosamente'], 200);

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


    public function destroy(CitasSecundaria $cita_secundaria)
    {
        DB::beginTransaction();

        try {

            $cita_secundaria->delete();
            DB::commit();

            return response()->json(['type' => 'success', 'title' => 'Registro Eliminado Exitosamente'], 200);

            //    $request->session()->flash('alert-success', 'Registro Ingresado Exitosamente');

            return redirect()->back();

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
    public function retirar(Proyecto $proyecto)
    {   
        $data['proyecto']        = $proyecto;
        $data['cita']        = $proyecto->cita;

        
        $data['diligencia'] =  $data['cita']->tramites->first();
        $data['servicio'] =  $data['diligencia']->tramite->servicio; 
    
        //revisar si ya existe alguna cita

        $data['horas'] = HistoricoCitasSecundaria::select('fecha_agendada')->where('id_proyecto', $data['proyecto']->id )
        ->where('status',1)
        ->orderby('created_at','DESC')
        ->first();// con esto puedo mandar un array de horas

        // return $data;
        return view('config.documentacion.retirar', $data);
    }

    public function retirarpdf(Request $request)
    {

                $data['proyecto']        = Proyecto::find($request->id_proyecto);
            
                //cita original para sacar datos de ella
                $data['cita']        =  $data['proyecto']->cita;
                $cita = $data['cita'] ;

               $data['horas'] = HistoricoCitasSecundaria::select('fecha_agendada')
               ->where('id_proyecto',  $data['proyecto']->id )
               ->where('status',1)
               ->first();// con esto puedo mandar un array de horas
            
               $data['diligencia'] =  $data['cita']->tramites->first();
               $data['servicio'] =  $data['diligencia']->tramite->servicio; 
        

        $nombre = 'Retiro_Tramite' . $cita->numero_referencia . '.pdf';
        return PDF::loadView('config.documentacion.retirarpdf', $data)->stream($nombre);

    }
    
}
