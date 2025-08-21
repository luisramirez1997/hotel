<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\holiday;
use DB;
use Carbon\Carbon;

class HolidaysController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        switch(auth()->user()->id_rol){

            case 1: //super admin
                 $data['holidays']   = holiday::orderBy('created_at','DESC')->paginate(10);
                  return view('config.asuetos.index',$data);
            break;

            case 2: //admin
                $data['holidays']   = holiday::orderBy('created_at','DESC')->paginate(10);
                return view('config.asuetos.index',$data);
            break;


        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('config.asuetos.create');
        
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


            $asueto                       = new holiday();
            $asueto->name                 = $request->name;
            $asueto->description          = $request->description;
            $asueto->fecha                = $request->fecha;
            $asueto->save();    
    
            DB::commit();

            $request->session()->flash('alert-success', 'Registro ingresado exitosamente');
            return redirect('holidays');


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

    public function find(Request $request)
    {
      
        switch(auth()->user()->id_rol){
            case 1: //super admin
                $data['holidays'] = holiday::Search($request->search)->orderBy('created_at','DESC')->paginate(10);
                return view('config.asuetos.index',$data);
            break;

            case 2: //admin
                $data['holidays'] = holiday::Search($request->search)->orderBy('created_at','DESC')->paginate(10);
                return view('config.asuetos.index',$data);
            break;


        }
    }
    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(holiday $holiday)
    {



            switch(auth()->user()->id_rol){
                case 1: //super admin
                    $data['holiday'] = $holiday; 
                    return view('config.asuetos.edit',$data);
                break;
    
                case 2: //admin
                    $data['holiday'] = $holiday;                
                    return view('config.asuetos.edit',$data);
                break;

    
    
            }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, holiday $holiday)
    {
                // return $request;
                DB::beginTransaction();
 
                try {
        
                    $holiday->name     = $request->name;
                    $holiday->fecha     = $request->fecha;
                    $holiday->description  = $request->description;
                    $holiday->save();
                    
                    DB::commit();
        
                    $request->session()->flash('alert-success', 'Registro Actualizado Exitosamente');
                    return redirect('holidays');
        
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

    public function anular(holiday $holiday)
    {
        DB::beginTransaction();
 
        try {
            $holiday->status   = 0;
            $holiday->save();
    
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

    public function activar(holiday $holiday)
    {
        DB::beginTransaction();
 
        try {
            $holiday->status   = 1;
            $holiday->save();
    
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

    public function destroy(holiday $holiday)
    {
        DB::beginTransaction();
 
        try {
            $holiday->delete();
    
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
