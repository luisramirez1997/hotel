<?php

namespace App\Http\Controllers;


use App\Models\Estado;
use DB;

use Illuminate\Http\Request;

class EstadosController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data['estados']   = Estado::orderBy('tipo','ASC')->orderBy('created_at','DESC')->paginate(10);
        return view('config.estados.index',$data);
    }

    public function find(Request $request)
    {
        $data['estados'] = Estado::Search($request->search)->orderBy('tipo','ASC')->orderBy('created_at','DESC')->paginate(10);
        return view('config.estados.index',$data);
    }


    public function create()
    {
        return view('config.estados.create');
    }

    public function store(Request $request)
    {

        // return $request;
        DB::beginTransaction();
 
        try {

            $estado                = new Estado();
            $estado->name          = $request->name;
            $estado->tipo          = $request->tipo;
            $estado->description   = $request->description;
            $estado->save();
    
            DB::commit();

            $request->session()->flash('alert-success', 'Registro ingresado exitosamente');
            return redirect('estados');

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

    public function edit(Estado $estado)
    {

        // return $estado;
        switch(auth()->user()->id_rol){
            case 1:
                $data['estado'] = $estado; 
                return view('config.estados.edit',$data);
            break;

            case 2:
                $data['estado'] = $estado;                
                return view('config.estados.edit',$data);
            break;
        }
    }
  
    public function update(Request $request, Estado $estado)
    {
        //return $request;
        DB::beginTransaction();
 
        try {
            $estado->name     = $request->name;
            $estado->description  = $request->description;
            $estado->tipo          = $request->tipo;

            $estado->save();
            
            DB::commit();

            $request->session()->flash('alert-success', 'Registro Actualizado Exitosamente');
            return redirect('estados');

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


    public function anular(Estado $estado)
    {
        DB::beginTransaction();
 
        try {
            $estado->status   = 0;
            $estado->save();
    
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

    public function activar(Estado $estado)
    {
        DB::beginTransaction();
 
        try {
            $estado->status   = 1;
            $estado->save();
    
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

    public function destroy(Estado $estado)
    {
        DB::beginTransaction();
 
        try {
            $estado->delete();
    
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
