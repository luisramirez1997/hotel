<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Proyecto;
use App\User;
use App\Models\Cita;
use App\Models\Observaciones;
use App\Models\TramiteCita;
use App\Models\HistoricoProyecto;
use App\Models\Partida;
use App\Models\Estado;
use Carbon\Carbon;

use DB; 
use PDF; 


class ModelosController extends Controller
{
    //

    //todos tienen la misma vista y pdf solo cambio articulos dinamicamente
    public function observar(Proyecto $proyecto)
    {          


                $data['proyecto']        = $proyecto;
                $data['mi_tramite']        = TramiteCita::where('referencia',$proyecto->referencia)->first();
                $data['partida']  =  Partida::where('tramite_referencia',$proyecto->referencia)
                ->where('principal',1) //traigo solo la partida principal
                ->first();


                // $data['asunto']        = 
                if($data['mi_tramite']->tramite->id_servicio == 1){
                    $data['asunto']        = "DILIGENCIAS DE RECTIFICACION DE PARTIDA DE "  ; 
                }else{
                    $data['asunto']        = "DILIGENCIAS SUBSIDIARIAS DE PARTIDA DE "  ; 
                }



      
                //switch para ver que articulos necesita el pdf
                switch ($proyecto->id_servicio) {
                    case 1:  //servicio de rectificacion  1 (nacimiento, defuncion ,matrimonio) todos tiene el mismo articulo
                        $data['articulos_inferior']        = " 11";
                        $data['articulos_superior']        = " 11";
                        break;
                    
                    case 2:  // servicio de subsidiarios 2 (nacimiento y defuncion)

                        if( $data['mi_tramite']->id_tramite == 5){ // si es nacimiento

                            $data['articulos_superior']        = " 12";
                            $data['articulos_inferior']        = " 11 y 12";
                        }else if($data['mi_tramite']->id_tramite == 6){ // si es defuncion

                            $data['articulos_superior']        = " 12 y 13";
                            $data['articulos_inferior']        = " 11 ,12 y 13";
                        }
                        break;
              
                }
              


                return view('config.proyectos.observar', $data);
                

    }



    public function observacionpdf(Request $request)
    {


        $data['fecha_resolucion'] = $request->fecha_resolucion;
        $data['email_sindica'] = $request->email_sindica;
        $data['numero_referencia'] = $request->numero_referencia;
        $data['apoderado'] = $request->apoderado;
        

        $data['proyecto'] = Proyecto::findorFail($request->id_proyecto);
        $data['mi_tramite']        = TramiteCita::where('referencia',$data['proyecto']->referencia)->first();

        if($data['mi_tramite']->tramite->id_servicio == 1){
            $data['asunto']        = "DILIGENCIAS DE RECTIFICACION DE PARTIDA DE "  ; 
        }else{
            $data['asunto']        = "DILIGENCIAS SUBSIDIARIAS DE PARTIDA DE "  ; 
        }
        

        $data['mis_observaciones'] = $request->mis_observaciones;
        $data['espacios'] = $request->espacios;
        $data['espacios2'] = $request->espacios2;



          //switch para ver que articulos necesita el pdf
          switch ( $data['proyecto']->id_servicio) {
            case 1:  //servicio de rectificacion  1 (nacimiento, defuncion ,matrimonio) todos tiene el mismo articulo
                $data['articulos_inferior']        = " 11";
                $data['articulos_superior']        = " 11";
                break;
            
            case 2:  // servicio de subsidiarios 2 (nacimiento y defuncion)

                if( $data['mi_tramite']->id_tramite == 5){ // si es nacimiento

                    $data['articulos_superior']        = " 12";
                    $data['articulos_inferior']        = " 11 y 12";
                }else if($data['mi_tramite']->id_tramite == 6){ // si es defuncion

                    $data['articulos_superior']        = " 12 y 13";
                    $data['articulos_inferior']        = " 11 ,12 y 13";
                }
                break;
      
        }


        $nombrepdf = 'Diligencia_observada_'.$data['proyecto']->referencia;
        return PDF::loadView('config.proyectos.observacionpdf', $data)->stream($nombrepdf);

    }


