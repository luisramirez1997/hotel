@extends('admin.index')

@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb rounded-pill">
            <li class="breadcrumb-item"><a href="/"><i class="bx bx-home"></i></a></li>
            <li class="breadcrumb-item"><a href="/proyectos/individual/{{  $proyecto->id }}">Proyecto {{ $proyecto->referencia}} </a></li>
            <li class="breadcrumb-item active" aria-current="page"> {!! $proyecto->tipo_modelo() !!} para {{ $mi_tramite->tramite->name }}</li>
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
                                {!! Form::open(['url' => ['proyectos/observacionpdf'], 'method' => 'post', 'class'=>'contact-repeater']) !!}
                                <div class="container">
                                     <div class="row">
                                        <div class="col">
                                            <img class="center" src="/img/logo/sindi.png"
                                                style="width: 450; height:auto">
                                        </div>
                                    </div> 


                                    <!-- logo and title -->
                        
                                    <div class="col-12 font-weight-bold" style="margin-top: 50px">
                                        <br>
    
                                        <p style="text-align:left;"> <input style="width:130px;" type="text" name="numero_referencia" value="{{ $proyecto->cita->numero_referencia  }} " class="form-control"> </p>
                                        

                                     

                                        <p style="text-align:right;"> San Salvador,
                                         <input class="form-control" style="width:330px; display:inline" type="text" name="fecha_resolucion" value="{{ fecha_letra(date('d-m-Y')) }} "> </p>

                                        <div>
                                            <p>NOTARIO       :{{ $proyecto->cita->nombre_notario }} </p>
                                            <p>INTERESADO    :{{ $proyecto->cita->nombre_interesado }}</p>
                                            <p>APODERADO     : 
                                             <input class="form-control" style="width:330px; display:inline" type="text" name="apoderado" placeholder="Ingresa Nombre del apoderado"> </p>

                                             <p>ASUNTO         : {{ strtoupper($asunto) }}  {{ strtoupper($mi_tramite->tramite->name) }}  </p>
                                            <p>REFERENCIA     :  <strong> REF. {{ $proyecto->referencia }}</strong></p><br>


                                            <p class="text" style="text-align: justify; line-height:30px ;">
                                            Verificados los documentos que presenta la (el) licenciada (o) {{ $proyecto->cita->nombre_notario }} 
                                           <u>previo a emitir la resolución que a derecho corresponda en el presente trámite,</u>
                                            todo de conformidad a lo dispuesto en el artículo <b> {{ $articulos_superior }} </b>  de la Ley del Ejercicio Notarial de la Jurisdicción Voluntaria
                                            y de Otras Diligencias, se le solicita subsane las siguientes observaciones:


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


                                                        <textarea class="form-control" name="" id="" cols="150" rows="7"></textarea>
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

                        {!! Form::number('espacios',null,['class'=>'form-control','id'=>'espacios','placeholder'=>'Ingresa numero de espacios en caso necesites despues de tus observaciones', 'min'=>0]) !!}


                                             <br>
                                             <p class="text" style="text-align: justify; line-height:30px ;">
                                                Las diligencias deberán presentarse en original y fotocopia (legible) la cual debe ser fiel y conforme con su
                                                original, con las hojas debidamente foliadas, selladas y firmadas, incorporando todas las actas en orden y
                                                 con su fecha correlativa cumpliendo con las formalidades de ley. Artículos 51 de la Ley de Notariado y   {{ $articulos_inferior }}
                                                  de la Ley del Ejercicio Notarial de la Jurisdicción Voluntaria y de Otras Diligencias. Además, deberá 
                                                  presentar este legajo de observaciones.

                                                <br><hr>
                          {!! Form::number('espacios2',null,['class'=>'form-control','id'=>'espacios','placeholder'=>'Ingresa numero de espacios en caso necesites', 'min'=>0]) !!}
                    
                                                 <br> <br>

                                             <p class="text" style="text-align: justify; line-height:30px ;">

                                                El plazo para subsanar prevenciones es de <b>DIEZ DÍAS HÁBILES</b> de conformidad al artículo 72 de la Ley 
                                                de Procedimientos Administrativos, contados a partir del día siguiente a la notificación por medio
                                                 electrónico de conformidad al artículo 178 del Código Procesal Civil y Mercantil, en caso de requerir
                                                  prórroga, deberá solicitarse por escrito debidamente justificado antes del vencimiento de dicho término.
                                                  Deberá solicitar cita al correo electrónico
                                                  <input class="form-control" style="width: 300px; display:inline" type="text" name="email_sindica" value="djv.sindicatura.amss2020@gmail.com">
                                                   para presentar sus
                                                   correcciones y dar continuidad al presente trámite. Transcurrido el plazo sin subsanar o solicitar 
                                                   prórroga, se procederá conforme a  lo regulado en los Artículos 3 numerales 5 y 6; 72, 80, 88 y 117 
                                                   Ley de Procedimientos Administrativos.
                                                   
                                                </p>



                                                    <br><br><br><p style="text-align: center;">

                                                    LICDA. BEATRIZ LEONOR FLAMENCO DE CAÑAS<br>
                                                        Sindica Municipal</p>
                                                        <br><br><br>

                                             <p class="text" style="text-align: justify;">

                                                        ADVERTENCIA: el presente documento (hoja de observaciones a diligencias notariales), NO ES NI SUPONE O IMPLICA una
                                                         resolución de procedencia u oposición a las diligencias incorporadas, y se emite en virtud del procedimiento de revisión en 
                                                         trámites jurídicos brindados por Sindicatura Municipal, conforme la Ordenanza Reguladora de las Tasas por Servicios
                                                          Municipales de San Salvador vigente.  

                                                          </p>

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

    
                                <!-- pendiente LH para ver si colocar este boton de agendarla 
                                <a href="/citas/storeobservacion/{{ $proyecto->id}}" class="btn btn-outline-dark btn-lg btn-block">
                                    <i class="bx bx-calendar"></i>
                                    Agendar Cita
                                </a> -->
                                
                            <!-- para observarciones no se ocupa la partida
                                <a  href="#"  class="btn btn-outline-dark btn-lg btn-block" data-toggle="modal" data-target="#partida" type="submit" >
                                    <i class="bxs-calendar-edit"></i>
                                    Editar Partida
                                </a> -->
                                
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
<script id="js" src="{{ mix('/js/page/app-chat.js') }}"></script>

    <script src="{{ mix('/js/vendor/js/forms/repeater/jquery.repeater.min.js') }}"></script>
    <script src="{{ mix('/js/scripts/forms/form-repeater.js') }}"></script>
@endsection

@section('js_custom')
    <script src="{{ mix('/js/custom/page-search.js') }}"></script>
    <script src="{{ mix('/js/vendor/legacy.js') }}"></script>
    <script src="{{ mix('/js/custom/moment.min.js') }}"></script>

    <script>
        var token = '{{ csrf_token() }}';
    </script>


@endsection


