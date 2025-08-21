<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Partida;
use App\Models\Cita;
use App\Models\Servicio;
use DB; 
use App\Models\TramiteCita;


class PartidaController extends Controller
{
    public function index()
    {   
        $data['partidas']   = Partida::orderBy('created_at','DESC')->paginate(10);



        return view('config.partidas.index',$data);
    }

    public function find(Request $request)
    {
        $data['partidas'] = Partida::Search($request->search)->orderBy('created_at','DESC')->paginate(10);
        return view('config.partidas.index',$data);
    }
    public function create()
    {
        switch(auth()->user()->id_rol){
            case 1:
                $data['tipos'] = array (
                    1 => "Partida Principal", 0 => "Partida Secundaria",
                 );
                 
                $data['citas']    = Cita::where('status',1)->pluck('numero_referencia','id');

                // return $data; 
                return view('config.partidas.create',$data);
            break;

            case 2:
                $data['tipos'] = array (
                    1 => "Partida Principal", 0 => "Partida Secundaria",
                 );
                 
                $data['citas']    = Cita::where('status',1)->pluck('numero_referencia','id');
                return view('config.partidas.create',$data);

            break;

        }
    }

    public function store(Request $request)
    {

    //consigo el tramite cita que se creo al añadir tramites ala cita en base ala cita y tramite que se esta guardando en modal partida
	// $referencia_tramite = TramiteCita::where('id_cita', $request->id_cita)->where('id_tramite',$request->id_tramite)->first();

    $referencia_tramite = TramiteCita::findorFail($request->id_tramite);


    // return $request;
          DB::beginTransaction();
       
        try {
// 
                $partida                            = new Partida();
                $partida->id_tramite                 = $referencia_tramite->id_tramite;
                $partida->nombre_segun_partida       = $request->nombre_segun_partida;
                $partida->npartida                   = $request->id_npartida;
                $partida->libro                      = $request->libro;
                $partida->folio                      = $request->folio;
                $partida->anio                       = $request->anio;
                $partida->description                = $request->description;
                $partida->id_cita                    = $request->id_cita;
                $partida->tramite_referencia         = $referencia_tramite->referencia;
                $partida->last_modified              = auth()->user()->id;

                
                //verificamos si la partida a guardar es principal
                    if($request->partida_principal == 1){
                         setPartidasSecundarias($request->id_cita, $referencia_tramite->id_tramite);
                        // return "si chequeo";
                      $partida->principal               = 1;
                    }else{
                        // return "no chequeo";
                      $partida->principal               = 0;
                    }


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

    public function edit(Partida $partida)
    {

        $data['tipos'] = array (
            1 => "Partida Principal", 0 => "Partida Secundaria",
         );
         
        
        // $data['tramites']  = Tramite::where('status',1)->pluck('name','id');
        $data['partida']  = $partida;
        $data['citas']    = Cita::where('status',1)->pluck('numero_referencia','id');


        return view('config.partidas.edit',$data);
    }

    public function update(Request $request, Partida $partida)
    {

        // return $request;

          //consigo el tramite cita que se creo al añadir tramites ala cita en base ala cita y tramite que se esta guardando en modal partida
	    $referencia_tramite = TramiteCita::where('id_cita', $partida->id_cita)->where('id_tramite',$partida->id_tramite)->first();

        // return $referencia_tramite;

        DB::beginTransaction();
 
        try {
            $partida->nombre_segun_partida     = $request->nombre_segun_partida;
            $partida->libro  = $request->libro;
            $partida->folio  = $request->folio;
            $partida->anio  = $request->anio;
            $partida->description  = $request->description;
            $partida->last_modified = auth()->user()->id;


                 //verificamos si la partida a guardar es principal
                 if($request->partida_principal == 1){
                     setPartidasSecundarias($partida->id_cita, $partida->id_tramite);
                    // return "si chequeo";
                  $partida->principal               = true;
                }else{
                    // return "no chequeo";
                  $partida->principal               = false;
                }


            $partida->save();
            
            DB::commit();

            $request->session()->flash('alert-success', 'Registro Actualizado Exitosamente');
            return redirect('partidas');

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
    public function anular(Partida $partida)
    {
        DB::beginTransaction();
 
        try {
            $partida->status   = 0;
            $partida->save();
    
            DB::commit();

            return response()->json(['type'=>'success','title'=> 'Registro Anulado Exitosamente'], 200);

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

    public function activar(Partida $partida)
    {
        DB::beginTransaction();
 
        try {
            $partida->status   = 1;
            $partida->save();
    
            DB::commit();

            return response()->json(['type'=>'success','title'=> 'Registro Activado Exitosamente'], 200);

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

    public function destroy(Partida $partida)
    {
        DB::beginTransaction();
 
        try {
            $partida->delete();
    
            DB::commit();

            return response()->json(['type'=>'success','title'=> 'Registro Eliminado Exitosamente'], 200);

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
