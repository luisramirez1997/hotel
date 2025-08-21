<?php

use App\Models\Menu;
use App\Models\SubMenu;
use App\User;
use App\Models\UserRol;
use App\Models\Cita;
use App\Models\RolAccesos;
use App\Models\TramiteCita;
use App\Models\TramiteDoc;
use App\Models\Historico;
use App\Models\Partida;
use App\Models\Proyecto;
use App\Models\HistoricoProyecto;
use App\Models\ComentarioCita;
use App\Asignacion_Proyecto;
use App\Models\HistoricoCitasSecundaria;
use App\Models\CitasSecundaria;
use App\Models\AsignacionCita;


function lista_menu()
{
	$items = Menu::all();
	return $items;
}

function lista_submenu()
{
	$items = SubMenu::where('type', 1)->all();
	return $items;
}

function user_menu()
{
	return RolAccesos::select('sub_menu.id_menu', 'menu.title', 'menu.icon')
		->join('sub_menu', 'sub_menu.id', 'rol_accesos.id_submenu')
		->join('menu', 'menu.id', 'sub_menu.id_menu')
		->whereIn('sub_menu.type', [1])
		->whereIn('id_rol', auth()->user()->rolesPluck())
		->groupBy('sub_menu.id_menu')->get();
}

function user_submenu()
{
	return RolAccesos::select('sub_menu.id', 'sub_menu.id_menu', 'sub_menu.title', 'sub_menu.url', 'sub_menu.icon')
		->join('sub_menu', 'sub_menu.id', 'rol_accesos.id_submenu')
		->whereIn('sub_menu.type', [1])
		->whereIn('id_rol', auth()->user()->rolesPluck())
		->groupBy('sub_menu.id')->get();
}

// funcion para insertar los accesos del usuario
function setRoles($roles, $id_user)
{
	foreach ($roles as $value) {
		$new_rol 			= new UserRol();
		$new_rol->id_user   = $id_user;
		$new_rol->id_rol 	= $value;
		$new_rol->save();
	}
}

function setAccesos($accesos, $id_rol)
{
	foreach ($accesos as $value) {
		$new_rol 				= new RolAccesos();
		$new_rol->id_rol 		= $id_rol;
		$new_rol->id_submenu 	= $value;
		$new_rol->save();
	}
}

// funcion para eliminar los roles del usuario
function deleteRoles($id_user)
{

	$roles = UserRol::where('id_user', $id_user)->get();

	foreach ($roles as $value) {
		$new_rol = UserRol::find($value->id);
		$new_rol->delete();
	}
}

function deleteAccesos($id_rol)
{

	$roles = RolAccesos::where('id_rol', $id_rol)->get();

	foreach ($roles as $value) {
		$new_rol = RolAccesos::find($value->id);
		$new_rol->delete();
	}
}

function num_referencia()
{ // este es para crear la referencia de una cita

	$anio = substr(date('Y'), -2); //con esto obtengo los 2 ultimos digitos del anio actual    

	$last_refer1 =   Cita::whereYear('created_at',date('Y'))->get();  
	$last_refer2 =   CitasSecundaria::whereYear('created_at',date('Y'))->get(); 

	if($last_refer1->count() || $last_refer2->count() ){
		
		$last_refer1 =   Cita::whereYear('created_at',date('Y'))
		->orderby('numero_referencia', 'DESC')->pluck('numero_referencia')->first();  
		
		$last_refer2 =   CitasSecundaria::whereYear('created_at',date('Y'))
		->orderby('numero_referencia', 'DESC')->pluck('numero_referencia')->first();  
		
		//obtengo el mayor valor de ambas
        $last_refer  =   max($last_refer1,$last_refer2) ;
		$last_refer++;
		$last_refer = (explode("-", $last_refer)[1]);
	}else{
		//empezamos la primera cita del año
		$last_refer =  '0001';
	}

	return $new_ref =   "C" . $anio . "-" . $last_refer;
}


function referencia_tramite()
{ // este guarda la referencia de cada tramite legal en una cita


	$anio = substr(date('Y'), -2); //con esto obtengo los 2 ultimos digitos del anio actual        
	$last_refer =   TramiteCita::orderby('referencia', 'DESC')->pluck('referencia')->first();


	if ($last_refer) {
		// return "si hay";
		$last_refer++;
		$last_refer = (explode("-", $last_refer)[1]);
		return $new_ref =   $anio . "-" . $last_refer;
	} else {
		return $anio . "-00001";
	}
}