    public function resuelto(Proyecto $proyecto)
    {   

        $data['proyecto']        = $proyecto;
        $data['partida']  =  Partida::where('tramite_referencia',$proyecto->referencia)
        ->where('principal',1) //traigo solo la partida principal
        ->first();

        $data['mi_tramite']        = TramiteCita::where('referencia',$proyecto->referencia)->first();




        //switch para ver que articulos necesita el pdf
        switch ( $proyecto->id_servicio) {
            case 1:  //servicio de rectificacion  1 (nacimiento, defuncion ,matrimonio) todos tiene el mismo articulo
                    return view('config.proyectos.resuelto_rectificacion', $data);

                break;
            
            case 2:  // servicio de subsidiarios 2 (nacimiento y defuncion)

                if( $data['mi_tramite']->id_tramite == 5){ // si es nacimiento

                    return view('config.proyectos.resuelto_subsidiaria_nacimiento', $data);

                }else if($data['mi_tramite']->id_tramite == 6){ // si es defuncion

                    return view('config.proyectos.resuelto_subsidiaria_defuncion', $data);

                }
                break;

        }


     

    }
    public function resueltopdf(Request $request)
    {
        // return $request;
      
        $data['proyecto'] = Proyecto::findorFail($request->id_proyecto);
        $data['espacios'] = $request->espacios;
        $data['espacios1'] = $request->espacios;
        $data['espacios2'] = $request->espacios2;
        $data['espacios3'] = $request->espacios3;
        $data['espacios4'] = $request->espacios4;

        $data['partida']  =  Partida::where('tramite_referencia',$data['proyecto']->referencia)
        ->where('principal',1) //traigo solo la partida principal
        ->first();

        $data['mi_tramite']        = TramiteCita::where('referencia',$data['proyecto']->referencia)->first();
        $nombrepdf = 'Diligencia_Resuelta'.$data['proyecto']->referencia;


            //switch para ver que articulos necesita el pdf
            switch ( $data['proyecto']->id_servicio) {
                case 1:  //servicio de rectificacion  1 (nacimiento, defuncion ,matrimonio) todos tiene el mismo articulo
                        $data['correcto'] = $request->correcto;
                        $data['incorrecto'] = $request->incorrecto;
                        $data['mis_observaciones'] = $request->mis_observaciones;
                      
                        return PDF::loadView('config.proyectos.resuelto_rectificacion_pdf', $data)->stream($nombrepdf);
                    break;
                
                case 2:  // servicio de subsidiarios 2 (nacimiento y defuncion)

                    if( $data['mi_tramite']->id_tramite == 5){ // si es nacimiento
                        return PDF::loadView('config.proyectos.resuelto_subsidiario_nacimiento_pdf', $data)->stream($nombrepdf);
                        
                    }else if($data['mi_tramite']->id_tramite == 6){ // si es defuncion

                        return PDF::loadView('config.proyectos.resuelto_subsidiario_defuncion_pdf', $data)->stream($nombrepdf);
                    
                    }
                    break;

            }


           //return PDF::loadView('config.proyectos.observacionpdf', $data)->stream($nombrepdf);


    }



