@extends('admin.index')

@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb rounded-pill">
        <li class="breadcrumb-item"><a href="/"><i class="bx bx-home"></i></a></li>
        <li class="breadcrumb-item"><a href="/carne">Subsanar</a></li>
        <li class="breadcrumb-item active" aria-current="page">Subsanar</li>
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
                            {!! Form::open(['url'=>['citatorios/pdf'], 'method'=>'post']) !!}
                            <div class="container">
                                <div class="row">
                                    <div class="col">
                                        <img class="center" src="/img/logo/logo.png" style="width: 250; height:auto">
                                    </div>
                                </div>


                                <!-- logo and title -->

                                <div class="col-12 font-weight-bold">
                                    </br>
                                    <div>
                                        <p>SEÑOR(A),{{ $cita->nombre_interesado}}</p>
                                        <p>Buen día,</p></br></br>

                                        <p class="text" style="text-align: justify;">Por este medio se le notifica <b>CITATORIO</b> en el medio electrónico señalado, a partir de lo dispuesto en el artículo 18 de la Ley de Procedimientos Administrativos, para presentarse a la Oficina Sindicatura, segundo nivel, contiguo a Secretaría Municipal, <b>SUBSANAR TRÁMITE</b> correspondiente a Diligencias de Subsidiarias con N° de <b>Ref.: {{ $cita->numero_referencia }}</b>
                                        </p>
                                        <div style="margin-left: 200px; margin-top:50px; margin-bottom:50px;">
                                            {{ 'Fecha: '.fecha_dia($horas->fecha_agendada) }}
                                            </br></br>

                                            {{ 'Hora: '.hora($horas->fecha_agendada) }}



                                        
                                        </div>
                                            <p style="text-align: justify;"><b>INDISPENSABLE:</b> Se agradece su puntualidad y colaboración con las medidas indicadas. Deberá mostrar esta cita al agente del CAM al momento de ingresar al portón de acceso a usuarios, para evitar realizar la fila y generar atrasos en las citas generadas.</p>

                                            <p>favor acusar de recibido el presente correo</p>
                                        </div>
                                    </div>
                                    <br>




                                    {!! Form::hidden('interesado', $cita->nombre_interesado) !!}
                                    {!! Form::hidden('referencia', $cita->numero_referencia) !!}
                                    {!! Form::hidden('fecha', fecha_dia($horas->fecha_agendada)) !!}
                                    {!! Form::hidden('hora', hora($horas->fecha_agendada)) !!}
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
                            </div>
                            <hr>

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


@endsection