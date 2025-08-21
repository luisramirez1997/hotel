<?php 

use App\Models\Menu;
use App\Models\SubMenu;
use App\User;
use App\Models\UserRol;
use App\Models\Cita;
use App\Models\holiday;
use App\Models\Partida;
use App\Models\RolAccesos;
use App\Models\Notificacion_Subsanar;
use App\Models\TramiteCita;
use App\Models\TramiteDoc;
use App\Models\Estado;
use App\Models\CitasSecundaria;
use App\Models\HistoricoCitasSecundaria;
use App\Models\Proyecto;
use App\Models\Historico;
use App\Models\HistoricoProyecto;
use App\Models\AsignacionCita;
use Carbon\Carbon;
use App\Asignacion_Proyecto;



function permiso($cita){

	return AsignacionCita::where('id_cita',$cita)->where('id_resolutor',auth()->user()->id)->get();
}


function semaforo($id_cita){ // funcion para verificar semaforo

	$proyecto = Proyecto::where('id_cita',$id_cita)->first();

	$data['creado'] =$proyecto->created_at;
	$data['hoy']  = Carbon::now();
  	 $data['diferencia'] =  $data['creado']->diffInDays($data['hoy'], false);
  //  $data['diferencia'] = $data['diferencia']  -1; // ESTE MENOS UNO ES PARA DAR UN DIA DE GRACIA ALOS OPERADORES

	  return $data['diferencia'];
}


function historicoproyecto($id_cita){ // ESTA FUNCION LA OCUPO PARA VER SI EL PROYECTO HA SIDO FINALIZADO Y ASI YA NO MOSTRAR EL SEMAFORO


	$proyecto = Proyecto::where('id_cita',$id_cita)->first();
	$historico =  HistoricoProyecto::where('id_proyecto',$proyecto->id)->orderBy('created_at','DESC')->first();

	if($historico->id_estadohistorico == 9){
		// return "Es nueve de finalizado";
		return 0;
	}else{
		// return "no ha sido finalizado este proyecto";
		return 1;
	}
}

function proyectEstado($num_referencia){

	
	$proyecto = Proyecto::where('referencia',$num_referencia)->first();
	$historico =  HistoricoProyecto::where('id_proyecto',$proyecto->id)->orderBy('created_at','DESC')->first();

	return $historico->id_estadohistorico;
}

function proyectEstado2($id_proyecto){

	
	//aca traemos el primer historico que resulta ya que esta ordenado por el creado mas reciente
	$historico =  HistoricoProyecto::where('id_proyecto',$id_proyecto)->orderBy('created_at','DESC')->first();
	$historico = $historico->estado->name;

	return $historico;
}



function color($referencia_proyecto){ //funcion para saber que color retornar al div de semaforo


	$proyecto = Proyecto::where('referencia',$referencia_proyecto)->first();


	$dias1 = $proyecto->tipo_urgencia->dias1;
	$dias2 = $dias1 + $proyecto->tipo_urgencia->dias2;



	$data['fecha_inicio'] = Carbon::parse($proyecto->fecha_inicio);
	$data['hoy']  = Carbon::now();

	$data['diferencia_confd'] =  $data['fecha_inicio']->diffInDays($data['hoy'], false);


	$data['findes']=  $data['hoy']->diffInDaysFiltered(function(Carbon $date) {
		return $date->isWeekend();
	  }, $data['fecha_inicio']);

	$data['holidays'] = holiday::where('status',1)
	->whereDate('fecha', '>=',  $data['fecha_inicio'] )
	->whereDate('fecha', '<=',  $data['hoy'] )  
	->get();

	$data['cont']= 0;

	foreach($data['holidays']  as $holiday){
		$dia = Carbon::parse($holiday->fecha);
		if($dia->isWeekend()){
			//no sumo porque ya resto los fines de semana
		}else{
			//este contador incrementa porque cae de lunes a vierens entonces tengo que restar este dia
			$data['cont']++;
		}
	}
	  // resto a la diferencia de hoy con proyecto de fecha inicial luego resto los findes y por ultimo los holidays
	$data['final'] =  $data['diferencia_confd']  - $data['findes'] - $data['cont'] ;

	
	if($data['final'] <= $dias1 ){
		// $date['conteo'] = 'dias1';
		// return "green";
		return $proyecto->tipo_urgencia->vga1;
	 
	}
	else if($data['final'] <=$dias2 ){
		// $date['conteo'] = 'dias2';
		
		// return "yellow";
		return $proyecto->tipo_urgencia->vga2;


	}else{
		// $date['conteo'] = 'dias3';
		// return "red";
		return $proyecto->tipo_urgencia->vga3;


	}
}

