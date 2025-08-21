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

                                    Que se me ha conferido audiencia en las Diligencias de Jurisdicción Voluntaria, <b><u> sobre rectificación de partida de {{ $mi_tramite->tramite->name  }}</u></b> del señor <b> {{ $partida ? $partida->nombre_segun_partida : 'SIN PARTIDA' }}</b>, en la cual comparece en carácter personal, para que se ordene en resolución final la rectificación de la
                                    
                                    <b> partida de {{ $mi_tramite->tramite->name }}  número <b> {{ $partida ? $partida->npartida : 'SIN PARTIDA' }}</b> , libro 
                                    <b>{{$partida ? $partida->libro : 'SIN PARTIDA'}}</b>, folio<b> {{ $partida ? $partida->folio : 'SIN PARTIDA' }}</b> que esta municipalidad 
                                    llevó en el año <b> {{ $partida ? $partida->anio : 'SIN PARTIDA' }}</b>.</b>   En el sentido que se establezca:
                                    <br>
                                  

                                    <br><br>

                                    En el sentido que se consignó erróneamente el (hacer referencia general sobre el error) del inscrito, pidiendo que se establezca:
                                        <br><br>
                                        a)Que el nombre correcto del padre del interesado es 
                                            <input class="form-control" style="width: 300px; display:inline" type="text" name="correcto" placeholder="Ingresa nombre correcto">

                                    
                                             y no 
                                            <input class="form-control" style="width: 300px; display:inline" type="text" name="incorrecto" placeholder="Ingresa nombre incorrecto">

                                              ,como erróneamente se consignó. 

                                        <br><br>
                                                          <!-- phone repeater -->
                              <div class="card-content">
                                    <div class="card-body">


                                            <div data-repeater-list="mis_observaciones">
                                                <div class="row">
                                                    <div class="col-12 mb-2">
                                                        <button class="btn btn-icon rounded-circle btn-primary" type="button" data-repeater-create>
                                                            <i class="bx bx-plus"></i>
                                                        </button>
                                                        <span class="ml-1 font-weight-bold text-primary">Agregar Observación</span>
                                                    </div>
   
                                                </div>
                                          
                                               
                                                <div class="row justify-content-between" data-repeater-item>
                                                    <div class="col-md-10 col-12 form-group d-flex align-items-center">

                                                       <textarea style="height:100px" class="form-control" name="observacion" id="observaciones" cols="30" rows="10"  placeholder="Ingrese su observación"></textarea>

                                                    </div>
    
                                         
                                                    <div class="col-md-1 col-12 form-group">
                                                        <button class="btn btn-icon btn-danger rounded-circle" type="button" data-repeater-delete>
                                                            <i class="bx bx-x"></i>
                                                        </button>

                                                    </div>
                                                </div>

                                            </div>
                                    </div>
                                </div>
                            <!-- /phone repeater -->

                            {!! Form::number('espacios',null,['class'=>'form-control','id'=>'espacios','placeholder'=>'Ingresa numero de espacios en caso necesites despues de las observaciones', 'min'=>0]) !!}

                                    <br>
                                    <br>
                                    En consecuencia, de conformidad a lo establecido en el artículo once de la Ley del Ejercicio Notarial de la Jurisdicción Voluntaria y Otras Diligencias, contesto la referida audiencia en el sentido que <b> NO ME OPONGO </b>,
                                     a sus pretensiones, ya que fueron probados los extremos de su petición, por lo que a usted, 
                                     <b>  PIDO:</b> a) me tenga por parte en el carácter que comparezco; b) que renuncio al resto del término que me corresponde c) se tenga evacuada la audiencia conferida en los
                                      términos antes relacionados; y d) se continúe con el trámite de ley.
                                    <br><br> 
                                    Señalo para que se me <b> notifique </b>en las oficinas de Sindicatura de la Alcaldía Municipal de San Salvador, ubicada entre la Avenida Cuscatancingo y la novena calle oriente, número trescientos veinte.  

                                    <br><br> 

                                    San Salvador, a los <b>{{dia()}} dias </b> del mes de <b>{{mes()}}</b> del año <b>{{anio()}}</b>.<br><br><br><br>                

										<p style="text-align: center;">LICDA. BEATRIZ LEONOR FLAMENCO DE CAÑAS<br>
                                        Sindica Municipal</p>

                                        <p class="text" style="text-align: justify;">
                                                
                                                {!!  iniciales_asignados($proyecto->id) !!}</p> <br>

                                        <hr>

                                        <!-- este es la segunda pagina  -->
                            {!! Form::number('espacios2',null,['class'=>'form-control','id'=>'espacios','placeholder'=>'Ingresa numero de espacios en caso necesites despues de la primera hoja', 'min'=>0]) !!}


                                    <div style="margin-top: 60px;">
                                        <p class="text" style="text-align: justify; line-height:30px ;">En  la  Alcaldía  Municipal de San Salvador,
                                         a las diez horas con cuarenta minutos del día  <b>{{dia()}} dias </b> del mes de <b>{{mes()}}</b> del año <b>{{anio()}}</b>.
                                         
                                         Notifiqué a la Licenciada <b></b> BEATRIZ LEONOR FLAMENCO DE CAÑAS, las presentes diligencias de rectificación de la partida de {{ $mi_tramite->tramite->name }} número
                                         <b> {{$partida ? $partida->npartida : 'SIN PARTIDA'}}</b> , libro <b> {{$partida ? $partida->libro : 'SIN PARTIDA'}}</b> , folio 
                                         <b> {{$partida ? $partida->folio : 'SIN PARTIDA'}}</b>  que esta municipalidad llevó en el año <b> {{ $partida ? $partida->anio : 'SIN PARTIDA' }}</b> a nombre del señor  
                                         <b> {{$partida ? $partida->nombre_segun_partida : 'SIN PARTIDA' }}</b> diligencia con el número de referencia asignado 
                                         <b>{{ $proyecto ? $proyecto->referencia : 'SIN PARTIDA'}}</b>. La Licenciada <b>BEATRIZ LEONOR FLAMENCO DE CAÑAS</b> en su carácter de Síndica Municipal de esta ciudad, se da por enterada y para constancia firma conmigo. <b>DOY FE</b>.  </p><br><br><br><br>  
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