// funcion para insertar los documentos de una cita
function setTramites($tramites, $id_cita)
{
	foreach ($tramites as $value) {
		$tramite 			    = new TramiteCita();
		$tramite->id_cita       = $id_cita;
		$tramite->id_tramite 	= $value;
		$tramite->referencia 	= referencia_tramite();
		$tramite->save();
	}
}


// funcion para eliminar los tramites de 1 cita
function deleteTramites($id_cita)
{

	$citas = TramiteCita::where('id_cita', $id_cita)->get();

	foreach ($citas as $value) {
		$new_cita = TramiteCita::find($value->id);
		$new_cita->delete();
	}
}



// funcion para eliminar las proyectos creaados de 1 cita
function deleteAsignaciones($id_cita)
{

	$citas = AsignacionCita::where('id_cita', $id_cita)->get();

	foreach ($citas as $value) {
		$value->delete();
	}
}


// funcion para eliminar las proyectos de 1 cita
function deleteProyectos($id_cita)
{

	$proyectos = Proyecto::where('id_cita', $id_cita)->get();

	foreach ($proyectos as $value) {
		$value->delete();
	}
}


// funcion para eliminar record historico de un proyecto
function deleteHistoricos($id_cita)
{

	$proyecto = Proyecto::where('id_cita', $id_cita)->first();

	$historicos = HistoricoProyecto::where('id_proyecto', $proyecto->id)->get();

	foreach ($historicos as $value) {
		$value->delete();
	}
}

// funcion para eliminar las partidas de 1 cita
function detelePartidas($id_cita)
{

	$partidas = Partida::where('id_cita', $id_cita)->get();

	foreach ($partidas as $value) {
		$value->delete();
	}
}

// funcion para eliminar los comentarios de 1 cita
function deleteComentarios($id_cita)
{

	$comentarios = ComentarioCita::where('id_cita', $id_cita)->get();

	foreach ($comentarios as $value) {
		$value->delete();
	}
}

// funcion para eliminar las agendadas historicas de 1 cita
function deleteAgendaciones($id_cita)
{

	$citas = Historico::where('id_cita', $id_cita)->get();

	foreach ($citas as $value) {
		$value->delete();
	}
}



// funcion para insertar los documentos de 1 tramite
function setDocumentos($documentos, $id_tramite)
{
	foreach ($documentos as $value) {
		$documento 			    = new TramiteDoc();
		$documento->id_tramite       = $id_tramite;
		$documento->id_documentos 	= $value;
		$documento->save();
	}
}

// funcion para eliminar los documentos de 1 tramite
function deleteDocumentos($id_tramite)
{

	$tramites = TramiteDoc::where('id_tramite', $id_tramite)->get();

	foreach ($tramites as $value) {
		$new_tramite = TramiteDoc::find($value->id);
		$new_tramite->delete();
	}
}


// funcion para colocar en el historico que el proyecto ha sido reasignado al mismo resolutor
//despues de  una subsanacion

function reAsignando($id_cita)
{

	$proyecto = Proyecto::where('id_cita', $id_cita)->first();

	$historico                          	 	 = new HistoricoProyecto();
	$historico->id_proyecto                      = $proyecto->id;
	$historico->id_user            				 = auth()->user()->id;
	$historico->id_estadohistorico               = 5; // dejamos 5 de reasignado al mismo resolutor antiguo

	$historico->save();
}

// funcion para colocar en el historico que se termino
//despues de  un retiro

function finalRetiro($id_cita)
{

	$proyecto = Proyecto::where('id_cita', $id_cita)->first();

	$historico                          	 	 = new HistoricoProyecto();
	$historico->id_proyecto                      = $proyecto->id;
	$historico->id_user            				 = auth()->user()->id;
	$historico->id_estadohistorico               = 9; // dejamos 6 de finalizado

	$historico->save();
}






function setAgendarCita($id_cita)
{
	$cita = Cita::find($id_cita);
	$cita->id_estado   = 2; // agendada
	$cita->save();
}

function setAgendarCita2($id_cita)
{
	$cita = CitasSecundaria::find($id_cita);
	$cita->id_estado   = 2; // agendada
	$cita->save();
}


// funcion para cambiar el historico a inactivo y no mostrar los en el calendario
function setHistoricos($id_cita)
{

	$historicos = Historico::where('id_cita', $id_cita)->get();

	foreach ($historicos as $value) {
		$new_tramite = Historico::find($value->id);
		$new_tramite->status   = 0;
		$new_tramite->save();
	}
}