function fechainicio($referencia_proyecto){ // funcion para verificar semaforo segun fechainicio en caso se cambie el tipo de urgencia

	$proyecto = Proyecto::where('referencia',$referencia_proyecto)->first();

	    $data['fecha_inicio'] = Carbon::parse($proyecto->fecha_inicio);
        $data['hoy']  = Carbon::now();

        $data['diferencia_confd'] =  $data['fecha_inicio']->diffInDays($data['hoy'], false);


        $data['findes']=  $data['hoy']->diffInDaysFiltered(function(Carbon $date) {
            return $date->isWeekend();
          }, $data['fecha_inicio']);

        $data['holidays'] = holiday::where('status',1)
        ->whereDate('fecha', '>=',  $data['fecha_inicio'] )
        ->whereDate('fecha', '<=',  $data['hoy'] )  
        ->get();

        $data['cont']= 0;

        foreach($data['holidays']  as $holiday){
            $dia = Carbon::parse($holiday->fecha);
            if($dia->isWeekend()){
                //no sumo porque ya resto los fines de semana
            }else{
                //este contador incrementa porque cae de lunes a vierens entonces tengo que restar este dia
                $data['cont']++;
            }
        }
          // resto a la diferencia de hoy con proyecto de fecha inicial luego resto los findes y por ultimo los holidays
        $data['final'] =  $data['diferencia_confd']  - $data['findes'] - $data['cont'] ;



	  return $data['final'];
}

function filtro($id_cita){
 return Historico::where('id_cita', $id_cita )
	->where('status',1)
	->first();// con esto puedo mandar un array de horas
}

function actualizarfecha_inicio($id_proyecto){
	
	$proyecto = Proyecto::find($id_proyecto);
	$proyecto->fecha_inicio   =  Carbon::now();
	$proyecto->save();

}

function ver($id_estado){

	$nombre = Estado::find($id_estado);
	return $nombre->name;
}




function ejemplo_word1(){

	
// Creating the new document...
$phpWord = new \PhpOffice\PhpWord\PhpWord();

/* Note: any element you append to a document must reside inside of a Section. */

// Adding an empty Section to the document...
$section = $phpWord->addSection();
// Adding Text element to the Section having font styled by default...
$section->addText(
    '"Learn from yesterday, live for today, hope for tomorrow. '
        . 'The important thing is not to stop questioning." '
        . '(Albert Einstein)'
);

/*
 * Note: it's possible to customize font style of the Text element you add in three ways:
 * - inline;
 * - using named font style (new font style object will be implicitly created);
 * - using explicitly created font style object.
 */

// Adding Text element with font customized inline...
$section->addText(
    '"Great achievement is usually born of great sacrifice, '
        . 'and is never the result of selfishness." '
        . '(Napoleon Hill)',
    array('name' => 'Tahoma', 'size' => 10)
);

// Adding Text element with font customized using named font style...
$fontStyleName = 'oneUserDefinedStyle';
$phpWord->addFontStyle(
    $fontStyleName,
    array('name' => 'Tahoma', 'size' => 10, 'color' => '1B2232', 'bold' => true)
);
$section->addText(
    '"The greatest accomplishment is not in never falling, '
        . 'but in rising again after you fall." '
        . '(Vince Lombardi)',
    $fontStyleName
);

// Adding Text element with font customized using explicitly created font style object...
$fontStyle = new \PhpOffice\PhpWord\Style\Font();
$fontStyle->setBold(true);
$fontStyle->setName('Tahoma');
$fontStyle->setSize(13);
$myTextElement = $section->addText('"Believe you can and you\'re halfway there." (Theodor Roosevelt)');
$myTextElement->setFontStyle($fontStyle);


        $objWriter = \PhpOffice\PhpWord\IOFactory::createWriter($phpWord, 'Word2007');
        $objWriter->save('Appdividend.docx');
        return response()->download(public_path('Appdividend.docx'));

}