    public function oposicion(Proyecto $proyecto)
    {   
        

            $data['proyecto']        = $proyecto;
            $data['partida']  =  Partida::where('tramite_referencia',$proyecto->referencia)
            ->where('principal',1) //traigo solo la partida principal
            ->first();

            $data['mi_tramite']        = TramiteCita::where('referencia',$data['proyecto']->referencia)->first();


            $data['hora'] = " a las " . numero_letra(date('H')) . " horas " . numero_letra(date('i')) ." minutos " ;
            $data['fecha'] = " del dia " . dia() . " del mes de " . mes() . " del año " .anio() . ".";
            $data['fecha_resolucion']  =  $data['hora'] .  $data['fecha'] ;


          //switch para ver que articulos necesita el pdf
        switch ( $data['proyecto']->id_servicio) {
            case 1:  //servicio de rectificacion  1 (nacimiento, defuncion ,matrimonio) todos tiene el mismo articulo

                return view('config.proyectos.oposicion_rectificacion', $data);
                break;


            
            case 2:  // servicio de subsidiarios 2 (nacimiento y defuncion)

                if( $data['mi_tramite']->id_tramite == 5){ // si es nacimiento

                    return view('config.proyectos.oposicion_subsidiario', $data);

                   
                }else if($data['mi_tramite']->id_tramite == 6){ // si es defuncion
                    return view('config.proyectos.oposicion_subsidiario', $data);
                  
                }
                break;
      
        }


    }