// funcion para cambiar el historico a inactivo de las citassecundarias
function setHistoricos2($id_cita_secundaria)
{
	$historicos = HistoricoCitasSecundaria::where('id_cita_secundaria', $id_cita_secundaria)->get();

	foreach ($historicos as $value) {
		$new_tramite = HistoricoCitasSecundaria::find($value->id);
		$new_tramite->status   = 0;
		$new_tramite->save();
	}
}




function resolutores()
{
	//vemos los resolutores disponibles
	$resolutores =  User::where([
		['status', 1], //consultamos si el usario  esta activo
		['id_rol', 5], //consultamos rol resolutor
	])
		->pluck('id'); // retorno una lista de resolutores con id solamente

	return $resolutores;
}

function calidad()
{
	//vemos los calidad disponibles
	$calidad =  User::where([
		['id_rol', 2], //consultamos rol calidad
		['status', 1], //consultamos si el usario  esta activo
	])
		->pluck('id'); // retorno una lista de calidad con id solamente

	return $calidad;
}



function resolutores_working($resolutores_disponibles)
{

	// consultamos cantidad de citas asignadas a los resolutores
	$resolutores_asignados =    AsignacionCita::select('asignacion_citas.id_resolutor')
		->selectRaw('count(asignacion_citas.id) as cantidad')
		->RightJoin('users', 'users.id', 'asignacion_citas.id_resolutor')
		->whereIn('users.id', $resolutores_disponibles)  // permito que la consulta traiga resolutores que no tienen ticket AUN 
		->whereDate('asignacion_citas.created_at', date('Y-m-d')) //consultamos citas de hoy 
		->groupBy('asignacion_citas.id_resolutor')  	// agrupo por los resolutores
		->orderby('cantidad', 'asc') // ordeno por el registro que tenga menos tickets
		->get();


	return $resolutores_asignados;
}





function setResolutor($referencia)
{

   $proyectos = Proyecto::where('referencia',$referencia)
	->count();

	if($proyectos == 0){ //aca valido si ya hay proyectos creados con la referencia recibida para no volver a crear

			//obtengo el tramitecita que voy a crear en proyecto
		  $tramite  =  TramiteCita::where('referencia',$referencia)->first();

		 

	// creo el nuevo proyecto que se trabajara y este depende de una cita
	$proyecto 						    = new Proyecto();
	$proyecto->name             		 = $tramite->referencia; //el campo name es la referencia de los proyectos
	$proyecto->referencia             	 = $tramite->referencia; //el campo name es la referencia de los proyectos
	$proyecto->description     		  = $tramite->tramite->name;
	$proyecto->id_created_by		 	= auth()->user()->id;
	$proyecto->fecha_inicio		 	= date('Y-m-d H:i');
	$proyecto->id_cita		 			= $tramite->id_cita; // este es el id de la cita inicial de donde se añadieron los proyectos a validar y crear
	$proyecto->id_servicio		    	= $tramite->tramite->servicio->id; // con estas relaciones obtengo a que servicio pertenece el tramite
	$proyecto->save();

	// creo el historico del  proyecto 
	$historico 			  				   = new HistoricoProyecto();
	$historico->id_proyecto             		 = $proyecto->id;
	$historico->id_estadohistorico	     		  = 4; //este es el id de asignado proyecto segun mi catalogo de estados
	$historico->id_user	     				  =  auth()->user()->id;
	$historico->save();


	// //aca tengo que guardar la asignacion de cada proyecto creado
	$asignacion2 			          = new Asignacion_Proyecto();
	$asignacion2->id_resolutor        = siguienteResolutor2(); //funcion en helper2

	$asignacion2->id_calidad        = siguienteCalidad2(); //funcion en helper2

	$asignacion2->id_proyecto		  = $proyecto->id; // es el id del proyecto que se acaba de crear
	$asignacion2->save();

	
	}else{

		$old_proyecto = Proyecto::where('referencia',$referencia)->first();
		$old_proyecto->status = 1;
		$old_proyecto->save();

		$historico 			  				   = new HistoricoProyecto();
		$historico->id_proyecto             		 = $old_proyecto->id;
		$historico->id_estadohistorico	     		  = 15; //este es el id de asignado proyecto segun mi catalogo de estados
		$historico->id_user	     				  =  auth()->user()->id;
		$historico->save();
	
		


}

}



// funcion para añadir  record historico de un proyecto cuando este es reasignado a un nuevo resolutor