function word_ejemplo2(){
	$phpWord = new \PhpOffice\PhpWord\PhpWord();

// Define styles
$fontStyleName = 'myOwnStyle';
$phpWord->addFontStyle($fontStyleName, array('color' => 'FF0000'));

$paragraphStyleName = 'P-Style';
$phpWord->addParagraphStyle($paragraphStyleName, array('spaceAfter' => 95));

$multilevelNumberingStyleName = 'multilevel';
$phpWord->addNumberingStyle(
    $multilevelNumberingStyleName,
    array(
        'type'   => 'multilevel',
        'levels' => array(
            array('format' => 'decimal', 'text' => '%1.', 'left' => 360, 'hanging' => 360, 'tabPos' => 360),
            array('format' => 'upperLetter', 'text' => '%2.', 'left' => 720, 'hanging' => 360, 'tabPos' => 720),
        ),
    )
);

$predefinedMultilevelStyle = array('listType' => \PhpOffice\PhpWord\Style\ListItem::TYPE_NUMBER_NESTED);

// New section
$section = $phpWord->addSection();

// Lists
$section->addText('Multilevel list.');
$section->addListItem('List Item I', 0, null, $multilevelNumberingStyleName);
$section->addListItem('List Item I.a', 1, null, $multilevelNumberingStyleName);
$section->addListItem('List Item I.b', 1, null, $multilevelNumberingStyleName);
$section->addListItem('List Item II', 0, null, $multilevelNumberingStyleName);
$section->addListItem('List Item II.a', 1, null, $multilevelNumberingStyleName);
$section->addListItem('List Item III', 0, null, $multilevelNumberingStyleName);
$section->addTextBreak(2);

$section->addText('Basic simple bulleted list.');
$section->addListItem('List Item 1');
$section->addListItem('List Item 2');
$section->addListItem('List Item 3');
$section->addTextBreak(2);

$section->addText('Continue from multilevel list above.');
$section->addListItem('List Item IV', 0, null, $multilevelNumberingStyleName);
$section->addListItem('List Item IV.a', 1, null, $multilevelNumberingStyleName);
$section->addTextBreak(2);

$section->addText('Multilevel predefined list.');
$section->addListItem('List Item 1', 0, $fontStyleName, $predefinedMultilevelStyle, $paragraphStyleName);
$section->addListItem('List Item 2', 0, $fontStyleName, $predefinedMultilevelStyle, $paragraphStyleName);
$section->addListItem('List Item 3', 1, $fontStyleName, $predefinedMultilevelStyle, $paragraphStyleName);
$section->addListItem('List Item 4', 1, $fontStyleName, $predefinedMultilevelStyle, $paragraphStyleName);
$section->addListItem('List Item 5', 2, $fontStyleName, $predefinedMultilevelStyle, $paragraphStyleName);
$section->addListItem('List Item 6', 1, $fontStyleName, $predefinedMultilevelStyle, $paragraphStyleName);
$section->addListItem('List Item 7', 0, $fontStyleName, $predefinedMultilevelStyle, $paragraphStyleName);
$section->addTextBreak(2);

$section->addText('List with inline formatting.');
$listItemRun = $section->addListItemRun();
$listItemRun->addText('List item 1');
$listItemRun->addText(' in bold', array('bold' => true));
$listItemRun = $section->addListItemRun(1, $predefinedMultilevelStyle, $paragraphStyleName);
$listItemRun->addText('List item 2');
$listItemRun->addText(' in italic', array('italic' => true));
$footnote = $listItemRun->addFootnote();
$footnote->addText('this is a footnote on a list item');
$listItemRun = $section->addListItemRun();
$listItemRun->addText('List item 3');
$listItemRun->addText(' underlined', array('underline' => 'dash'));
$section->addTextBreak(2);

// Numbered heading
$headingNumberingStyleName = 'headingNumbering';
$phpWord->addNumberingStyle(
    $headingNumberingStyleName,
    array('type'   => 'multilevel',
          'levels' => array(
              array('pStyle' => 'Heading1', 'format' => 'decimal', 'text' => '%1'),
              array('pStyle' => 'Heading2', 'format' => 'decimal', 'text' => '%1.%2'),
              array('pStyle' => 'Heading3', 'format' => 'decimal', 'text' => '%1.%2.%3'),
          ),
    )
);
$phpWord->addTitleStyle(1, array('size' => 16), array('numStyle' => $headingNumberingStyleName, 'numLevel' => 0));
$phpWord->addTitleStyle(2, array('size' => 14), array('numStyle' => $headingNumberingStyleName, 'numLevel' => 1));
$phpWord->addTitleStyle(3, array('size' => 12), array('numStyle' => $headingNumberingStyleName, 'numLevel' => 2));

$section->addTitle('Heading 1', 1);
$section->addTitle('Heading 2', 2);
$section->addTitle('Heading 3', 3);


        $objWriter = \PhpOffice\PhpWord\IOFactory::createWriter($phpWord, 'Word2007');
        $objWriter->save('Appdividend.docx');
        return response()->download(public_path('Appdividend.docx'));

}



