<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cita;
use App\User;
use App\Models\Tramite;
use App\Models\Rol;
use App\Models\Estado;
use App\Models\Documento;
use App\Models\TipoCita;
use App\Models\Historico;
use App\Models\AsignacionCita;
use App\Models\ComentarioCita;
use App\Models\TramiteCita;
use App\Models\Partida;
use App\Models\UserRol;
use App\Models\TipoUrgencia;
use App\Models\CitasSecundaria;
use App\Models\HistoricoCitasSecundaria;


use DB;
use Carbon;


class CitasController extends Controller
{


    public function index()
    {
                     $data['citas']        = Cita::whereIn('id_estado', [1, 2])->get();// solo jalamamos citas que tengan estado de solicitada y agendada
                     $data['referencias'] = [1=> "Notificadas", 2=> "Estado Cita"];
                     $data['otros']        = Cita::where('id_tipocita', 2)->count();
                     $data['tipocitas']    = TipoCita::orderBy('created_at', 'asc')->paginate(10);
                     $data['hoy']  = Carbon\Carbon::now();
                     $data['estados']    = Estado::where('tipo', 1)->where('status', 1)->pluck('name', 'id');
            
                     $data['js']          = Cita::select('citas.id','citas.description','citas.id_tipocita',
                     'citas.numero_referencia','historicos.fecha_agendada')
                     ->join('historicos','historicos.id_cita','citas.id')   
                     //solo traigo citas del ultimos 2 meses y proximos 2 meses 
                     ->where('historicos.status',1)   
                     ->whereMonth('historicos.fecha_agendada','<=',$data['hoy']->addDay(60))
                    ->whereMonth('historicos.fecha_agendada','>=',$data['hoy']->subDay(60) )
                   ->where('citas.id_estado','!=', 3) //traemos citas que no esten finalizadas
                    ->orderBy('citas.created_at','DESC')
                    ->with('tramites')
                     ->get();               

                    //  return $data['js']   ;

                     ///citas_secundarias
                     $data['js2']          = CitasSecundaria::select('citas_secundarias.id','citas_secundarias.id_tipocita',
                     'citas_secundarias.numero_referencia','historico_citas_secundarias.fecha_agendada')
                     ->join('historico_citas_secundarias','historico_citas_secundarias.id_cita_secundaria','citas_secundarias.id')   
                     //solo traigo citas del ultimos 2 meses y proximos 2 meses 
                     ->whereMonth('historico_citas_secundarias.fecha_agendada','<=',$data['hoy']->addDay(60))
                     ->whereMonth('historico_citas_secundarias.fecha_agendada','>=',$data['hoy']->subDay(60))
                     
                     ->where('historico_citas_secundarias.status',1)   
                    ->where('citas_secundarias.id_estado','!=', 3) //traemos citas que no esten finalizadas
                     ->orderBy('citas_secundarias.created_at','DESC')
                     //->with('tramites')
                     ->get();               

                    //  return $date;


             //ESTE SWITCH ESTA VACIO PERO ME PUEDE SERVIR EN CASO QUIERA ESPECIFICAR DATOS DISTINTOS SEGUN EL ROL
                switch (auth()->user()->id_rol) {
                    case 1: //SUPER ADMIN
                        break;

                    case 2:   // rol de administrador
                        break;

                    case 3: // ROL NOTIFICADOR
                        break;

                    case 4: // ROL RECEPCIONISTA
                        break;
                }
        return view('config.citas.index', $data);

    }
    

