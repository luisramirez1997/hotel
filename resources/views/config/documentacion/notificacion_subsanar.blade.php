@extends('admin.index')

@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb rounded-pill">
        <li class="breadcrumb-item"><a href="/"><i class="bx bx-home"></i></a></li>
        <li class="breadcrumb-item"><a href="/citas">Citatorios</a></li>
        <li class="breadcrumb-item" >Notificación de Subsanación</li>
        <li class="breadcrumb-item active" aria-current="page"><a href="/proyectos/individual/{{ $proyecto->id }}">Diligencia {{ $proyecto->referencia }}</a></li>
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
                        {!! Form::open(['url'=>['citatorios/iniciarpdf'], 'method'=>'post']) !!}

                            <div class="container">
                                <div class="row">
                                <div class="col">
                                        <img class="center" src="/img/logo/sindi.png" style="width: 450; height:auto">
                                    </div>
                                </div>


                                <!-- logo and title -->

                                <div  style="text-align: justify; class="col-12 font-weight-bold">
                                <br>
                                    <div>
                      
                                    <p class="text" style="text-align: justify;">
                                     De conformidad a los artículos 18 y 72 de la Ley de Procedimientos Administrativos, a Licenciado (a)
                                     {{ $proyecto->cita->nombre_notario }} se le <strong> NOTIFICA </strong> resolución con prevención íntegra y expediente
                                     digitalizado que contiene <strong> OBSERVACIONES </strong>, de fecha 	<strong>{!! fecha_firmada_bysindica($proyecto->id) !!} </strong>,  emitidas en expediente
                                     
                                       con referencia {{ $proyecto->referencia }}, correspondiente a Diligencias de {{ $proyecto->servicio->name }} según detalle adjunto.

                                      <br><br>

                                        Para continuar con su trámite, deberá solicitar cita al correo electrónico señalado
                                        <strong> djv.sindicatura.amss2020@gmail.com </strong>, par que posteriormente se envié cita con fecha y hora para 
                                         presentarse a entregar la documentación solicitada en las oficinas de atención al usuario de 
                                         Jurisdicción Voluntaria de esta Municipalidad, agradeciendo su puntualidad y colaboración de
                                          cumplir con lo indicado.

                                        <br><br>
                                        Una vez sea subsanado lo solicitado, en un plazo máximo de veinte días hábiles se emitirá la 
                                        resolución correspondiente conforme lo dispuesto en el artículo 89 inciso 3° de la Ley de 
                                        Procedimientos Administrativos,

                                        <br><br>
                                        
                                        En la ciudad de San Salvador, a las {!! numero_letra(date('H')) !!}  horas con {!! numero_letra(date('i')) !!}  minutos del día {{dia()}}  de {{mes()}} del {{ date('Y') }};
                                        notifique la resolución adjunta, que en texto íntegro es conforme con su original con el cual se 
                                        confronto; realizada por medio electrónico designado para ello el día de la presentación.  

                                        <br><br>

                                        Favor confirmar de recibido el presente correo, para efecto de ser incorporado al expediente.


                                    </div>
                                </div>
                                <br>

                                <div class="row">
                                    <div class="col">
                                        <img style="margin-left:400px;width: 150px!important; height:auto" src="/img/logo/sello_sindicatura_.jpg">
                                    </div>
                              
                                </div>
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
                

                            <a type="submit"  target="blank" href="/citatorios/notificacion_subsanar_pdf/{{ $proyecto->id}}" class="btn btn-outline-dark btn-lg btn-block">
                            <i class="bx bx-printer"></i>
                                Imprimir 
                            </a>

                                    <!-- validamos que si ya exites alguna notificacion de dicho proyecto  -->
                                 @if( contar_notificaciones($proyecto->id) >= 1 )

                                    <h3 class="text-success" style="text-align: center; margin-top: 15;">Observación Notificada al usuario</h3>  
                                    <P class="text-secondary" style="text-align: center; margin-top: 15;"> 
                                    Por: {{ $proyecto->ver_notificaciones->created_by->name  }} {{ $proyecto->ver_notificaciones->created_by->apellido  }}  </P>
                                     <P class="text-secondary" style="text-align: center; margin-top: 15;"> {{ $proyecto->ver_notificaciones->created_at  }}  </P>
                                            
                                     <a href="#" type="submit" onclick="observacion_notificada({{ $proyecto->id }})" class="btn btn-outline-dark btn-lg btn-block">
                                        Cambiar a No Notificada
                                    </a>

                                    <a href="/citatorios/subsanar/{{ $proyecto->id}}" class="btn btn-outline-dark btn-lg btn-block">
                                        Agendar cita
                                    </a>

                                    @else

                                    <h3 class="text-warning" style="text-align: center; margin-top: 15;">Observación No Notificada al usuario</h3>         

                                    <a href="#" type="submit" onclick="observacion_no_notificada({{ $proyecto->id }})" class="btn btn-outline-dark btn-lg btn-block">
                                        Notificar Observación
                                    </a>

                                @endif


                        </div>

                    </div>
                </div>
            </div>
    {!! Form::close() !!}	

    </section>
</div>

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
@endsection

@section('js_custom')
<script src="{{ mix('/js/custom/page-search.js') }}"></script>

<script>
    var token = '{{csrf_token()}}';
</script>
<script src="/acciones/citas.js"></script>


@endsection