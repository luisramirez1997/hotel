<?php

// use DB;

namespace App\Http\Controllers;

use App\Models\Tramite;
use App\Models\Servicio;
use App\Models\TipoUrgencia;
use App\Models\TramiteDoc;
use App\Models\Documento;
use DB;

use Illuminate\Http\Request;

class TramiteController extends Controller
{
  
    public function index()
    {   
        $data['tramites']   = Tramite::orderBy('created_at','DESC')->paginate(10);
        return view('config.tramite.index',$data);
    }

    public function find(Request $request)
    {
        $data['tramites'] = Tramite::Search($request->search)->orderBy('created_at','DESC')->paginate(10);
        return view('config.tramite.index',$data);
    }


    public function create()
    {
        
        $data['documentos'] = Documento::where('status',1)->pluck('name','id');
        $data['servicios'] = Servicio::where('status',1)->pluck('name','id');
        return view('config.tramite.create',$data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        DB::beginTransaction();
 
        try {

            $tramite                = new Tramite();
            $tramite->name          = $request->name;
            $tramite->id_servicio   = $request->id_servicio;
            $tramite->description   = $request->description;
            $tramite->save();
    
            if ($request->documentos) {
                setDocumentos($request->documentos, $tramite->id);
            }


            DB::commit();

            $request->session()->flash('alert-success', 'Registro ingresado exitosamente');
            return redirect('tramites');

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

    public function edit(Tramite $tramite)
    {

        // return $tramite;
        switch(auth()->user()->id_rol){
            case 1:
                $data['documentos']  = Documento::where('status',1)->pluck('name','id');
                $data['lista']     = TramiteDoc::where('id_tramite',$tramite->id)->pluck('id_documentos');
                $data['tramite'] = $tramite; 
                $data['servicios']  = Servicio::where('status',1)->pluck('name','id');
                return view('config.tramite.edit',$data);
            break;

            case 2:
                $data['documentos']  = Documento::where('status',1)->pluck('name','id');
                $data['lista']     = TramiteDoc::where('id_tramite',$tramite->id)->pluck('id_documentos');
                $data['tramite'] = $tramite; 
                $data['servicios']  = Servicio::where('status',1)->pluck('name','id');
                return view('config.tramite.edit',$data);
            break;
        }
    }

    public function update(Request $request, Tramite $tramite)
    {
        //return $request;
        DB::beginTransaction();
 
        try {
            $tramite->name     = $request->name;
            $tramite->description  = $request->description;
            $tramite->id_servicio   = $request->id_servicio;
            $tramite->save();
            
            if ($request->documentos) {
                deleteDocumentos($tramite->id);
                setDocumentos($request->documentos, $tramite->id);
            }



            DB::commit();

            $request->session()->flash('alert-success', 'Registro Actualizado Exitosamente');
            return redirect('tramites');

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

    public function anular(Tramite $tramite)
    {
        DB::beginTransaction();
 
        try {
            $tramite->status   = 0;
            $tramite->save();
    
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

    public function activar(Tramite $tramite)
    {
        DB::beginTransaction();
 
        try {
            $tramite->status   = 1;
            $tramite->save();
    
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

    public function destroy(Tramite $tramite)
    {
        DB::beginTransaction();
 
        try {
            $tramite->delete();
    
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
