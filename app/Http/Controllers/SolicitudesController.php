<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use App\Solicitud;
use App\Models\Rol;

class SolicitudesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data['referencias'] = [1=> "Estado"];

        switch (auth()->user()->id_rol) {
            case 1://super admin
             
                $data['solicitudes'] = Solicitud::orderby('created_at', 'DESC')
                ->paginate(10);


                return view('config.solicitud.index', $data);
                break;

                case 2: //admin         
                    $data['solicitudes'] = Solicitud::orderby('created_at', 'DESC')
                    ->paginate(10);

                    return view('config.solicitud.index', $data);
                    break;


                default: //3notificador   //4recepcionista      // resolutor
                
                //verificamos si el user tiene permiso de ver todas las solicitudes
                if(auth()->user()->solicitudes === 1){
                    $data['solicitudes'] = Solicitud::orderby('created_at', 'DESC')
                    ->paginate(10);
              
                }else{ //sino solo mostramos sus propias solicitudes
                    $data['solicitudes'] = Solicitud::orderby('created_at', 'DESC')
                    ->where('id_operador',auth()->user()->id)
                    ->orwhere('id_admin',auth()->user()->id)
                    ->paginate(10);
                }
              
                return view('config.solicitud.index', $data);


        }
    }

    
    public function find(Request $request)
    {
        //actualmente no hay un switch por rol ya que solo los admins pueden buscar con el if del index
        $data['referencias'] = [1=> "Estado"];
        $data['solicitudes'] = Solicitud::Search($request->search)->orderBy('created_at','DESC')->paginate(10);

        //condiciono en caso busca por el boton filtrar mas avanzado
        if($request->estado){
        $data['solicitudes'] = Solicitud::where('status',$request->search)->orderBy('created_at','DESC')->paginate(10);
        }


        return view('config.solicitud.index',$data);
    }
    
    public function resuelta(Solicitud $solicitud)
    {
        DB::beginTransaction();
 
        try {
            $solicitud->status   = 1;
            $solicitud->id_admin = auth()->user()->id;

            $solicitud->save();
    
            DB::commit();

            return response()->json(['type'=>'success','title'=> 'Solicitud Actualizada Exitosamente'], 200);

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

    public function noresuelta(Solicitud $solicitud)
    {
        DB::beginTransaction();
 
        try {
            $solicitud->status   = 0;
            $solicitud->id_admin = auth()->user()->id;
            $solicitud->save();
    
            DB::commit();

            return response()->json(['type'=>'success','title'=> 'Solicitud Actualizada Exitosamente'], 200);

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

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

}
