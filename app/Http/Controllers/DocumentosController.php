<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Documento;
use App\Models\TramiteCita;
use DB;

class DocumentosController extends Controller
{
    
      
    public function index()
    {   
      

        switch(auth()->user()->id_rol){
            case 1: //super admin
                $data['documentos']   = Documento::orderBy('created_at','DESC')->paginate(10);
                  return view('config.documentos.index',$data);
            break;

            case 2: //admin
                $data['documentos']   = Documento::orderBy('created_at','DESC')->paginate(10);
                return view('config.documentos.index',$data);
            break;

            case 3: //recepcionista
                $data['documentos']   = Documento::orderBy('created_at','DESC')->paginate(10);
                return view('config.documentos.index',$data);
            break;

            
            case 4: //notificador
                $data['documentos']   = Documento::orderBy('created_at','DESC')->paginate(10);
                return view('config.documentos.index',$data);
            break;

            case 5: //resolutor
                $data['documentos']   = Documento::orderBy('created_at','DESC')->paginate(10);
                  return view('config.documentos.index',$data);
            break;


        }


    }

    public function find(Request $request)
    {
      
        switch(auth()->user()->id_rol){
            case 1: //super admin
                $data['documentos'] = Documento::Search($request->search)->orderBy('created_at','DESC')->paginate(10);
                return view('config.documentos.index',$data);
            break;

            case 2: //admin
                $data['documentos'] = Documento::Search($request->search)->orderBy('created_at','DESC')->paginate(10);
                return view('config.documentos.index',$data);
            break;

            case 3: //recepcionista
                $data['documentos'] = Documento::Search($request->search)->orderBy('created_at','DESC')->paginate(10);
                return view('config.documentos.index',$data);
            break;
            
            case 4: //notificador
                $data['documentos'] = Documento::Search($request->search)->orderBy('created_at','DESC')->paginate(10);
                return view('config.documentos.index',$data);
            break;

            case 5: //resolutor
                $data['documentos'] = Documento::Search($request->search)->orderBy('created_at','DESC')->paginate(10);
                return view('config.documentos.index',$data);
            break;
        }
    }




    public function create()
    {
        return view('config.documentos.create');
    }


    public function store(Request $request)
    {


        DB::beginTransaction();
 
        try {

                //consigo la diligencia referencia que se creo al añadir tramites ala cita en base ala cita
                // y tramite que se esta guardando en modal partida
            	$referencia_tramite = TramiteCita::where('id_cita', $request->id_cita)->where('id_tramite',$request->id_tramite)->first();

              $documento                = new Documento();

                        if($request->hasFile('archivo')){
                            $slugo               = substr( strtoupper( sha1( time() ) ),0,5 );
                            $slug                  = $request->name;
                            $archivo               = $slugo.'_'.$slug.'.'.$request->files->get('archivo')->getClientOriginalExtension();
                            $request->files->get('archivo')->move(public_path().'/archivos', $archivo);
                            $documento->archivo          = $archivo;
                
                        }


            $documento->name          = $request->name;
            $documento->id_cita          = $request->id_cita;
            $documento->id_user          = auth()->user()->id;

            $documento->description   = $request->description;
            $documento->tramite_referencia          = $referencia_tramite->referencia;

            $documento->save();
    
            DB::commit();

            $request->session()->flash('alert-success', 'Adjunto ingresado exitosamente');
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


    public function delete_archivo(Request $request,$documento)
    {
        DB::beginTransaction();
        
        try {  
            
            $doc                    = Documento::find($documento);
            // eliminamos el archivo
            unlink(public_path() .  '/archivos/'.$doc->archivo);
            // fin eliminar archivo
            // $doc->archivo           = null;

            $doc->delete();


            DB::commit();   
            
            $request->session()->flash('alert-success', 'Archivo Eliminado exitosamente');
            // return redirect('documentos');
            return redirect()->back();

            
        } catch (\Exception $e) {
            DB::rollback();
            $request->session()->flash('alert-error', 'Error: intente nuevamente');
            // return redirect('documentos');
            return redirect()->back();


        }
    }


    public function edit(Documento $documento)
    {

        // return $documento;
        switch(auth()->user()->id_rol){
            case 1: //super admin
                $data['documento'] = $documento; 
                return view('config.documentos.edit',$data);
            break;

            case 2: //admin
                $data['documento'] = $documento;                
                return view('config.documentos.edit',$data);
            break;

            case 3: //recepcionista
                $data['documento'] = $documento;                
                return view('config.documentos.edit',$data);
            break;

            
            case 4: //notificador
                $data['documento'] = $documento;                
                return view('config.documentos.edit',$data);
            break;

            case 5: //notificador
                $data['documento'] = $documento;                
                return view('config.documentos.edit',$data);
            break;


        }
    }


    public function update(Request $request, Documento $documento)
    {
        // return $request;
        DB::beginTransaction();
 
        try {

            if($request->hasFile('archivo')){
                // $slug               = substr( strtoupper( sha1( time() ) ),0,6 );
                $slug                  = $request->name;
                $archivo               = $slug.'.'.$request->files->get('archivo')->getClientOriginalExtension();
                $request->files->get('archivo')->move(public_path().'/archivos', $archivo);
                
                $documento->archivo          = $archivo;
    
            }


            $documento->name     = $request->name;
            $documento->description  = $request->description;
            $documento->save();
            
            DB::commit();

            $request->session()->flash('alert-success', 'Registro Actualizado Exitosamente');
            return redirect('documentos');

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
    public function anular(Documento $documento)
    {
        DB::beginTransaction();
 
        try {
            $documento->status   = 0;
            $documento->save();
    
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

    public function activar(Documento $documento)
    {
        DB::beginTransaction();
 
        try {
            $documento->status   = 1;
            $documento->save();
    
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

    public function destroy(Documento $documento)
    {
        DB::beginTransaction();
 
        try {
            $documento->delete();
    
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