    public function oposicionpdf(Request $request)
    {
        // return $request;
        $data['espacios1'] = $request->espacios1;
        $data['espacios2'] = $request->espacios2;
        $data['espacios3'] = $request->espacios3;
        $data['espacios4'] = $request->espacios4;

        $data['proyecto']= Proyecto::find($request->id_proyecto);
        $nombrepdf = 'Diligencia_Oposicion_'.$data['proyecto']->referencia;

        $data['partida']  =  Partida::where('tramite_referencia', $data['proyecto']->referencia)
        ->where('principal',1) //traigo solo la partida principal
        ->first();

        $data['mi_tramite']        = TramiteCita::where('referencia',$data['proyecto']->referencia)->first();

                  //switch para ver que articulos necesita el pdf
                  switch ( $data['proyecto']->id_servicio) {
                    case 1:  //servicio de rectificacion  1 (nacimiento, defuncion ,matrimonio) todos tiene el mismo articulo 
                        
                        //1 si el idp pdf es 1 es xq es parte inicial
                        if ($request->id_pdf == 1) {
                            # code...
                                $data['hora_resolucion']= $request->hora_resolucion;
                                $data['fecha_resolucion']= $request->fecha_resolucion;
                                $data['interesado']= $request->interesado;
                                $data['compadecer']= $request->compadecer;
                                $data['analisis']= $request->analisis;
            
                                $data['tipo_poder']= $request->tipo_poder;
                                $data['nombre_correcto']= $request->nombre_correcto;
                                $data['forma_correcto']= $request->forma_correcto;
                                $data['forma_incorrecto']= $request->forma_incorrecto;
                                $data['fundamento']= $request->fundamento;


                                $data['mis_folios'] = $request->mis_folios;

                                return PDF::loadView('config.proyectos.oposicion_rectificacion_pdf', $data)->stream($nombrepdf);
                            }else{

                                //2 si el idp pdf es 2 es xq es parte final 

                                $data['hora_resolucion']= $request->hora_resolucion;
                                $data['fecha_resolucion']= $request->fecha_resolucion;
                                $data['interesado']= $request->interesado;

                                // return "ultima pagina view";
                                return PDF::loadView('config.proyectos.oposicion_rectificacion_pdf2', $data)->stream($nombrepdf);

                            }

                        break;
                    
                    case 2:  // servicio de subsidiarios 2 (nacimiento y defuncion)
        
                        
                        //1 si el idp pdf es 1 es xq es parte inicial
                        if ($request->id_pdf == 1) {


                            $data['hora_resolucion']= $request->hora_resolucion;
                            $data['fecha_resolucion']= $request->fecha_resolucion;
                            $data['interesado']= $request->interesado;
                            $data['compadecer']= $request->compadecer;
                            $data['analisis']= $request->analisis;
        
                            $data['tipo_poder']= $request->tipo_poder;
                            $data['nombre_correcto']= $request->nombre_correcto;
                            $data['forma_correcto']= $request->forma_correcto;
                            $data['forma_incorrecto']= $request->forma_incorrecto;
                            $data['fundamento']= $request->fundamento;

                            $data['mis_folios'] = $request->mis_folios;

                              return PDF::loadView('config.proyectos.oposicion_subsidiario_pdf', $data)->stream($nombrepdf);

                        }else{

                                 //2 si el idp pdf es 2 es xq es parte fin  
                                 $data['hora_resolucion']= $request->hora_resolucion;
                                 $data['fecha_resolucion']= $request->fecha_resolucion;
                                 $data['interesado']= $request->interesado;

                                return PDF::loadView('config.proyectos.oposicion_rectificacion_pdf2', $data)->stream($nombrepdf);

                        }
                      
                        break;
              
                }



    
        
        // return $data;


        
    }


    
    public function store_partida(Request $request)
    {


        DB::beginTransaction();
       
        try {
//          //seteamos las otras partidas como secundarias
            setPartidasSecundarias2($request->referencia);

                $partida                            = new Partida();
                // $partida->id_tramite                 = $request->referencia;
                $partida->nombre_segun_partida       = $request->nombre_segun_partida;
                $partida->npartida                   = $request->id_npartida;
                $partida->libro                      = $request->libro;
                $partida->folio                      = $request->folio;
                $partida->anio                       = $request->anio;
                $partida->description                = $request->description;
                // $partida->id_cita                    = $request->id_cita;
                $partida->tramite_referencia         = $request->referencia;
                $partida->last_modified              = auth()->user()->id;
                $partida->principal               = 1;
                $partida->save();

            DB::commit();

            $request->session()->flash('alert-success', 'Partida Ingresada Exitosamente');
            // return redirect('partidas');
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

    public function update_partida2(Request $request)
    {


        $proyecto = Proyecto::find($request->id_proyecto);

        $data['mi_tramite']        = TramiteCita::where('referencia',$proyecto->referencia)->first();

        if(empty($request->id_partida)){
            DB::beginTransaction();
       
            try {
    // 
                    $partida                            = new Partida();
                    $partida->id_tramite                 =  $data['mi_tramite']->id_tramite ;//tramite que se tiene el proyecto actual

                    $partida->nombre_segun_partida       = $request->nombre_segun_partida;
                    $partida->npartida                   = $request->id_npartida;
                    $partida->libro                      = $request->libro;
                    $partida->folio                      = $request->folio;
                    $partida->anio                       = $request->anio;

                    $partida->description                = $request->description;

                    $partida->id_cita                    = $proyecto->id_cita;
                    $partida->tramite_referencia         = $proyecto->referencia;


                    $partida->last_modified              = auth()->user()->id;
                    $partida->principal                 = 1; //dejamos 1 porque no habia partida anteriormente
    
    
                    $partida->save();
    
                DB::commit();
    
                $request->session()->flash('alert-success', 'Partida Ingresada Exitosamente');
                // return redirect('partidas');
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
        }else{

            // solo actualizamos datos de partida
            DB::beginTransaction();
       
            try {
                $partida = Partida::find($request->id_partida);


                $partida->nombre_segun_partida       = $request->nombre_segun_partida;
                $partida->npartida                   = $request->id_npartida;
                $partida->libro                      = $request->libro;
                $partida->folio                      = $request->folio;
                $partida->anio                       = $request->anio;
                $partida->description                = $request->description;
                $partida->last_modified              = auth()->user()->id;


                $partida->save();
                DB::commit();
            
                $request->session()->flash('alert-success', 'Partida Actualizada Exitosamente');
                // return redirect('partidas');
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
    }

    public function update_partida(Request $request, Partida $partida)
    {

        return 1;

        DB::beginTransaction();
 
        try {
            $partida->nombre_segun_partida     = $request->nombre_segun_partida;
            $partida->npartida                      = $request->id_npartida;
            $partida->libro  = $request->libro;
            $partida->folio  = $request->folio;
            $partida->anio  = $request->anio;
            $partida->description  = $request->description;
            $partida->last_modified = auth()->user()->id;


            $partida->save();
            
            DB::commit();

            $request->session()->flash('alert-success', 'Partida Actualizada Exitosamente');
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






}
