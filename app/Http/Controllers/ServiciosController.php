<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Servicio;
use DB;

class ServiciosController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data['servicios']   = Servicio::orderBy('created_at','DESC')->paginate(10);
        return view('config.servicio.index',$data);

    }

    public function find(Request $request)
    {
        $data['servicios'] = Servicio::Search($request->search)->orderBy('created_at','DESC')->paginate(5);
        return view('config.servicio.index',$data);
    }
    public function create()
    {
        switch(auth()->user()->id_rol){
            case 1:
                return view('config.servicio.create');
            break;

            case 2:
                return view('config.servicio.create');
            break;

        }
    }
 

    public function store(Request $request)
    {
        DB::beginTransaction();
 
        try {
            $user           = new Servicio();
            $user->name     = $request->name;
            $user->description    = $request->description;
            $user->costo    = $request->costo;
            $user->save();

            DB::commit();

            $request->session()->flash('alert-success', 'Registro Ingresado Exitosamente');
            return redirect('servicios');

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

    public function edit(Servicio $servicio)
    {

        switch(auth()->user()->id_rol){
            case 1:
                $data['servicio'] = $servicio; 
                return view('config.servicio.edit',$data);
            break;

            case 2:
                $data['servicio'] = $servicio;                
                return view('config.servicio.edit',$data);
            break;
        }
    }

    public function update(Request $request, Servicio $servicio)
    {
        //return $request;
        DB::beginTransaction();
 
        try {
            $servicio->name     = $request->name;
            $servicio->description  = $request->description;
            $servicio->costo  = $request->costo;
            $servicio->save();
            
            DB::commit();

            $request->session()->flash('alert-success', 'Registro Actualizado Exitosamente');
            return redirect('servicios');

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

    public function anular(Servicio $servicios)
    {
        DB::beginTransaction();
 
        try {
            $servicios->status   = 0;
            $servicios->save();
    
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

    public function activar(Servicio $servicios)
    {
        DB::beginTransaction();
 
        try {
            $servicios->status   = 1;
            $servicios->save();
    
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

    public function destroy(Servicio $servicios)
    {
        DB::beginTransaction();
 
        try {
            $servicios->delete();
    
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