function reasignarResolutor($id_cita)
{

	$proyecto = Proyecto::where('id_cita', $id_cita)->first();

	// añado  el historico del  proyecto en caso es asignado el resolutor o reasignado manualmente
	$historico 			  				   = new HistoricoProyecto();
	$historico->id_proyecto             		 = $proyecto->id;
	$historico->id_estadohistorico	     		  = 5; //este es el id de asignado proyecto segun mi catalogo de estados
	$historico->id_user	     				  =  auth()->user()->id;
	$historico->save();
}

function fecha_agendada($id_cita)
{

	// return $id_cita;
	$fecha = Historico::where('id_cita', $id_cita)
		->where('status', 1)
		->orderby('created_at', 'DESC')->first();

	if ($fecha) {

		$otro = $fecha->fecha_agendada;
		$fecha = Carbon\Carbon::parse($fecha->fecha_agendada);
		// return $fecha->format('d/m/Y');
		$a =  $fecha->isoFormat('dddd D \d\e MMMM \d\e\l Y');
		$b = hora($otro);

		return $a .' Hora: ' .$b;


		// return $fecha->fecha_agendada;
	} else {
		return "Sin Agendar";
	}
}


function fecha_agendada2($id_cita)
{

	// return $id_cita;
	$fecha = HistoricoCitasSecundaria::where('id_cita_secundaria', $id_cita)
		->where('status', 1)
		->orderby('created_at', 'DESC')->first();

	if ($fecha) {

		$otro = $fecha->fecha_agendada;
		$fecha = Carbon\Carbon::parse($fecha->fecha_agendada);
		// return $fecha->format('d/m/Y');
		$a =  $fecha->isoFormat('dddd D \d\e MMMM \d\e\l Y');
		$b = hora($otro);

		return $a .' Hora: ' .$b;


		// return $fecha->fecha_agendada;
	} else {
		return "Sin Agendar";
	}
}



function fecha_firmada_bysindica($id_proyecto){

	$data['proyecto'] = Proyecto::find($id_proyecto);
	$data['historico'] =  $data['proyecto']->historico->where('id_estadohistorico',17)->first();
	$fecha = $data['historico']->created_at;
	return $a =  $fecha->isoFormat('D \d\e MMMM  Y');

}



function agendada($id_cita)
{

	// {{ date('d-m-Y',strtotime($cita->historico ? $cita->historico->fecha_agendada : 'Sin agendar')) }}

	// return $id_cita;
	$fecha = Historico::where('id_cita', $id_cita)
		->where('status', 1)
		->orderby('created_at', 'DESC')->count();
	return $fecha;
}



function resolutor_asignado($id_cita)
{

	$asignacion = AsignacionCita::where('id_cita', $id_cita)->orderby('created_at', 'DESC')->first();

	if ($asignacion) {
		return $asignacion->resolutor->name;
	} else {
		return "Sin Asignar";
	}
}

function validarDisponibilidad($fecha_agendada, $hora)
{
	$fecha = Historico::whereDate('historicos.fecha_agendada', $fecha_agendada) //consultamos citas segun fecha selecionada
		->where('status', 1)
		->where('hora', $hora)
		->get();

	return $fecha;
}

function validarDisponibilidad2($fecha_agendada, $hora)
{
	$fecha = HistoricoCitasSecundaria::whereDate('fecha_agendada', $fecha_agendada) //consultamos citas segun fecha selecionada
		->where('status', 1)
		->where('hora', $hora)
		->get();

	return $fecha;
}

// function mis_asignaciones($id_resolutor)
// {
// 	$mis_asignaciones = Asignacion_Proyecto::where('id_resolutor', $id_resolutor)->count();
// 	return $mis_asignaciones;
// }



function asignaciones($id_resolutor)
{
	$mis_asignaciones = Asignacion_Proyecto::where('id_resolutor', $id_resolutor)->where('status',1)->pluck('id_proyecto');
	return $mis_asignaciones;
}


function espacios($cantidad) //funcion para agregar espacios al final de un texto
{
	$espacios = '';
	for ($x = 0; $x <= $cantidad; $x++) {
		$espacios .= '<br>';
	  }
	return $espacios;
}
function fecha_dia($fecha)
{
	$date = $fecha;
	$date = Carbon\Carbon::parse($date)->locale('es_ES');
	return $date->isoFormat('dddd D \d\e MMMM \d\e\l Y');
}

function fecha_letra($fecha)
{
	$date = $fecha;
	$date = Carbon\Carbon::parse($date)->locale('es_ES');
	return $date->isoFormat('D \d\e MMMM \d\e\l Y');
}