    // recipo id del tipo de cita que seleccione y el $id segun estado de la cita 1 solicidata y 2 agendada
    public function detallecitasver(TipoCita $tipo, $id) 
    {

        $data['estado_cita'] = $id;
        $data['tipo']        = $tipo;
        $data['referencias'] = [1=> "Notificadas", 2=> "Estado Cita"];

        switch($tipo->id){

            case 4:  //INICIAR TRAMITE
                $data['citas']       = Cita::where('id_tipocita', $tipo->id)
               ->where('id_estado',$id)
                ->orderBy('id_estado', 'ASC')
                ->orderBy('created_at', 'DESC')->paginate(10);

                 break;

            case 3:  //INICIAR TRAMITE
                $data['citas']       = Cita::where('id_tipocita', $tipo->id)
               ->where('id_estado',$id)
                ->orderBy('id_estado', 'ASC')
                ->orderBy('created_at', 'DESC')->paginate(10);

                 break;

            case 2:  //INICIAR TRAMITE
                $data['citas']       = CitasSecundaria::where('id_tipocita', $tipo->id)
                ->where('id_estado',$id)
                 ->orderBy('id_estado', 'ASC')
                 ->orderBy('created_at', 'DESC')->paginate(10);

                break;
                 
            case 1: //TIPO SUBSANAR
                $data['citas']       = CitasSecundaria::where('id_tipocita', $tipo->id)
                ->where('id_estado',$id)
                 ->orderBy('id_estado', 'ASC')
                 ->orderBy('created_at', 'DESC')->paginate(10);

                  break;

             default:
             return "Falta este caso";
             break;

             
            }

            // return $data;
            return view('config.citas.detallecitas', $data);
    }

    

    // public function detallecitas(TipoCita $tipo) // recipo id del tipo de cita que seleccione
    // {
    //     // return $tipo;

    //     $data['tipo']        = $tipo;
    //     $data['citas']       = Cita::where('id_tipocita', $tipo->id)
    //     ->orderBy('id_estado', 'ASC')
        
    //     ->orderBy('created_at', 'DESC')->paginate(10);

    //     return view('config.citas.detallecitas', $data);
    // }


    public function detalleunico(Cita $cita) // recipo id de la cita que vamos a ver
    {
     

        if (count(permiso($cita->id)) > 0 && auth()->user()->id_rol == 5) {
            return redirect()->back();
        }
        $data['cita']        = $cita;
        $data['estados']    = Estado::where('tipo', 1)->where('status', 1)->pluck('name', 'id');
        $data['resolutores']    = User::where('id_rol', 5)->where('status', 1)->pluck('name', 'id'); //aca jalo solo los resolutores
        $data['comentarios']  =  ComentarioCita::where('id_cita', $cita->id)->orderBy('created_at', 'DESC')->get();
        $data['documentos']  =  Documento::where('id_cita', $cita->id)->orderBy('created_at', 'DESC')->get();
        $data['partidas']  =  Partida::where('id_cita', $cita->id)->where('status',1)->orderBy('created_at', 'DESC')->get();
        $data['horas'] = Historico::select('fecha_agendada')->pluck('fecha_agendada'); // con esto puedo mandar un array de horas

        //envio tramites a la vista detalleunico
        $data['mis_tramites']  =  TramiteCita::where('id_cita', $cita->id)->orderBy('created_at', 'ASC')->get();
        
        //tramites que tiene registrados actualmente
        $data['tramites_cita']  =  TramiteCita::where('id_cita', $cita->id)->pluck('referencia','id');



            //envio tramites al modal en forma de array
        $data['tramites'] = Tramite::select('tramites.name', 'tramites.id')
            ->Join('tramite_citas', 'tramite_citas.id_tramite', 'tramites.id')
            ->where([
                ['tramite_citas.id_cita', $cita->id],
                ['tramites.status', 1],
            ])->pluck('name', 'id');



        // envio todos los tramites disponibles para agregar ala cita
        $data['all_tramites'] = Tramite::where('status',1)->pluck('name','id');


        // return $data; 
        return view('config.citas.detalleunico', $data);
    }