function conteo($tipo){

	switch ($tipo) {
		case "resolutores":		  
			$result = User::where('status',1)->where('id_rol',5)->count();
		  break;

		  case "proyecto":		  
			// $result = Proyecto::where('status',1)
			// ->whereMonth('created_at',date('m'))
			// ->count();


			         //consigo los proyectos del mes actual
			$result = HistoricoProyecto::whereMonth('created_at',date('m') )
			->groupby('id_proyecto')
			->pluck('id_proyecto')
			->count();

		  break;

		  case "observados":
		 
		// 	$result =  HistoricoProyecto::select('historico_proyectos.id_proyecto')
		//    ->join('proyectos','historico_proyectos.id_proyecto','proyectos.id')   
		//    ->whereMonth('historico_proyectos.created_at',date('m'))
		//    ->where('historico_proyectos.id_estadohistorico', 10) //traemos citas que esten observadas
		//    ->groupBy('historico_proyectos.id_proyecto')  	// agrupo por los proyectos
		//    ->get()
		//    ->count();

		$result = 0;

		   
		 break;

		 
		case "retiros":
		 
		// 	$result =   Cita::select('citas.id', 'citas.numero_referencia')
		// 	->join('historicos','historicos.id_cita','citas.id')     
		//    ->where('historicos.status',1)   //traemos la ultima cita agendada en historico
		//    ->where('citas.id_tipocita', 4) //traemos citas que esten en estado de retiro
		//    ->whereMonth('historicos.fecha_agendada',date('m'))
		// 	->groupby('citas.id')
		// 	->count();
		$result = 0;
		   
		 break;

		  case "hoy":
			$result =  Historico::where('status',1)
			->whereDay('fecha_agendada',date('d'))
			->get()
			->count();

			$result += HistoricoCitasSecundaria::where('status',1)
			->whereDay('fecha_agendada',date('d'))
			->get()
			->count();

			break;

			case "agendadas":

				$result =  Cita::join('historicos','historicos.id_cita','citas.id')
				->where('citas.id_estado',2) //cita agendada
				->where('citas.status',1)
				->where('historicos.status',1)
				->whereMonth('historicos.fecha_agendada',date('m')) //citas agendadas de este mes
				// ->get();
				->count();
		
				$result +=  CitasSecundaria::join('historico_citas_secundarias','historico_citas_secundarias.id_cita_secundaria','citas_secundarias.id')
				->where('citas_secundarias.id_estado',2) //cita agendada
			 //   ->where('citas_secundarias.status',1) //aca no aplica el status
				->where('historico_citas_secundarias.status',1)
				->whereMonth('historico_citas_secundarias.fecha_agendada',date('m')) //citas agendadas de este mes
				// ->get();
				->count();
		
				break;	   
				

				case "finalizados":

				// 	$result =  HistoricoProyecto::select('historico_proyectos.id_proyecto')
				// 	->whereMonth('historico_proyectos.created_at',date('m'))
				// 	->whereIn('historico_proyectos.id_estadohistorico', [4,5]) //traemos citas que esten asignadas o re asignadas
				//    ->groupBy('historico_proyectos.id_proyecto')  	// agrupo por los proyectos
				// 	->get()
				//    ->count();


				$result =  Cita::join('historicos','historicos.id_cita','citas.id')
				->where('citas.id_estado',3) //citafinalizada
				->where('citas.status',1)
				->where('historicos.status',1)
				->whereMonth('historicos.fecha_agendada',date('m')) //citas agendadas de este mes
				// ->get();
				->count();
		
				$result +=  CitasSecundaria::join('historico_citas_secundarias','historico_citas_secundarias.id_cita_secundaria','citas_secundarias.id')
				->where('citas_secundarias.id_estado',3) //citafinalizada
			 //   ->where('citas_secundarias.status',1) //aca no aplica el status
				->where('historico_citas_secundarias.status',1)
				->whereMonth('historico_citas_secundarias.fecha_agendada',date('m')) //citas agendadas de este mes
				// ->get();
				->count();
		
				break;	   
					
				
			case "calidad":

				$result = User::where('status',1)->where('id_rol',2)->count(); //traemos los usaios con rol admin

				break;	   
				
				

		 
		default:
		  echo "Your favorite color is neither red, blue, nor green!";
	  }

	  return $result;


}


function resolutores_working2($resolutores_disponibles)
{

	// consultamos cantidad de citas asignadas a los resolutores
	$resolutores_asignados =    Asignacion_Proyecto::select('asignacion_proyectos.id_resolutor')
		->selectRaw('count(asignacion_proyectos.id) as cantidad')
		->RightJoin('users', 'users.id', 'asignacion_proyectos.id_resolutor')
		->whereIn('users.id', $resolutores_disponibles)  // permito que la consulta traiga resolutores que no tienen ticket AUN 
		->whereDate('asignacion_proyectos.created_at', date('Y-m-d')) //consultamos citas de hoy 
		->groupBy('asignacion_proyectos.id_resolutor')  	// agrupo por los resolutores
		->orderby('cantidad', 'asc') // ordeno por el registro que tenga menos tickets
		->get();


	return $resolutores_asignados;
}