function hora($hora)
{
	
	$date = $hora;
	
	$date = Carbon\Carbon::parse($date);
	
	// return $date->format('h:i');
	
	$hora = $date->format('h:i');
	
	// return $hora;

	 $a = '08:00';
	 $b = '12:00';
	 $c = '04:00';

	$a = strtotime($a);
	$b = strtotime($b);
	$mihora = strtotime($hora);

	if ($mihora >= $a && $mihora <= $b )
	return $hora = $date->format('h:i') . " AM";
	else
	return $hora = $date->format('h:i') . " PM";

}

function asueto($fecha)
{
	$fecha = Carbon\Carbon::parse($fecha);
	// return $fecha->format('d/m/Y');
	return $fecha->isoFormat('dddd D \d\e MMMM \d\e\l Y ');
}



function dia()
{
	$d = strftime("%d");
	$dia = '';

	switch ($d) {
		case '1':
			$dia = 'uno';
			break;
		case '2':
			$dia = 'dos';
			break;
		case '3':
			$dia = 'tres';
			break;
		case '4':
			$dia = 'cuatro';
			break;
		case '5':
			$dia = 'cinco';
			break;
		case '6':
			$dia = 'seis';
			break;
		case '7':
			$dia = 'siete';
			break;
		case '8':
			$dia = 'ocho';
			break;
		case '9':
			$dia = 'nueve';
			break;
		case '10':
			$dia = 'diez';
			break;
		case '11':
			$dia = 'once';
			break;
		case '12':
			$dia = 'doce';
			break;
		case '13':
			$dia = 'trece';
			break;
		case '14':
			$dia = 'catorce';
			break;
		case '15':
			$dia = 'quince';
			break;
		case '16':
			$dia = 'dieciséis';
			break;
		case '17':
			$dia = 'diecisiete';
			break;
		case '18':
			$dia = 'dieciocho';
			break;
		case '19':
			$dia = 'diecinueve';
			break;
		case '20':
			$dia = 'veinte';
			break;
		case '21':
			$dia = 'veintiuno';
			break;
		case '22':
			$dia = 'veintidos';
			break;
		case '23':
			$dia = 'veintitres';
			break;
		case '24':
			$dia = 'veinticuatro';
			break;
		case '25':
			$dia = 'veinticinco';
			break;
		case '26':
			$dia = 'veintiséis';
			break;
		case '27':
			$dia = 'veintisiete';
			break;
		case '28':
			$dia = 'veintiocho';
			break;
		case '29':
			$dia = 'veintinueve';
			break;
		case '30':
			$dia = 'treinta';
			break;
		case '31':
			$dia = 'treinta y un';
			break;
	}
	return $dia;
}

function mes()
{
	return $m = strftime("%B");
	// $mes = '';

	// switch ($m) {
	// 	case 'January':
	// 		$mes = 'enero';
	// 		break;
	// 	case 'February':
	// 		$mes = 'febrero';
	// 		break;
	// 	case 'March':
	// 		$mes = 'marzo';
	// 		break;
	// 	case 'April':
	// 		$mes = 'abril';
	// 		break;
	// 	case 'May':
	// 		$mes = 'mayo';
	// 		break;
	// 	case 'June':
	// 		$mes = 'junio';
	// 		break;
	// 	case 'July':
	// 		$mes = 'julio';
	// 		break;
	// 	case 'August':
	// 		$mes = 'agosto';
	// 		break;
	// 	case 'September':
	// 		$mes = 'septiembre';
	// 		break;
	// 	case 'October':
	// 		$mes = 'octubre';
	// 		break;
	// 	case 'November':
	// 		$mes = 'noviembre';
	// 		break;
	// 	case 'December':
	// 		$mes = 'diciembre';
	// 		break;
	// }
	// return $mes;
}

function anio()
{
	$a = strftime("%Y");
	$anio = '';

	switch ($a) {
		case '2021':
			$anio = 'dos mil ventiuno';
			break;
		case '2022':
			$anio = 'dos mil ventidos';
			break;
		case '2023':
			$anio = 'dos mil ventitres';
			break;
		case '2024':
			$anio = 'dos mil venticuatro';
			break;
		case '2025':
			$anio = 'dos mil venticinco';
			break;
		case '2026':
			$anio = 'dos mil veintiséis';
			break;
	}

	return $anio;
}

function numero_letra($numero){

	$formatterES = new \NumberFormatter('es', \NumberFormatter::SPELLOUT);
	return $formatterES->format($numero);
}