    public function find(Request $request)
    {

        // return $request;
        switch (auth()->user()->id_rol) {
            case 1:
                $data['citas']  = Cita::Search($request->search)->orderBy('created_at', 'DESC')->paginate(10);
                $data['citas_secundarias']  = CitasSecundaria::Search($request->search)->orderBy('created_at', 'DESC')->paginate(10);

                $data['tipocitas']    = TipoCita::orderBy('created_at', 'DESC')->paginate(10);
                $data['otros']        = Cita::where('id_tipocita', 2)->count();
                $data['estados']    = Estado::where('tipo', 1)->where('status', 1)->pluck('name', 'id');
                $data['referencias'] = [1=> "Notificadas", 2=> "Estado Cita"];
         
                return view('config.citas.recepcionista.index', $data);

                break;

            case 2:   // rol de administrador
                $data['citas']  = Cita::Search($request->search)->orderBy('created_at', 'DESC')->paginate(5);
                $data['citas_secundarias']  = CitasSecundaria::Search($request->search)->orderBy('created_at', 'DESC')->paginate(10);

                $data['referencias'] = [1=> "Notificadas", 2=> "Estado Cita"];

                $data['tipocitas']    = TipoCita::orderBy('created_at', 'DESC')->paginate(10);
                $data['otros']        = Cita::where('id_tipocita', 2)->count();
                $data['estados']    = Estado::where('tipo', 1)->where('status', 1)->pluck('name', 'id');
              
                return view('config.citas.recepcionista.index', $data);
                break;


            case 3: // ROL NOTIFICADOR
                $data['citas']  = Cita::Search($request->search)->orderBy('created_at', 'DESC')->paginate(5);
                $data['citas_secundarias']  = CitasSecundaria::Search($request->search)->orderBy('created_at', 'DESC')->paginate(10);

                $data['referencias'] = [1=> "Notificadas", 2=> "Estado Cita"];

                $data['tipocitas']    = TipoCita::orderBy('created_at', 'DESC')->paginate(10);
                $data['otros']        = Cita::where('id_tipocita', 2)->count();
                $data['estados']    = Estado::where('tipo', 1)->where('status', 1)->pluck('name', 'id');
               
                return view('config.citas.recepcionista.index', $data);

                break;

            case 4: // ROL RECEPCIONISTA
                $data['citas']  = Cita::Search($request->search)->orderBy('created_at', 'DESC')->paginate(5);
                $data['citas_secundarias']  = CitasSecundaria::Search($request->search)->orderBy('created_at', 'DESC')->paginate(10);

                $data['tipocitas']    = TipoCita::orderBy('created_at', 'DESC')->paginate(10);
                $data['otros']        = Cita::where('id_tipocita', 2)->count();
                $data['estados']    = Estado::where('tipo', 1)->where('status', 1)->pluck('name', 'id');
                $data['referencias'] = [1=> "Notificadas", 2=> "Estado Cita"];
              
                return view('config.citas.recepcionista.index', $data);
                break;


            case 5: // ROL RESOLUTOR JURIDICO
                $data['citas']  = Cita::Search($request->search)->orderBy('created_at', 'DESC')->paginate(5);
                $data['citas_secundarias']  = CitasSecundaria::Search($request->search)->orderBy('created_at', 'DESC')->paginate(10);

                $data['tipocitas']    = TipoCita::orderBy('created_at', 'DESC')->paginate(10);
                $data['otros']        = Cita::where('id_tipocita', 2)->count();
                $data['estados']    = Estado::where('tipo', 1)->where('status', 1)->pluck('name', 'id');
                $data['referencias'] = [1=> "Notificadas", 2=> "Estado Cita"];
               
                return view('config.citas.recepcionista.index', $data);
                break;
        }
    }