function calidad_working2($calidad_disponible)
{

	// consultamos cantidad de citas asignadas a los resolutores
	$calidad_asignados =    Asignacion_Proyecto::select('asignacion_proyectos.id_calidad')
		->selectRaw('count(asignacion_proyectos.id) as cantidad')
		->RightJoin('users', 'users.id', 'asignacion_proyectos.id_calidad')
		->whereIn('users.id', $calidad_disponible)  // permito que la consulta traiga calidad que no tienen ticket AUN 
		->whereDate('asignacion_proyectos.created_at', date('Y-m-d')) //consultamos citas de hoy 
		->groupBy('asignacion_proyectos.id_calidad')  	// agrupo por los resolutores
		->orderby('cantidad', 'asc') // ordeno por el registro que tenga menos tickets
		->get();


	return $calidad_asignados;
}


function siguienteResolutor2(){
	
	$resolutores = resolutores(); // consulto los resolutores disponibles
	$resolutores_asignados = resolutores_working2($resolutores); // consulto los resolutores ya asignados

	//      VERIFICO SI LA MISMA CANTIDAD DE RESOLUTORES DISPONIBLES ES LA MISMA CANTIDAD QUE LA DE RESOLUTORES ASIGNADOS
	if ($resolutores->count() == $resolutores_asignados->count()) {

		$siguiente =  $resolutores_asignados->first(); // obtenemos el primer resolutor que tenga menos citas asignadas
		$siguiente = $siguiente->id_resolutor;
		//  return $siguiente;
	} else { // es xq algun resolutor aun no tiene cita asignada
		$array_1 = $resolutores->toArray();
		$array_2 = $resolutores_asignados->pluck('id_resolutor')->toArray();
		$result  = array_diff($array_1, $array_2);
		$x = array_values($result);

		$siguiente =  $x[0];
		//  return $x[0];      
	}
	return $siguiente;
}


function siguienteCalidad2(){
	
	$calidad = calidad(); // consulto los calidad disponibles
	$calidad_asignados = calidad_working2($calidad); // consulto los calidad ya asignados

	//      VERIFICO SI LA MISMA CANTIDAD DE calidad DISPONIBLES ES LA MISMA CANTIDAD QUE LA DE calidad ASIGNADOS
	if ($calidad->count() == $calidad_asignados->count()) {

		$siguiente =  $calidad_asignados->first(); // obtenemos el primer resolutor que tenga menos citas asignadas
		$siguiente = $siguiente->id_calidad;
		//  return $siguiente;
	} else { // es xq algun calidad aun no tiene cita asignada
		$array_1 = $calidad->toArray();
		$array_2 = $calidad_asignados->pluck('id_calidad')->toArray();
		$result  = array_diff($array_1, $array_2);
		$x = array_values($result);

		$siguiente =  $x[0];
		//  return $x[0];      
	}
	return $siguiente;
}

function resolutor_asignado2($id_proyecto)
{

	$asignacion = Asignacion_Proyecto::where('id_proyecto', $id_proyecto)->where('status',1)->orderby('created_at', 'DESC')->first();


	if ($asignacion) {
		return $asignacion->resolutor->name;
	} else {
		return "Sin Agendar";
	}
}

function calidad_asignado2($id_proyecto)
{

	$asignacion = Asignacion_Proyecto::where('id_proyecto', $id_proyecto)->where('status',1)->orderby('created_at', 'DESC')->first();


	if ($asignacion) {
		return $asignacion->calidad->name;
	} else {
		return "Sin Agendar";
	}
}

function reasignarResolutor2($id_proyecto)
{

	$proyecto = Proyecto::where('id', $id_proyecto)->first();

	// añado  el historico del  proyecto en caso es asignado el resolutor o reasignado manualmente
	$historico 			  				   = new HistoricoProyecto();
	$historico->id_proyecto             		 = $proyecto->id;
	$historico->id_estadohistorico	     		  = 5; //este es el id de asignado proyecto segun mi catalogo de estados
	$historico->id_user	     				  =  auth()->user()->id;
	$historico->save();
}

function actualizacion_urgencia($id_proyecto)
{

	$proyecto = Proyecto::where('id', $id_proyecto)->first();

	// añado  el historico del  proyecto en caso es asignado el resolutor o reasignado manualmente
	$historico 			  				   = new HistoricoProyecto();
	$historico->id_proyecto             		 = $proyecto->id;
	$historico->id_estadohistorico	     		  = 12; //este es el id para el cambio de urgencias
	$historico->id_user	     				  =  auth()->user()->id;
	$historico->save();
}

function actualizacion_reagenda($id_proyecto)
{

	$proyecto = Proyecto::where('id', $id_proyecto)->first();

	// añado  el historico del  proyecto en caso es asignado el resolutor o reasignado manualmente
	$historico 			  				   = new HistoricoProyecto();
	$historico->id_proyecto             		 = $proyecto->id;
	$historico->id_estadohistorico	     		  = 2; //este es el id para agendada
	$historico->id_user	     				  =  auth()->user()->id;
	$historico->save();
}

