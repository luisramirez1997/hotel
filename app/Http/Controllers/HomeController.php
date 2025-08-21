<?php

namespace App\Http\Controllers;

use App\User;
use App\Models\Rol;
use App\Models\Cita;
use App\Models\CitasSecundaria;
use App\Models\Estado;
use App\Models\Proyecto;
use App\Models\HistoricoProyecto;
use App\Models\Historico;

use Illuminate\Http\Request;
use Carbon;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }


    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {


            //consigo los proyectos del mes actual
         $data['proyectos_mes_actual'] = HistoricoProyecto::whereMonth('created_at',date('m') )
        ->groupby('id_proyecto')
        ->pluck('id_proyecto');

        //0,1,null
        $data['list']  = ["Observados", "Validados", "Sin Validar"];

          //PROYECTOS OBSERVADOS
          $data['proyectos_inventario'][0] = Proyecto::whereIn('id',$data['proyectos_mes_actual'])
          ->where('validacion',0)
          ->orderBy('created_at','DESC')->count();  

          //PROYECTOS VALIDADADOS
          $data['proyectos_inventario'][1] = Proyecto::whereIn('id',$data['proyectos_mes_actual'])
          ->where('validacion',1)
          ->orderBy('created_at','DESC')->count();  

          //PROYECTOS SIN VALIDAR
          $data['proyectos_inventario'][2] = Proyecto::whereIn('id',$data['proyectos_mes_actual'])
          ->where('validacion',null)
          ->orderBy('created_at','DESC')->count();  

          //funcion para agregar mas valores a mi donut chart
        //   array_push( $data['list'] ,"Otros");
        //   array_push( $data['proyectos_inventario'] ,10);

 
        // return $data;


        $data['fecha']  = Carbon\Carbon::now()->format('Y');
        $data['fecha'] = Carbon\Carbon::parse($data['fecha'])->locale('es_ES');
            
        $data['hoy']  = Carbon\Carbon::now();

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
        

        $data['users_count'] = User::count();
        $data['roles_count'] = Rol::count();

        // return $data;
        return view('home',$data);
    }
}