    public function filtro(Request $request){

        $inicio = $request->inicio;
        $fin = $request->fin;
        $data['tipo'] = TipoCita::find($request->tipo_cita);
        $data['estado_cita'] = $request->estado_cita;
        $data['referencias'] = [1=> "Notificadas", 2=> "Estado Cita"];


        if($inicio){ //sirve solo para ver si viene con fechas o no y asi filtrar por fechas when needed

                        switch($data['tipo']->id){

                            case 4: //iniciar citas
                                    $data['filtradas'] = Historico::where('status',1)
                                    ->whereDate('fecha_agendada', '>=', $inicio)  //citas mayores o iguales ala fecha de inicio
                                    ->whereDate('fecha_agendada', '<=', $fin)   // citas menores o igual ala fecha fin
                                    ->pluck('id_cita'); //obtengo solo las citas

                                    $data['citas']        = Cita::whereIn('id',$data['filtradas'])->orderBy('created_at', 'DESC')->paginate(5);

                                break;
                            
                            case 1: //subsanar citas
                
                                    $data['filtradas'] = HistoricoCitasSecundaria::where('status',1)
                                    ->whereDate('fecha_agendada', '>=', $inicio)  //citas mayores o iguales ala fecha de inicio
                                    ->whereDate('fecha_agendada', '<=', $fin)   // citas menores o igual ala fecha fin
                                    ->pluck('id_cita_secundaria'); //obtengo solo las citas
                                
                                    $data['citas'] = CitasSecundaria::whereIn('id',$data['filtradas'])->orderBy('created_at', 'DESC')->paginate(5);

                                break;
                
                        }
        }else{ //verifico entonces que no viene fecha so busco por la referencia que coloco en el modal


                         switch($data['tipo']->id){

                             case 4: //iniciar citas

                                        switch( $request->referencia_id ){ 
                                            case 1: // buscando por estado de la notificacion
                                                $data['citas']  = Cita::where('notificacion',$request->search)->orderBy('created_at', 'DESC')->paginate(5);
                                                break;
                                            
                                            case 2: // buscando por estado de la cita finalizada
                                                $data['citas']  = Cita::where('pagada',$request->search)->orderBy('created_at', 'DESC')->paginate(5);
                                                break;
                                              }
                                 
                                 break;

                             case 1: //subsanar citas

                                            switch( $request->referencia_id ){ 
                                                case 1: // buscando por estado de la notificacion
                                                    $data['citas']  = CitasSecundaria::where('notificacion',$request->search)->orderBy('created_at', 'DESC')->paginate(5);
                                                    break;
                                                
                                                case 2: // buscando por estado de la cita finalizada
                                                    //veo status si esta finalizada o no esta cita
                                                    $data['citas']  = CitasSecundaria::where('status',$request->search)->orderBy('created_at', 'DESC')->paginate(5);
                                                    break;
                                                  }
                         }
             }

            //  return $data;

                $data['tipocitas']    = TipoCita::orderBy('created_at', 'DESC')->paginate(10);
                $data['referencias'] = [1=> "Notificadas", 2=> "Estado Cita"];

                return view('config.citas.detallecitas', $data);





    }



    public function create()
    {

        switch (auth()->user()->id_rol) {
            case 1:
                $data['estados']    = Estado::where('tipo', 1)->where('status', 1)->pluck('name', 'id');
                $data['tipourgencias']  = TipoUrgencia::where('status', 1)->pluck('name', 'id');
                $data['tipocitas']  = TipoCita::whereIn('id',[3,4])->where('status', 1)->pluck('name', 'id');
                return view('config.citas.create', $data);
                break;

            case 2:
                $data['estados']    = Estado::where('tipo', 1)->where('status', 1)->pluck('name', 'id');
                $data['tipourgencias']  = TipoUrgencia::where('status', 1)->pluck('name', 'id');
                $data['tipocitas']  = TipoCita::whereIn('id',[3,4])->where('status', 1)->pluck('name', 'id');

                return view('config.citas.create', $data);

                break;

            case 3: //ROL DE NOTIFICADOR
                $data['estados']    = Estado::where('tipo', 1)->where('status', 1)->pluck('name', 'id');
                $data['tipourgencias']  = TipoUrgencia::where('status', 1)->pluck('name', 'id');
                $data['tipocitas']  = TipoCita::whereIn('id',[3,4])->where('status', 1)->pluck('name', 'id');

                return view('config.citas.create', $data);

                break;

            case 4:  // recepcionista
                $data['tipourgencias']  = TipoUrgencia::where('status', 1)->pluck('name', 'id');
                $data['tipocitas']  = TipoCita::whereIn('id',[3,4])->where('status', 1)->pluck('name', 'id');
                return view('config.citas.recepcionista.create', $data);

                break;
        }
    }
    





