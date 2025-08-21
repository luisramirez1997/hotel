@extends('admin.index')

@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb rounded-pill">
        <li class="breadcrumb-item"><a href="/"><i class="bx bx-home"></i></a></li>
        <li class="breadcrumb-item"><a href="/citas">Citatorios</a></li>
        <li class="breadcrumb-item" >Citatorio Inicial</li>
        <li class="breadcrumb-item active" aria-current="page"><a href="/citas/detalleunico/{{ $cita->id }}">{{ $cita->numero_referencia }}</a></li>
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
                                    <p>SEÑOR(A): {{ $cita->nombre_interesado}}</p>
                                    <p>Buen día,</p><br><br>

                                    <p class="text" style="text-align: justify;">
                                    Por este medio se le notifica <span>CITATORIO</span> en el medio electrónico señalado, a partir de lo dispuesto en el 
                                    artículo 18 de la Ley de Procedimientos Administrativos, para presentarse a la Oficina de Sindicatura, segundo
                                     nivel, contiguo a Secretaría Municipal, a INICIAR TRAMITE correspondiente a Diligencias de {{ $servicio->description }}.
                                     <br>Numero de Cita {{ $cita->numero_referencia }}. <br><br>

                                    El costo de dicho trámite es de ${{ $servicio->costo }} y $3.50 PGR según lo regulado en la Ordenanza Reguladora
                                    de las Tasas por Servicios Municipales, de la ciudad de San Salvador, y se le entregará mandamiento de pago al momento de presentarse, 
                                    <strong> por indicaciones del PAE deberá traer copia del NIT del interesado para que sea generado el cobro</strong>
                                    
                                    
                                    
                                    <div style="margin-left: 200px; margin-top:50px; margin-bottom:50px;">
                                            {{ 'Fecha: '.fecha_dia($horas ? $horas->fecha_agendada : 1) }}
                                            <br><br>

                                            {{ 'Hora: '.hora($horas ? $horas->fecha_agendada : 1) }}



                                        
                                        </div>

                                        Deberá presentar la diligencia completa en original, fotocopia y escaneado (llevarla en USB) o enviarla previamente 
                                        al correo djv.sindicatura.amss2020@gmail.com e indispensable proporcionar correo electrónico para recibir notificaciones.
                                        <br><br>

										<p style="text-align: justify;">
                                        <strong>
                                               INDISPENSABLE: </strong> Se agradece su puntualidad y colaboración con las medidas indicadas de conformidad al Art. 17 
                                               numerales 4 y 5 de la Ley de Procedimientos Administrativos <strong>presentándose a la hora indicada. </strong> Deberá 
                                               mostrar esta cita al agente del CAM al momento de ingresar al portón de acceso a usuarios, para evitar realizar la fila y
                                                generar atrasos en las citas generadas.
										<p>Favor acusar de recibido el presente correo</p>
                                    </div>
                                </div>
                                <br>
                    
                                    {!! Form::hidden('cita',  $cita->id) !!}
                               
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
                            <button formtarget="_blank" class="btn btn-outline-dark btn-lg btn-block">
                                <i class="bx bx-printer"></i>
                                Imprimir
                            </button>


                            @if($cita->notificacion == 1)
                            <a href="#" type="submit" onclick="nonotificada({{ $cita->id }})" class="btn btn-outline-dark btn-lg btn-block">
                            <i class="bx bx-printer"></i>
                                No Notificada
                            </a>
                            <h3 class="text-success" style="text-align: center; margin-top: 15;">Cita Notificada</h3>

                            @else
                            <a href="#" type="submit" onclick="notificada({{ $cita->id }})" class="btn btn-outline-dark btn-lg btn-block">
                            <i class="bx bx-printer"></i>
                                Notificada
                            </a>

                            <h3 class="text-warning" style="text-align: center; margin-top: 15;">Cita No Notificada</h3>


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