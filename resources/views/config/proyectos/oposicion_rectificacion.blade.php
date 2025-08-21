@extends('admin.index')

@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb rounded-pill">
        <li class="breadcrumb-item"><a href="/"><i class="bx bx-home"></i></a></li>
            <li class="breadcrumb-item"><a href="/proyectos/individual/{{  $proyecto->id }}">Proyecto {{ $proyecto->referencia}} </a></li>
            <li class="breadcrumb-item active" aria-current="page">Modelo de Oposición Rectificación</li>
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
                                {!! Form::open(['url' => ['proyectos/oposicionpdf'], 'method' => 'post',  'class'=>'contact-repeater']) !!}
                                    
                                    {!! Form::hidden('id_proyecto', $proyecto->id ) !!}
                                    {!! Form::hidden('id_pdf', 1 ) !!}


                                    <div class="container">
                                        <div class="row">
                                            <div class="col">
                                                <img class="center" src="/img/logo/sindi.png"
                                                    style="width: 450; height:auto">
                                            </div>
                                        </div>


                                    <!-- logo and title -->

                                    <div class="col-12 font-weight-bold" style="margin-top: 50px">
                                        <div>
                                            <p><b>REF.:{{ $proyecto->referencia }}</b></p>

                                            <p class="text" style="text-align: justify; line-height:30px ;">
                                            Alcaldía Municipal de San Salvador,

                                            <input class="form-control" style="width:330px; display:inline" type="text" name="hora_resolucion" value="{{ $hora }} ">
                                            <input class="form-control" style="width:530px; display:inline" type="text" name="fecha_resolucion" value="{{ $fecha }} ">
                                                    <!-- {{ $fecha_resolucion }} -->

                                                     <br><br>
                                                  
                                

                                                    <!-- Por recibidas las diligencias de Jurisdicción Voluntaria, sobre
                                                    Rectificación de Partida de matrimonio de los señores
                                                    <b>{{ $proyecto->cita->nombre_interesado }}</b>, compareciendo la señora
                                                    {!! Form::text('senora', null, ['class' => 'form-control', 'id' => 'senora', 'placeholder' => 'Nombre completo', 'required']) !!} en carácter personal, compareciendo ante los oficios
                                                    Notariales del licenciado <b>{{ $proyecto->cita->nombre_notario }}</b>.<br><br> -->




                                                    <b><u>   HECHOS Y PRETENSIONES</u>  </b><br><br>
                                                  
                                                    Que se me ha conferido audiencia en las Diligencias de Jurisdicción Voluntaria, sobre
                                                    Rectificación de Partida de {{ $mi_tramite->tramite->name }} 
                                                     de <input class="form-control" style="width: 250px; display:inline" type="text" placeholder="Interesado" name="interesado" value="{{ $proyecto->cita->nombre_interesado }}">,
                                                    compareciendo por medio
                                                    de <input class="form-control" style="width: 250px; display:inline" type="text"   placeholder="compadecer" name="compadecer" value="{{ $proyecto->cita->nombre_notario }}">,

                                                    en carácter de <input class="form-control" style="width: 250px; display:inline" type="text"  placeholder="tipo poder"  name="tipo_poder" value="tipo poder compadece">,
                                                    para que en resolución final se ordene la  rectificación de la partida
                                                     de  {{ $mi_tramite->tramite->name }} 
                                                     número {{ $partida ? $partida->npartida : 'SIN PARTIDA' }}, 
                                                    libro {{ $partida ? $partida->libro : 'SIN PARTIDA' }},
                                                    folio {{ $partida ? $partida->folio : 'SIN PARTIDA' }}
                                                    que esta municipalidad llevo en 
                                                    año {{ $partida ? $partida->anio : 'SIN PARTIDA' }} .
                                                    Y que en resolución final se haga constar que el nombre correcto
                                                     <input class="form-control" style="width: 450px; display:inline" type="text" name="nombre_correcto" placeholder="dependiendo donde se encuentre el error">
                                                    de la inscrita es
                                                    <input class="form-control" style="width: 350px; display:inline" type="text" placeholder="forma_correcto" name="forma_correcto" value="">
                                                    y no
                                                    <input class="form-control" style="width: 350px; display:inline" type="text" placeholder="forma_incorrecto"name="forma_incorrecto" value="">
                                                    como erróneamente se consignó.

                                                    <br><br>

                                                      {!! Form::number('espacios1',null,['class'=>'form-control','id'=>'espacios','placeholder'=>'Ingresa numero de espacios en caso necesites despues de tus observaciones', 'min'=>0]) !!}


                                                    <br>


                                                     <u><b>ANÁLISIS DE LOS DOCUMENTOS</b></u> <br><br>

                                                    Folio {{ $partida ? $partida->folio : 'SIN PARTIDA'  }}, certificación de partida de {{ $mi_tramite->tramite->name }} a 
                                                    nombre de {{ $partida ? $partida->nombre_segun_partida : 'SIN PARTIDA' }}
                                                    número {{ $partida ? $partida->npartida : 'SIN PARTIDA' }}, 
                                                    libro {{ $partida ? $partida->libro : 'SIN PARTIDA' }}, 
                                                    folio {{ $partida ? $partida->folio : 'SIN PARTIDA' }} 
                                                    que esta municipalidad llevo en año {{ $partida ? $partida->anio : 'SIN PARTIDA' }}.

                                                    <br>
                                                
                                                    <textarea class="form-control" name="analisis" id="" cols="90" rows="4">En la cual consta el ---------- de la inscrita en el Hospital ---------- a las -------- horas -------------- del día --------- de ----------- de dos mil cuatro.
                                                    </textarea>

                                                                                <!-- phone repeater -->
                                                                    <div class="card-content">
                                                                            <div class="card-body">


                                                                                    <div data-repeater-list="mis_folios">
                                                                                        <div class="row">
                                                                                            <div class="col-12 mb-2">
                                                                                                <button class="btn btn-icon rounded-circle btn-primary" type="button" data-repeater-create>
                                                                                                    <i class="bx bx-plus"></i>
                                                                                                </button>
                                                                                                <span class="ml-1 font-weight-bold text-primary">Agregar Folio</span>
                                                                                            </div>
                                        
                                                                                        </div>
                                                                                
                                                                                    
                                                                                        <div class="row justify-content-between" data-repeater-item>
                                                                                            <div class="col-md-10 col-12 form-group d-flex align-items-center">


                                                                                                <textarea class="form-control" name="fol" id="" cols="150" rows="5" value="{{ old('fol') }}"></textarea>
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
                                 

                                                                    
                                                                    {!! Form::number('espacios2',null,['class'=>'form-control','id'=>'espacios','placeholder'=>'Ingresa numero de espacios en caso necesites despues de tus observaciones', 'min'=>0]) !!}
                                                                    <br><br>

                                                   
                                                    
                                                    <b><u>ACTOS DE DECISIÓN</u></b>  <br><br>


                                                    <p class="text" style="text-align: justify; line-height:30px ;">

                                                    
                                                    Verificadas las mismas se tiene que la solicitante, viene a rectificar la partida de nacimiento,
                                                     defunción o matrimonio de la adolecente 
                                                    <input class="form-control" style="width: 350px; display:inline" type="text" name="fundamento" value="Fundamento legal de la oposición test">
                                                     
                                                     <br> <br>

                                                    Consecuentemente no es procedente acceder a dicha petición por la vía notarial. Y a tenor de lo 
                                                    preceptuado en los Artículos 36 inc. 3 Constitución de la República, 1, 3 y 23 Ley del Nombre de la
                                                     Persona Natural, 27 de la Ley Transitoria del Registro del Estado Familiar y de los Regímenes
                                                      Patrimoniales del Matrimonio, 11 de la Ley del Ejercicio Notarial de la Jurisdicción Voluntaria y Otras
                                                       Diligencias, y 193 del Código de Familia, la señora Síndica Municipal <b> SE OPONE </b> a las pretensiones del solicitante.</p>
                                                    <br>

                                     
                                                      {!! Form::number('espacios3',null,['class'=>'form-control','id'=>'espacios','placeholder'=>'Ingresa numero de espacios en caso necesites despues de tus observaciones', 'min'=>0]) !!}


                                                    <!-- {!! Form::textarea('no_procede', null, ['class' => 'form-control', 'id' => 'no_procede', 'placeholder' => 'Nombre completo', 'required']) !!} -->

                                                    <br><br>
                                                    
                                                    <b><u>DERECHO DE RECURRIR</u></b> <br><br>

                                                    <p class="text" style="text-align: justify; line-height:30px ;">
                                                    De conformidad a los artículos 16.6, 76, 104, 124 y 132 de la Ley de Procedimientos Administrativos,
                                                    se le informa que cuenta con el plazo de diez días hábiles contados a partir del día siguiente de la
                                                    notificación, para interponer recurso de reconsideración de la presente resolución en la Oficina de
                                                    Recepción de Trámites de Jurisdicción Voluntaria de Sindicatura, recurso que deberá reunir los 
                                                    requisitos del artículo 125 de Ley de Procedimientos Administrativos.
                                                    </p>


                                                    <br><br>

                               

                                                    

                                                    <br><br><br><p style="text-align: center;">LICDA. BEATRIZ LEONOR FLAMENCO DE
                                                        CAÑAS<br>
                                                        Sindica Municipal</p>

                                                        

                                                        <p class="text" style="text-align: justify;">
                                                                {!!  iniciales_asignados($proyecto->id) !!}</p>



                                                                <button formtarget="_blank" class="btn btn-outline-dark btn-lg btn-block">
                                                                    <i class="bx bx-printer"></i>
                                                                    Imprimir Parte Inicial
                                                                </button>
                                                        {!! Form::close() !!}



                                                        <!-- aca empieza ya la ultima hoja -->

                                                        {!! Form::open(['url' => ['proyectos/oposicionpdf'], 'method' => 'post',  'class'=>'contact-repeater']) !!}
                                                            {!! Form::hidden('id_proyecto', $proyecto->id ) !!}
                                    
                                                            {!! Form::hidden('id_pdf', 0 ) !!}


                                                    <div style="margin-top: 60px;">
                                                   
                                                        <!-- {!! Form::number('espacios4',null,['class'=>'form-control','id'=>'espacios','placeholder'=>'Ingresa numero de espacios en caso necesites despues de tus observaciones', 'min'=>0]) !!} -->
                                                
                                                        <hr>

                                                    <p class="text" style="text-align: justify; line-height:30px ;">
                                                    En  la  Alcaldía  Municipal de San Salvador,

                                                        <input class="form-control" style="width:330px; display:inline" type="text" name="hora_resolucion" value="{{ $hora }} ">
                                                        <input class="form-control" style="width:530px; display:inline" type="text" name="fecha_resolucion" value="{{ $fecha }} ">


                                                    <br><br>
                                                    Notifiqué a la Licenciada <b> BEATRIZ LEONOR FLAMENCO DE CAÑAS </b>, las presentes 
                                                    diligencias de rectificación de partida  de  {{ $mi_tramite->tramite->name }} 
                                                     {{ $partida ? $partida->npartida : 'SIN PARTIDA' }},
                                                     libro {{ $partida ? $partida->libro : 'SIN PARTIDA' }},
                                                     folio {{ $partida ? $partida->folio : 'SIN PARTIDA' }}
                                                      que esta municipalidad llevó en el 
                                                     año {{ $partida ? $partida->anio : 'SIN PARTIDA' }}, 
                                                     a nombre de <input class="form-control" style="width: 250px; display:inline" type="text" placeholder="nombre interesado" name="interesado" value="{{ $proyecto->cita->nombre_interesado }}">,

                                                     diligencia con el número de referencia asignado {{ $proyecto->referencia }}. 
                                                      
                                                      
                                                      La Licenciada <b> BEATRIZ LEONOR FLAMENCO DE CAÑAS </b>   en  su carácter de Síndica Municipal de esta ciudad,
                                                       se da por enterada y para constancia firma conmigo. DOY FE.  
                                                    
                                                    </p><br><br><br><br>
                                                        <p style="text-align: center;">LICDA. BEATRIZ LEONOR FLAMENCO DE
                                                            CAÑAS<br>
                                                            Sindica Municipal</p>

                                                                <p class="text" style="text-align: justify;">
                                                                {!!  iniciales_asignados($proyecto->id) !!}</p>
                                                    </div>

                                                                <button formtarget="_blank" class="btn btn-outline-dark btn-lg btn-block">
                                                                    <i class="bx bx-printer"></i>
                                                                    Imprimir Parte Final
                                                                </button>

                                                                {!! Form::close() !!}

                                        </div>
                                    </div>
                                    <br>
                             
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
                                <!-- <button formtarget="_blank" class="btn btn-outline-dark btn-lg btn-block">
                                    <i class="bx bx-printer"></i>
                                    Imprimir
                                </button> -->

                                <a  href="#"  class="btn btn-outline-dark btn-lg btn-block" data-toggle="modal" data-target="#partida" type="submit" >
                                    <i class="bxs-calendar-edit"></i>
                                    Editar Partida
                                </a>

                            </div>

                        </div>
                    </div>
                </div>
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
        var token = '{{ csrf_token() }}';
    </script>


@endsection