    public function store(Request $request)
    {
        //    return $request;     

        DB::beginTransaction();

        try {

            $cita                            = new Cita();
            $cita->numero_referencia         = num_referencia();
            $cita->nombre_interesado         = $request->nombre_interesado;
            $cita->nombre_notario            = $request->nombre_notario;
            $cita->correo_user               = $request->correo;
            $cita->telefono                  = $request->telefono;
            $cita->id_tipocita               = $request->id_tipocita;
            $cita->id_ingresadaby             = auth()->user()->id;
            $cita->id_estado                 = $request->id_estado; // dejamos uno porque es cuando se esta solicitando
            $cita->description               = $request->description;

            $cita->save();

            if ($request->tramites) {
                setTramites($request->tramites, $cita->id);
            }


            DB::commit();

            $request->session()->flash('alert-success', 'Registro Ingresado Exitosamente');

            return redirect('citas/detalleunico/' . $cita->id);
            // return redirect('citas');

        } catch (\Exception $e) {

            DB::rollback();
            $request->session()->flash('alert-error', 'Error: Intente nuevamente');
            return redirect()->back();
        } catch (\Throwable $e) {

            DB::rollback();
            $request->session()->flash('alert-error', 'Error: Intente nuevamente');
            return redirect()->back();
        } catch (\ModelNotFoundException $exception) {

            DB::rollback();
            $request->session()->flash('alert-error', 'Error: Intente nuevamente');
            return redirect()->back();
        }
    }




    public function storeretiro(Cita $cita, Request $request)
    {
        //    return $cita;     

        DB::beginTransaction();

        try {

            //actualizamos la cita porque ahora sera observada

            $cita->id_tipocita               = 4; // 4 de retiro
            $cita->id_estado                 = 1; // 1 de solicitada
            $cita->description               = "Cita a agendar por retiro diligencia";
            $cita->save();

            setHistoricos($cita->id); //cambiaremos el estado de los historicos citas guardadas en calendario



            DB::commit();

            $request->session()->flash('alert-success', 'Registro Ingresado Exitosamente');

            return redirect('citas/detalleunico/' . $cita->id);
            // return redirect('citas');

        } catch (\Exception $e) {

            DB::rollback();
            $request->session()->flash('alert-error', 'Error: Intente nuevamente');
            return redirect()->back();
        } catch (\Throwable $e) {

            DB::rollback();
            $request->session()->flash('alert-error', 'Error: Intente nuevamente');
            return redirect()->back();
        } catch (\ModelNotFoundException $exception) {

            DB::rollback();
            $request->session()->flash('alert-error', 'Error: Intente nuevamente');
            return redirect()->back();
        }
    }
    public function storeobservacion(Cita $cita, Request $request)
    {
        //    return $cita;     

        DB::beginTransaction();

        try {

            //actualizamos la cita porque ahora sera observada

            $cita->id_tipocita               = 3; // 3 de correcion
            $cita->id_estado                 = 1; // 1 de solicitada
            $cita->description               = "Cita a agendar por observacion";
            $cita->save();

            setHistoricos($cita->id); //cambiaremos el estado de los historicos citas guardadas en calendario



            DB::commit();

            $request->session()->flash('alert-success', 'Registro Ingresado Exitosamente');

            return redirect('citas/detalleunico/' . $cita->id);
            // return redirect('citas');

        } catch (\Exception $e) {

            DB::rollback();
            $request->session()->flash('alert-error', 'Error: Intente nuevamente');
            return redirect()->back();
        } catch (\Throwable $e) {

            DB::rollback();
            $request->session()->flash('alert-error', 'Error: Intente nuevamente');
            return redirect()->back();
        } catch (\ModelNotFoundException $exception) {

            DB::rollback();
            $request->session()->flash('alert-error', 'Error: Intente nuevamente');
            return redirect()->back();
        }
    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Cita $cita)
    {

        $data['tramites']  = Tramite::where('status', 1)->pluck('name', 'id');
        $data['lista']     = TramiteCita::where('id_cita', $cita->id)->pluck('id_tramite');
        $data['cita']  = $cita;

        return view('config.citas.edit', $data);
    }


    public function comentarios(Request $request)
    {

        // return $request;
        DB::beginTransaction();

        try {

            $comentario                            = new ComentarioCita();
            $comentario->id_cita                   = $request->id_cita;
            $comentario->id_user                      = auth()->user()->id;
            $comentario->description                = $request->comentario;

            $comentario->save();



            DB::commit();
            return response()->json(['type' => 'success', 'title' => 'Registro Eliminado Exitosamente'], 200);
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
        } catch (\ModelNotFoundException $exception) {

            DB::rollback();
            $request->session()->flash('alert-error', 'Error: Intente nuevamente');
            return redirect()->back();
        }
    }