function actualizacion_notificacion($id_proyecto)
{

	$proyecto = Proyecto::where('id', $id_proyecto)->first();

	// añado  el historico del  proyecto en caso es asignado el resolutor o reasignado manualmente
	$historico 			  				   = new HistoricoProyecto();
	$historico->id_proyecto             		 = $proyecto->id;
	$historico->id_estadohistorico	     		  = 19; //este es el id para el cambio de urgencias
	$historico->id_user	     				  =  auth()->user()->id;
	$historico->save();
}


// funcion para cambiar el historico a inactivo y solo dejar un activo de las asignacions de proyectos a los resolutores
function setAsignacionProyectos($id_proyecto)
{

	$asignaciones = Asignacion_Proyecto::where('id_proyecto', $id_proyecto)->get();

	foreach ($asignaciones as $value) {
		$new_tramite = Asignacion_Proyecto::find($value->id);
		$new_tramite->status   = 0;
		$new_tramite->save();
	}
}




function verproyecto($referencia_tramite){
	$proyecto = Proyecto::where('referencia',$referencia_tramite)->where('status',1)->get();

	//si encontramos u n proyecto con el numero de referencia del tramite de la cita devolvemos true
	if($proyecto->count() == 1){
		return false;
	}else{
		return true;
	}

}
											
function avanzado($id_estado){ //esta funcion la ocupo solamente si quiereo buscar por defecto proyectos con el estado en su ultimo historico

		//busco en historico los proyectos que han tenido el estado buscado en request
		$data['historicos'] = HistoricoProyecto::select('id_proyecto')
		->where('id_estadohistorico',$id_estado)
		->groupby('id_proyecto')
		->pluck('id_proyecto');

		$data['validados'] = array();
		$data['proyectos'] = Proyecto::whereIn('id',$data['historicos'] )->get();

 		 foreach($data['proyectos'] as $proyecto){ //recorro todos los proyectos que coincidieron con la busqueda

			//valido para obtener los proyectos que su ultimo estado registrado sea el seleccionado
			if($proyecto->Historico->last()->id_estadohistorico   == $id_estado){
				$data['validados'] = [
					$proyecto->id,
				];
			}
		}

  			//retornamos por ultimo los proyectos que si estan en esa estado como ultimo en su historico
  			return  $data['proyectos'] =  Proyecto::whereIn('id', $data['validados'])
			->orderby('created_at','DESC')
			  ->paginate(12);

}

//esta funcion me sirve para validar y obtener proyectos que su ultimo historico sea el del historial
// function validados($id_estado){


//                          //busco en historico los proyectos que han tenido el estado buscado en request
//                          $data['asignaciones'] = Asignacion_Proyecto::select('id_proyecto')
//                          ->where('id_resolutor',auth()->user()->id)
//                          ->pluck('id_proyecto');
                     
//                          $data['validados'] = array();
//                          $data['proyectos'] = Proyecto::whereIn('id',$data['asignaciones'] )->get();


//                          foreach($data['proyectos'] as $proyecto){ //recorro todos los proyectos que coincidieron con la busqueda

//                              //valido para obtener los proyectos que su ultimo estado registrado sea el seleccionado
//                              if($proyecto->Historico->last()->id_estadohistorico   == $id_estado){
//                                  $data['validados'][] = $proyecto->id;
//                              }
//                          }

//                          //retornamos por ultimo los proyectos que si estan en esa estado como ultimo peldaño
//                         return  $data['proyectos'] =  Proyecto::whereIn('id', $data['validados'])
// 						->orderby('created_at','DESC')
// 						->paginate(4);

//esta comentada porque ocupo funcion validados2 donde ya puedo decidir si quiero el ultimo en coincidencia o cualquier coincidencia en historico guardado
// } 

	function validados2($id_estado){


		//verifico si es resolutor para solo enviar sus propios proyectos
		if(auth()->user()->id_rol == 5){
			$data['asignaciones'] = Asignacion_Proyecto::select('id_proyecto')
			->where('id_resolutor',auth()->user()->id)->pluck('id_proyecto');

		//busco en historico los proyectos que han tenido el estado buscado en request
		 $data['historicos'] = HistoricoProyecto::select('id_proyecto')
		 ->whereIn('id_proyecto',$data['asignaciones'])
		 ->where('id_estadohistorico',$id_estado)
		 ->groupby('id_proyecto')
		 ->pluck('id_proyecto');

		}else{ //sino es resolutor le envio todos los proyectos

			//busco en historico los proyectos que han tenido el estado buscado en request
			$data['historicos'] = HistoricoProyecto::select('id_proyecto')
			//->whereIn('id_proyecto',$data['asignaciones'])
			->where('id_estadohistorico',$id_estado)
			->groupby('id_proyecto')
			->pluck('id_proyecto');
		}


 
		// $data['validados'] = array();
	//	 $data['proyectos'] = Proyecto::whereIn('id',$data['historicos'] )->get();

 		// 	 foreach($data['proyectos'] as $proyecto){ //recorro todos los proyectos que coincidieron con la busqueda
 		//  //valido para obtener los proyectos que su ultimo estado registrado sea el seleccionado
		// 	 if($proyecto->Historico->last()->id_estadohistorico   == $id_estado){
		// 		$data['validados'][] = $proyecto->id;
        //                                 }
        //                                }
			//retorna proyectos que solamente su ultimo estado es el mismo al que se busca
			// return $data['proyectos'] =  Proyecto::whereIn('id', $data['validados'])->paginate(4);

			//retorna proyectos que alguna ves estuvieron en el estado a buscar
			return $data['historicos'];
	}




