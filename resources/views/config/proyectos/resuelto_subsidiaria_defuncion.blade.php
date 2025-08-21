@extends('admin.index')

@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb rounded-pill">
    <li class="breadcrumb-item"><a href="/"><i class="bx bx-home"></i></a></li>
            <li class="breadcrumb-item"><a href="/proyectos/individual/{{  $proyecto->id }}">Proyecto {{ $proyecto->referencia}} </a></li>
            <li class="breadcrumb-item active" aria-current="page"> {!! $proyecto->tipo_modelo() !!} para {{ $mi_tramite->tramite->name }} </li>
    </ol>
</nav>
@endsection


@section('content')
<div class="row">
    <div class="col-12 col-sm-12">
        <div class="content-body">
            <div class="row">
                <div class="col-md-10">



                </div>

            </div>
        </div>
    </div>
</div>

<!-- BEGIN: Content-->

<div class="content-body">
    <!-- app invoice View Page -->
    <section class="invoice-view-wrapper">
        <div class="row">
            <!-- invoice view page -->
            <div class="col-xl-9 col-md-8 col-12">
                <div class="card">
                    <div class="card-content">
                        <div class="card-body pb-0 mx-25">
                        {!! Form::open(['url'=>['proyectos/resueltopdf'], 'method'=>'post', 'class'=>'contact-repeater']) !!}
                            <div class="container">
                                <div class="row">
                                <div class="col">
                                        <img class="center" src="/img/logo/sindi.png" ; style="width: 450; height:auto">

                                    </div>
                                </div>


                                <!-- logo and title -->

                                <div class="col-12 font-weight-bold" style="margin-top: 50px">
                                </br>
                                    <div>
                                    <p><b>REF.:{{ $proyecto->referencia}}</b></p>
                                    <p><b>NOTARIO: {{$proyecto->cita->nombre_notario}}</b></p></br>

                                    <p class="text" style="text-align: justify; line-height:30px ;"><b>BEATRIZ LEONOR FLAMENCO DE CAÑAS</b>, mayor de edad, Abogada y notario, de este domicilio, 
                                     actuando en mi calidad de SÍNDICA MUNICIPAL, de esta ciudad según lo compruebo con la fotocopia de credencial de mi personería, la cual agrego debidamente certificada por notario,
                                     a usted MANIFIESTO:
                                        <br><br>

                                    Que se me ha conferido audiencia en las Diligencias de Jurisdicción Voluntaria, <b><u> sobre 
                                    subsidiaria de partida de {{ $mi_tramite->tramite->name  }}</u></b> del señor <b> {{ $partida ? $partida->nombre_segun_partida : 'SIN PARTIDA' }}</b>, 
                                    comparece la señora (en caso de apoderado), para que se ordene en resolución final el establecimiento subsidiario el nacimiento del señor (nombre de la persona a inscribir).


                                    <br><br>

                                    Haciendo constar que el señor: (nombre y datos acreditados en la diligencia de la persona a inscribir), 
                                    sexo, nació a las ------horas con -------- minutos del día ----- de ------ del año mil novecientos 
                                    noventa y ------, en Hospital -----------,  jurisdicción de San Salvador, departamento de San Salvador,
                                    hijo de la señora -----------, de ------------ años de edad en la fecha del nacimiento del solicitante, 
                                    profesión u oficio, originaria de ----------, Departamento de ---------- y del domicilio de ---------,
                                    Departamento de ------------- y de nacionalidad Salvadoreña, en aquella época con Cédula
                                    de Identidad Personal Número ---------------, actualmente portadora de su Documento Único de 
                                    Identidad número ------------.
                                 
                                    <br>
                                  

                                    <br><br>

                            {!! Form::number('espacios',null,['class'=>'form-control','id'=>'espacios','placeholder'=>'Ingresa numero de espacios en caso necesites despues de las observaciones', 'min'=>0]) !!}

                                    <br><br>
                                     
                                    
                                    En consecuencia, de conformidad a lo establecido en el artículo doce de la Ley del Ejercicio Notarial de 
                                    la Jurisdicción Voluntaria y Otras Diligencias, contesto la referida audiencia en el sentido que
                                    <b> NO ME OPONGO, </b> a sus pretensiones, ya que fueron probados los extremos de su petición, por lo que a usted, 
                                    <b> PIDO: </b> a) me tenga por parte en el carácter que comparezco; b) que renuncio al resto del término
                                     que me corresponde c) se tenga evacuada la audiencia conferida en los términos antes relacionados; y 
                                     d) se continúe con el trámite de ley.
                                    
                                    
                                    
                                    <br><br> 
                                    Señalo para que se me <b> notifique </b>en las oficinas de Sindicatura de la Alcaldía Municipal de San Salvador, 
                                    ubicada entre la Avenida Cuscatancingo y la novena calle oriente, número trescientos veinte.  

                                    <br><br> 

                                    San Salvador, a los <b>{{dia()}} dias </b> del mes de <b>{{mes()}}</b> del año <b>{{anio()}}  (Fecha de resolución) </b>.<br><br><br><br>                

										<p style="text-align: center;">LICDA. BEATRIZ LEONOR FLAMENCO DE CAÑAS<br>
                                        Sindica Municipal</p>

                                        <p class="text" style="text-align: justify;">
                                                
                                                {!!  iniciales_asignados($proyecto->id) !!}</p> <br>

                                        <hr>

                                        <!-- este es la segunda pagina  -->
                            {!! Form::number('espacios2',null,['class'=>'form-control','id'=>'espacios','placeholder'=>'Ingresa numero de espacios en caso necesites despues de la primera hoja', 'min'=>0]) !!}


                                    <div style="margin-top: 60px;">
                                        <p class="text" style="text-align: justify; line-height:30px ;">
                                    
                                    
                                        En  la  Alcaldía  Municipal de San Salvador, a las catorce horas con veinticuatro minutos (hora de entrega del documento para su revisión. Si han subsanado posteriormente
                                         al inicio de las diligencias se tomara ese día y hora)  del día veintiséis de octubre de dos mil veintiuno (Día en el que se reciben los documentos y si han subsanado 
                                         se tomara ese día y hora). Notifiqué a la Licenciada <b> BEATRIZ LEONOR FLAMENCO DE CAÑAS,</b> las presentes diligencias subsidiarias de partida de nacimiento, 
                                         a nombre de (nombre de la persona inscrita y si se presenta como interesada otra persona) diligencia con el número de referencia asignado {{ $proyecto->referencia }}. 
                                         La Licenciada <b> BEATRIZ LEONOR FLAMENCO DE CAÑAS</b> en su carácter de Síndica Municipal de esta ciudad, se da por enterada y para constancia firma conmigo. DOY FE.  
                                    
                                    </p><br><br><br><br>  
                                        <p style="text-align: center;">LICDA. BEATRIZ LEONOR FLAMENCO DE CAÑAS<br>
                                            Sindica Municipal</p>
                                    </div>
                                    <p class="text" style="text-align: justify;">
                                                
                                                {!!  iniciales_asignados($proyecto->id) !!}</p> <br>

                                    </div>

                                    
                                </div>
                                <br>
          
                                    {!! Form::hidden('id_proyecto',$proyecto->id) !!}
                

                                
                              
                            </div>
                            
                        </div>
                    </div>
                </div>
            </div>


            <!-- invoice action  -->
            <div class="col-xl-3 col-md-4 col-12">
                <div class="card invoice-action-wrapper shadow-none border">
                    <div class="card-body">
                        <div class="invoice-action-btn">
                            <button formtarget="_blank" class="btn btn-outline-dark btn-lg btn-block">
                                <i class="bx bx-printer"></i>
                                Imprimir
                            </button>

                                <!-- <a href="/citas/storeretiro/{{  $proyecto->id_cita }}" class="btn btn-outline-dark btn-lg btn-block">
                                    <i class="bx bx-calendar"></i>
                                    Agendar Cita
                                </a> no ocupo ya que agendo en otro lado -->


                                @if(empty($partida))
                                
                                <a  href="#"  class="btn btn-outline-dark btn-lg btn-block" data-toggle="modal" data-target="#store_partida" type="submit" >
                                    <i class="bxs-calendar-edit"></i>
                                    Añadir Partida Principal
                                </a>
                                @else
                                <a  href="#"  class="btn btn-outline-dark btn-lg btn-block" data-toggle="modal" data-target="#partida" type="submit" >
                                    <i class="bxs-calendar-edit"></i>
                                    Editar Partida Principal
                                </a>

                                @endif


                                </div>

                    </div>
                </div>
            </div>
    {!! Form::close() !!}	
    </section>
</div>


									<!-- MODAL PARTE -->
									@include('config.proyectos.modal')
									<!--  -->


<!-- END: Content-->
@endsection
@section('css_vendor')
<link rel="stylesheet" type="text/css" href="{{ mix('/css/vendor/swiper.min.css') }}">
@endsection

@section('css_page')
<link rel="stylesheet" type="text/css" href="{{ mix('/css/page/search.css') }}">
<link rel="stylesheet" type="text/css" href="{{ mix('/css/page/swiper.css') }}">
@endsection

<style>
    .center {
        display: block;
        margin-left: auto;
        margin-right: auto;
        width: 50%;
        height: 210;
    }

    
</style>
@section('js_page')
<script src="{{ mix('/js/page/swiper.min.js') }}"></script>
<script src="{{ mix('/js/vendor/js/forms/repeater/jquery.repeater.min.js') }}"></script>

<script src="{{ mix('/js/scripts/forms/form-repeater.js') }}"></script>

@endsection

@section('js_custom')
<script src="{{ mix('/js/custom/page-search.js') }}"></script>

<script>
    var token = '{{csrf_token()}}';
</script>


@endsection