    public function resolutor(Request $request)
    {
        // return $request;

        DB::beginTransaction();

        try {

            $cita                            = new AsignacionCita();
            $cita->id_cita                   = $request->id;
            $cita->id_resolutor               = $request->resolutor;
            $cita->save();

            //mando de parametro el id de la cita que estoy viendo
            reasignarResolutor($request->id); // funcion para reasignar resoluor

            DB::commit();

            return response()->json(['type' => 'success', 'title' => 'Asignación Exitosamente'], 200);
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


    public function estado(Cita $cita, Request $request)
    {
        // return $request;

        DB::beginTransaction();

        try {
            $cita->id_estado   = $request->estado;
            $cita->save();
            DB::commit();

            // return redirect()->back();
            return response()->json(['type' => 'success', 'title' => 'Estado Actualizado correctamente'], 200);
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




    public function agendar(Request $request)
    {

        // return $request;
        $a = validarDisponibilidad($request->fecha_agendada, $request->hora); // VER SI YA HAY CITAS iniciar tramite PARA ESE DIA Y HORA
        $b = validarDisponibilidad2($request->fecha_agendada, $request->hora); // VER SI YA HAY CITAS  subsanar/retiro PARA ESE DIA Y HORA
        // return $a;

        if ($a->count() || $b->count()) { // valido que el codigo pregunte si ya hay una cita agendada ese dia y hora

            $request->session()->flash('alert-error', 'Intenta cambiando de hora');
            return redirect()->back();
        }

        DB::beginTransaction();

        try {

            setHistoricos($request->id_cita); //cambiaremos el estado de los historicos citas guardadas en calendario


            $cita                            = new Historico();
            $cita->id_cita                   = $request->id_cita;
            $cita->description               = "Cita agendada";
            $cita->fecha_agendada            = $request->fecha_agendada . " " . $request->hora;
            $cita->hora                       = $request->hora;
            $cita->save();

            setAgendarCita($request->id_cita); //cambiaremos el estado de la cita a agendada




            DB::commit();

            $request->session()->flash('alert-success', 'Cita Agendada Exitosamente');
            return redirect()->back();
        } catch (\Exception $e) {

            DB::rollback();
            $request->session()->flash('alert-error', 'Error: Intente nuevamente');
            return redirect()->back();
        } catch (\Throwable $e) {

            DB::rollback();
            $request->session()->flash('alert-error', 'Error: Intente nuevamente');
            return redirect()->back();
        } catch (\ModelNotFoundException $exception) {

            DB::rollback();
            $request->session()->flash('alert-error', 'Error: Intente nuevamente');
            return redirect()->back();
        }
    }

    public function mira(Request $request){ //funcion para agregar tramites a un proyecto


        $data['id_cita'] = $request->id_cita;
        $data['mis_tramites'] = $request->mis_tramites;

        foreach ($data['mis_tramites'] as $value) {
            
            $info = array_values($value);
            //  $info[0]; //id_tramite

            //guardo los tramites en una tabla aparte para llevar relacion y documentacion
            $tramite 			    = new TramiteCita();
            $tramite->id_cita       = $data['id_cita'] ;
            $tramite->id_tramite 	= $info[0]; //colocamos el id del tramite 
            $tramite->referencia 	= referencia_tramite();
            $tramite->save();
        }

        $request->session()->flash('alert-success', 'Tramite Ingresado Exitosamente');
        return redirect()->back();
    }


    public function citas_hoy(Request $request){


        //con esto valido si quero las citas de hoy o las que filtra por el modal
        if($request->inicio && $request->fin){
            $data['inicio'] = $request->inicio;
            $data['fin'] = $request->fin;
        }else{
              $data['inicio']= date('Y-m-d');
              $data['fin'] = date('Y-m-d');
        }

        /////////////// CITAS PRINCIPALES///////////////////////////

        $data['filtradas1'] = Historico::where('status',1)
        ->whereDate('fecha_agendada', '>=',  $data['inicio'])  //citas mayores o iguales ala fecha de inicio
        ->whereDate('fecha_agendada', '<=',  $data['fin'])   // citas menores o igual ala fecha  $data['fin']
        ->pluck('id_cita'); //obtengo solo las citas

        $data['citas_ppales']      = Cita::whereIn('id',$data['filtradas1'])->orderBy('created_at', 'asc')->paginate(100);


        /////////////// CITAS SECUNDARIAS///////////////////////////
        $data['filtradas2'] = HistoricoCitasSecundaria::where('status',1)
        ->whereDate('fecha_agendada', '>=',  $data['inicio'])  //citas mayores o iguales ala fecha de inicio
        ->whereDate('fecha_agendada', '<=', $data['fin'])   // citas menores o igual ala fecha fin
        ->pluck('id_cita_secundaria'); //obtengo solo las citas
    
       
        $data['citas_secundarias'] = CitasSecundaria::whereIn('id',$data['filtradas2'])->orderBy('created_at', 'asc')->paginate(100);

     

        return view('config.citas.citas_hoy',$data);

    }


    public function find_citas_hoy(Request $request){

        // return $request->search();
        //con esto valido si quero las citas de hoy o las que filtra por el modal
        if($request->inicio && $request->fin){
            $data['inicio'] = $request->inicio;
            $data['fin'] = $request->fin;
        }else{
              $data['inicio']= date('Y-m-d');
              $data['fin'] = date('Y-m-d');
        }

        /////////////// CITAS PRINCIPALES///////////////////////////

        // $data['filtradas1'] = Historico::where('status',1)
        // ->whereDate('fecha_agendada', '>=',  $data['inicio'])  //citas mayores o iguales ala fecha de inicio
        // ->whereDate('fecha_agendada', '<=',  $data['fin'])   // citas menores o igual ala fecha  $data['fin']
        // ->pluck('id_cita'); //obtengo solo las citas


        $data['citas_ppales']      = Cita::Search($request->search)->orderBy('created_at', 'asc')->paginate(100);


        /////////////// CITAS SECUNDARIAS///////////////////////////
        // $data['filtradas2'] = HistoricoCitasSecundaria::where('status',1)
        // ->whereDate('fecha_agendada', '>=',  $data['inicio'])  //citas mayores o iguales ala fecha de inicio
        // ->whereDate('fecha_agendada', '<=', $data['fin'])   // citas menores o igual ala fecha fin
        // ->pluck('id_cita_secundaria'); //obtengo solo las citas
    
       
        $data['citas_secundarias'] = CitasSecundaria::Search($request->search)->orderBy('created_at', 'asc')->paginate(100);

     

        return view('config.citas.citas_hoy',$data);

    }


    public function update(Request $request, Cita $cita)
    {

        DB::beginTransaction();

        try {
            $cita->nombre_notario       = $request->nombre_notario;
            $cita->description         = $request->description;
            $cita->nombre_interesado     = $request->nombre_interesado;
            $cita->telefono         = $request->telefono;
            $cita->correo_user       = $request->correo;
            $cita->save();

            //ya no lo ocupo xq ahora se añaden los tramites en su detallado y no en el eddit
            // if ($request->tramites) {
            //     deleteTramites($cita->id);
            //     setTramites($request->tramites, $cita->id);
            // } else {
            //     deleteTramites($cita->id);
            // }

            DB::commit();

            $request->session()->flash('alert-success', 'Registro Actualizado Exitosamente');
            return redirect('citas');
        } catch (\Exception $e) {

            DB::rollback();
            $request->session()->flash('alert-error', 'Error: Intente nuevamente');
            return redirect()->back();
        } catch (\Throwable $e) {

            DB::rollback();
            $request->session()->flash('alert-error', 'Error: Intente nuevamente');
            return redirect()->back();
        } catch (\ModelNotFoundException $exception) {

            DB::rollback();
            $request->session()->flash('alert-error', 'Error: Intente nuevamente');
            return redirect()->back();
        }
    }

    public function destroy(Cita $cita)
    {
        DB::beginTransaction();

        try {

            //estan comentadas porque logre borrar sus registros hijos con on cascade delete desde las migraciones
            // deleteTramites($cita->id);
            //deleteAsignaciones($cita->id);
            // deleteAgendaciones($cita->id);
            //deleteProyectos($cita->id);
            // detelePartidas($cita->id);
            //deleteComentarios($cita->id);
            $redirect = $cita->id_tipocita;



            $cita->delete();
            DB::commit();

            return response()->json(['type' => 'success', 'title' => 'Registro Eliminado Exitosamente', 'redirect' => $redirect], 200);

            //    $request->session()->flash('alert-success', 'Registro Ingresado Exitosamente');

            // return redirect('/citas');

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


    public function pagar(Cita $cita)
    {
        DB::beginTransaction();

        try {
            $cita->pagada       = 1;

            $cita->save();
            DB::commit();

            return response()->json(['type' => 'success', 'title' => 'Registro ingresado y nuevo Proyeto Creado'], 200);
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

    public function finretiro(Cita $cita)
    {
        DB::beginTransaction();

        try {
            $cita->pagada       = 1;
            $cita->id_estado   = 3; // CITA FINALIZADA
            $cita->save();

            finalRetiro($cita->id); // añadimos un historico indicando que la cita sera reasignada al mismo resolutor


            DB::commit();

            return response()->json(['type' => 'success', 'title' => 'Diligencia entregada al usuario'], 200);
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


    public function validar(Cita $cita) // esta funcion es ocupada cuando se valida que cita esta bien con sus papeles y pagada
    {


        DB::beginTransaction();

        try {
            $cita->pagada      = 1; //CITA PAGADA
            $cita->id_estado   = 3; // CITA FINALIZADA
            $cita->save();

            //comento este por que ahora el proyecto se crea en opciones_diligencia que esta citaunica.js  (ver validar en proyectoscontroller)
           // setResolutor($cita->id); //este debe hacerse hasta que se valida por ricardo papeles de pago y documentos


            DB::commit();
            return response()->json(['type' => 'success', 'title' => 'Cita Finalizada!'], 200);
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


    public function finsubsanar(Cita $cita) // esta funcion es ocupada cuando se valida que cita esta bien con sus papeles y pagada
    {


        DB::beginTransaction();

        try {
            $cita->id_estado   = 3; // CITA FINALIZADA
            $cita->save();

            reAsignando($cita->id); // añadimos un historico indicando que la cita sera reasignada al mismo resolutor


            DB::commit();
            return response()->json(['type' => 'success', 'title' => 'Cita Finalizada'], 200);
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


    public function no_validar(Cita $cita) // esta funcion es ocupada cuando se valida que cita esta bien con sus papeles y pagada
    {
        DB::beginTransaction();

        try {
            $cita->pagada   = 0;
            $cita->id_estado    = 2;

            $cita->save();

            //estos no se ocupan ya porque la validacion ahora solo es si se pago o no la cita, lo demas quedo en 
            //validar_diligencia de citaunica.js y validar en proyectos controller
            // deleteAsignaciones($cita->id);
            // deleteHistoricos($cita->id);
            // deleteProyectos($cita->id);

            DB::commit();

            return response()->json(['type' => 'success', 'title' => 'Cita NO FINALIZADA'], 200);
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



    public function nopagada(Cita $cita)
    {
        DB::beginTransaction();

        try {
            $cita->pagada   = 0;
            $cita->save();
            DB::commit();

            return response()->json(['type' => 'success', 'title' => 'Registro actualizado Exitosamente'], 200);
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


    public function urgencia(Request $request, Cita $cita)
    {
        // return $cita;
        DB::beginTransaction();

        try {
            $cita->id_tipourgencia   = $request->id_urgencia;

            actualizarfecha_inicio($request->id_proyecto); // para actualizar la fecha inicion cuando el tipo de uregencia es cambiado


            $cita->save();
            DB::commit();

            return response()->json(['type' => 'success', 'title' => 'Tipo actualizado Exitosamente'], 200);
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

    public function notificada(Cita $cita)
    {
        DB::beginTransaction();
 
        try {
            $cita->notificacion   = 1;
            $cita->save();
    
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

    public function nonotificada(Cita $cita)
    {
        DB::beginTransaction();
 
        try {
            $cita->notificacion   = 0;
            $cita->save();
    
            DB::commit();

            return response()->json(['type'=>'success','title'=> 'Registro Actualizado Exitosamente'], 200);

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
}