function anulacion_activacion($id_proyecto, $id_estado){

	$proyecto = Proyecto::find($id_proyecto);

	if($id_estado == 14 ){ // id 14 es anulando proyecto
		$proyecto->status = 0;
	 } elseif ($id_estado == 15 ) 
	 { //id 15 es de reanudar proyecto
		$proyecto->status = 1;
	 }

	$proyecto->save();

}

function observacion_validacion_firma($id_proyecto, $id_estado){

	$proyecto = Proyecto::find($id_proyecto);
	
	if($id_estado == 8 ){ // id 8 es validando proyecto por admin/calidad
		$proyecto->validacion = 1;
	 } elseif ($id_estado == 10 ) 
	 { //id 15 es de observar proyectoproyecto por admin/calidad
		$proyecto->validacion = 0;
	 }elseif ($id_estado == 17){
		 $proyecto->firma = 1;
	 }

	$proyecto->save();
}


// funcion para eliminar las partidas  de 1 cita segun su tramite
function deletePartidas($id_cita, $id_tramite, $id_tramitecita)
{
	$referencia_tramite = TramiteCita::findorFail($id_tramitecita);


	$partidas = Partida::where('id_cita',$id_cita)
	->where('id_tramite',$id_tramite)
	->get();

	foreach ($partidas as $value) {
		$old = Partida::find($value->id);
		$old->delete();
	}

	//tambien borro cualquier proyecto que se haya creado antes

	$proyectos = Proyecto::where('referencia',$referencia_tramite->referencia)
	->get();

	foreach ($proyectos as $value) {
		$old = Proyecto::find($value->id);
		$old->delete();
	}

}

// funcion para eliminar las partidas  de 1 proyecto ya creado
function deletePartidas2($tramite_referencia)
{

	$partidas = Partida::where('tramite_referencia',$tramite_referencia)->get();

	foreach ($partidas as $value) {
		$old = Partida::find($value->id);
		$old->delete();
	}
	//luego borramos el tramite cita que se genera al crear una cita


	$tramites = TramiteCita::where('referencia',$tramite_referencia)->get();

	foreach ($tramites as $value) {
		$old = TramiteCita::find($value->id);
		$old->delete();
	}

}

// funcion original para setear partidas secundarias pero se actulizara por que partida es por proyecto no por cita
function setPartidasSecundarias($id_cita, $id_tramite)
{

	
	$partidas = Partida::where('id_cita',$id_cita)
	->where('id_tramite',$id_tramite)
	->get();


	foreach ($partidas as $value) {
		$new_tramite = Partida::find($value->id);
		$new_tramite->principal   = 0;
		$new_tramite->save();
	}

	
}


// funcion nueva para cambiar segun el numero referencia del proyecto

function setPartidasSecundarias2($referencia)
{

	
	$partidas = Partida::where('tramite_referencia',$referencia)
	->get();


	foreach ($partidas as $value) {
		$new_tramite = Partida::find($value->id);
		$new_tramite->principal   = 0;
		$new_tramite->save();
	}

	
}

function estados_proyectos(){  //estados que se ven en el select delos proyectos segun rol

	

	if(auth()->user()->id_rol == 1 || auth()->user()->id_rol == 2){
		
		$data['estados']  =  Estado::where('status',1)->where('tipo',0)
		->whereIn('id', ['6,','7','8,','10','14,','15','17']) 

		->orderBy('created_at','DESC')->pluck('name','id');

	}else if ((auth()->user()->id_rol == 3)) { // rol de notificador
		
		$data['estados']  =  Estado::where('status',1)
		->whereIn('id', ['6,','7']) 
	   ->where('tipo',0)->orderBy('created_at','DESC')->pluck('name','id');
	   
	}else if (auth()->user()->id_rol == 4 || (auth()->user()->id_rol == 5)) { //RECEPCIONISTA O RESOLUTOR
			
		$data['estados']  =  Estado::where('status',1)
			->whereIn('id', ['6,','16']) 
		   ->where('tipo',0)->orderBy('created_at','DESC')->pluck('name','id');
			}

	return $data['estados'] ;

}

