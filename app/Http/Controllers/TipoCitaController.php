<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TipoCita;
use DB;


class TipoCitaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data['tipocitas']   = TipoCita::orderBy('created_at','DESC')->paginate(10);
        return view('config.tipocita.index',$data);

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        switch(auth()->user()->id_rol){
            case 1:
                return view('config.tipocita.create');
            break;

            case 2:
                return view('config.tipocita.create');

            break;

        }
    }

    public function store(Request $request)
    {
        DB::beginTransaction();
 
        try {
            $user           = new TipoCita();
            $user->name     = $request->name;
            $user->description    = $request->description;
            $user->save();

            DB::commit();

            $request->session()->flash('alert-success', 'Registro Ingresado Exitosamente');
            return redirect('tipocita');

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


    public function edit(TipoCita $tipocita)
    {

        // return $tramite;
        switch(auth()->user()->id_rol){
            case 1:
                $data['tipocita'] = $tipocita; 
                return view('config.tipocita.edit',$data);
            break;

            case 2:
                $data['tipocita'] = $tipocita;                
                return view('config.tipocita.edit',$data);

            break;
        }
    }


        public function update(Request $request, TipoCita $tipocita)
        {
            //return $request;
            DB::beginTransaction();
     
            try {
                $tipocita->name     = $request->name;
                $tipocita->description  = $request->description;
                $tipocita->save();
                
                DB::commit();
    
                $request->session()->flash('alert-success', 'Registro Actualizado Exitosamente');
                return redirect('tipocita');
    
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

        public function anular(TipoCita $tipocita)
        {
            DB::beginTransaction();
     
            try {
                $tipocita->status   = 0;
                $tipocita->save();
        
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
    
        public function activar(TipoCita $tipocita)
        {
            DB::beginTransaction();
     
            try {
                $tipocita->status   = 1;
                $tipocita->save();
        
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
    
        public function destroy(TipoCita $tipocita)
        {
            DB::beginTransaction();
     
            try {
                $tipocita->delete();
        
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
