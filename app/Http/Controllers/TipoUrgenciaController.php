<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TipoUrgencia;
use DB;


class TipoUrgenciaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data['tipourgencias']   = TipoUrgencia::orderBy('created_at','DESC')->paginate(10);
        return view('config.tipourgencia.index',$data);

    }

    public function find(Request $request)
    {
        $data['tipourgencias'] = TipoUrgencia::Search($request->search)->orderBy('created_at','DESC')->paginate(5);
        return view('config.tipourgencia.index',$data);

    }

    public function create()
    {
        switch(auth()->user()->id_rol){
            case 1:
                return view('config.tipourgencia.create');
            break;

            case 2:
                return view('config.tipourgencia.create');
            break;

        }
    }
  

    public function store(Request $request)
    {
        // return $request;

        DB::beginTransaction();
 
        try {
            $tipourgencia           = new TipoUrgencia();
            $tipourgencia->name     = $request->name;
            $tipourgencia->description    = $request->description;

            $tipourgencia->vga1     = $request->color1;
            $tipourgencia->dias1     = $request->dia1;

            $tipourgencia->vga2     = $request->color2;
            $tipourgencia->dias2     = $request->dia2;

            $tipourgencia->vga3     = $request->color3;
            $tipourgencia->dias3     = $request->dia3;

            $tipourgencia->save();

            DB::commit();

            $request->session()->flash('alert-success', 'Registro Ingresado Exitosamente');
            return redirect('tipourgencia');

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



    public function edit(TipoUrgencia $tipourgencia)
    {

        // return $tramite;
        switch(auth()->user()->id_rol){
            case 1:
                $data['tipourgencia'] = $tipourgencia; 
                return view('config.tipourgencia.edit',$data);
            break;

            case 2:
                $data['tipourgencia'] = $tipourgencia;                
                return view('config.tipourgencia.edit',$data);
            break;
        }
    }

    public function update(Request $request, TipoUrgencia $tipourgencia)
    {
        // return $request;
        DB::beginTransaction();
 
        try {
            $tipourgencia->name     = $request->name;
            $tipourgencia->description  = $request->description;

            $tipourgencia->vga1     = $request->color1;
            $tipourgencia->dias1     = $request->dia1;

            $tipourgencia->vga2     = $request->color2;
            $tipourgencia->dias2     = $request->dia2;

            $tipourgencia->vga3     = $request->color3;
            $tipourgencia->dias3     = $request->dia3;


            $tipourgencia->save();
            
            DB::commit();

            $request->session()->flash('alert-success', 'Registro Actualizado Exitosamente');
            return redirect('tipourgencia');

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


    public function anular(TipoUrgencia $tipourgencia)
    {
        DB::beginTransaction();
 
        try {
            $tipourgencia->status   = 0;
            $tipourgencia->save();
    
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

    public function activar(TipoUrgencia $tipourgencia)
    {
        DB::beginTransaction();
 
        try {
            $tipourgencia->status   = 1;
            $tipourgencia->save();
    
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

    public function destroy(TipoUrgencia $tipourgencia)
    {
        DB::beginTransaction();
 
        try {
            $tipourgencia->delete();
    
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