function exepcion($id_proyecto){
	$proyecto = Proyecto::find($id_proyecto);
}
function iniciales($id_user){


		$user = User::find($id_user);

		$data['nombre'] = $user->name;
        $data['nam'] = substr($data['nombre'],0)[0];

        $data['apellido'] = $user->apellido;
        $data['ape'] = substr($data['apellido'],0)[0];

        $data['final'] =  $data['nam']  . $data['ape'] ;
        $data['final'] =  strtoupper($data['final']);

        return $data['final'];
}

function iniciales_asignados($id_proyecto)
{

	$asignacion = Asignacion_Proyecto::where('id_proyecto', $id_proyecto)->where('status',1)->orderby('created_at', 'DESC')->first();

	$data['elaborado_by'] = iniciales($asignacion->id_resolutor);
	$data['revisado_by'] = iniciales($asignacion->id_calidad);
	//id_resolutor y id_calidad
	$ver = 'Elab.: '. $data['elaborado_by'] .' y Rev. :' . $data['revisado_by']  ;

	return $ver;

}


function contar_notificaciones($id_proyecto){

	$noti =  Notificacion_Subsanar::where('id_proyecto', $id_proyecto)->count();
	return $noti;
}



//funcion para obtener los proyectos que si han sido notificados de subsanar
function proyectos_notificados_subsanar($proyectos_id){ //recibe de parametro los proyectos id a revisar

	  //aca conseguiremos los proyectos que sihan sido proyectos_notificados
	  $data['proyectos_notificados'] = Proyecto::whereIn('proyectos.id',$proyectos_id)
	  ->join('Notificaciones_Subsanar', 'Notificaciones_Subsanar.id_proyecto', 'proyectos.id')
	  ->pluck('proyectos.id');

	  return $data['proyectos_notificados'];

}

function proyectos_lista($id_proyectos){ //proyectos notificados de subsanar
 //luego los mando para evitar problemas con las relaciones del previo join
 $data['proyectos'] = Proyecto::whereIn('proyectos.id',$id_proyectos)
 ->orderBy('created_at','DESC')->paginate(12);
 return  $data['proyectos'] ;
}


//con esta funcion crearemos nuestra nueva cita de subsanar
	//recibimos como paramentro la info de la cita inicial para copidar datos
	// y el $proyecto actual

function nueva_cita_subsanar($info_cita_inicial, $proyecto_actual){ 	

	//

return $info_cita_inicial;	      


	// $data['citas_subsanar'] = Cita::where('id',$data['proyecto']->id_cita)
	// ->where('id_tipocita',1) // 1 igual a tipo cita subsanar
	// ->count();
}

function solicitada_agendada($id){

	if($id == 1){
		return 'Solicitadas';
	}else{
		return 'Agendadas';
	}
}

function proyectos_ordenados(){

	//consigo el orden de lo que se ha hido haciendo en los proyectos y consigo sus id
	$data['id_proyectos'] = HistoricoProyecto::orderby('created_at','desc')->pluck('id_proyecto');

	//ahora solo consigo el valor de esos id que no sean repetidos, y  como ya esta ordenando el orden va perfecto
	$data['id_proyectos'] = array_unique($data['id_proyectos']->toArray());

  //////FUNCION DE INTERNET PARA ORDENAR SEGUN YA TENGO EN EL ARRAY PREVIO/////////////////
   $ids = $data['id_proyectos'];
	 
   $orders = array_map(function($item) {
	  return "id = {$item} desc";
	  }, $ids);

  $rawOrder = implode(', ', $orders);
  ///////////////////////

return   $data['proyectos']  = Proyecto::whereIn('id', $ids)->orderByRaw($rawOrder)->paginate(12);
}

function ordenar_proyectos($id_proyectos){

	//consigo el orden de lo que se ha hido haciendo en los proyectos y consigo sus id
	$data['id_proyectos'] = HistoricoProyecto::whereIn('id_proyecto',$id_proyectos)->orderby('created_at','desc')->pluck('id_proyecto');

	//ahora solo consigo el valor de esos id que no sean repetidos, y  como ya esta ordenando el orden va perfecto
	$data['id_proyectos'] = array_unique($data['id_proyectos']->toArray());

  //////FUNCION DE INTERNET PARA ORDENAR SEGUN YA TENGO EN EL ARRAY PREVIO/////////////////
   $ids = $data['id_proyectos'];
	 
   $orders = array_map(function($item) {
	  return "id = {$item} desc";
	  }, $ids);

  $rawOrder = implode(', ', $orders);
  ///////////////////////

return   $data['proyectos']  = Proyecto::whereIn('id', $ids)->orderByRaw($rawOrder)->paginate(12);
}