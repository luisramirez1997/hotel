@extends('admin.index')

@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb rounded-pill">
        <li class="breadcrumb-item"><a href="/"><i class="bx bx-home"></i></a></li>
        <li class="breadcrumb-item"><a href="/citas">Citatorios</a></li>
        <li class="breadcrumb-item" >Citatorio Retiro</li>
        <li class="breadcrumb-item active" aria-current="page"><a href="/proyectos/individual/{{ $proyecto->id }}">{{ $proyecto->referencia }}</a></li>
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
                        {!! Form::open(['url'=>['citatorios/retirarpdf'], 'method'=>'post']) !!}
                        {!! Form::hidden('id_proyecto', $proyecto->id ) !!}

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
                                    <p>LICENCIADO (A): {{ $cita->nombre_interesado}}</p>
                                    <p>Buen día,</p><br><br>

                                    <p class="text" style="text-align: justify;">

                                    Por este medio se le notifica
                                                <span>CITATORIO</span> en el medio electrónico señalado, a partir de lo
                                                dispuesto en el artículo 18 de la Ley de Procedimientos Administrativos,
                                                para presentarse a la Oficina de Sindicatura, segundo nivel, contiguo a
                                                Secretaría Municipal, a <b>RETIRAR DOCUMENTOS</b> emitida por la señora
                                                Síndico Municipal y documentación original, en trámite ingresado en
                                                Sindicatura de la Alcaldía de San Salvador, con referencia ,<b>Ref.:
                                                    {{ $proyecto->referencia }}</b> correspondiente a Diligencias de
                                                    {{ $servicio->description }}.

                                     <br><br>

                                    
                                    <div style="margin-left: 200px; margin-top:50px; margin-bottom:50px;">
                                            {{ 'Fecha: '.fecha_dia($horas ? $horas->fecha_agendada : 1) }}
                                            <br><br>

                                            {{ 'Hora: '.hora($horas ? $horas->fecha_agendada : 1) }}



                                        
                                        </div>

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


                             <!-- funciones para ver si ya exite o ay que citar y crear cita_secundaria o solo reagendar  -->
                                     {!! $proyecto->citar(2)  !!}
                                    <hr>
                                    @if( $proyecto->checking2(2) == 1 && $proyecto->cita_retiro->id_estado <> 3  )

                                        <h3 class="text-warning" style="text-align: center; margin-top: 15;">Citatorio sin enviar al usuario</h3>
    
                                        <hr>

                                        <a href="#" type="submit" onclick="cita_enviada({{ $proyecto->cita_retiro->id }})" class="btn btn-outline-dark btn-lg btn-block" >
                                              Cambiar a  Citatorio Enviado
                                            </a>
                                        
                                            <a href="#" type="submit" onclick="fin_citasecundaria({{ $proyecto->cita_retiro->id  }})" class="btn btn-block btn-secondary mt-2">Finalizar Cita</a>
                                            <a href="#" type="submit" onclick="eliminar_citasecundaria({{ $proyecto->cita_retiro->id  }})" class="btn btn-block btn-danger mt-2" >Eliminar</a>


                                               
                                    @elseif($proyecto->checking2(2) == 2 && $proyecto->cita_retiro->id_estado <> 3 )

                                     <!-- aca estoy revisando que funcione el citar2 para cambiar la notificacion valor de cita secundaria  -->
                                                
                                                
                                                        <div class="user-profile-event">
                                                            <div class="d-flex align-items-center">
                                                                <h3 class="text-success" style="text-align: center; margin-top: 15;">Citatorio ya Enviado al usuario</h3> 

                                                            </div>
                                                        </div>
                                                        <hr>

                                                        <a href="#" type="submit" onclick="cita_noenviada({{ $proyecto->cita_retiro->id }})" class="btn btn-outline-dark btn-lg btn-block">
                                                             Cambiar a Citatorio No Enviado
                                                        </a>
                                                        
                                                        <a href="#" type="submit" onclick="fin_citasecundaria({{ $proyecto->cita_retiro->id  }})" class="btn btn-block btn-secondary mt-2">Finalizar Cita</a>
                                                        <a href="#" type="submit" onclick="eliminar_citasecundaria({{ $proyecto->cita_retiro->id  }})" class="btn btn-block btn-danger mt-2" >Eliminar</a>
                                                      
                                    @elseif($proyecto->checking2(2) <> 3 && $proyecto->cita_retiro->id_estado  == 3 )

                                    <div class="user-profile-event">
                                                            <div class="d-flex align-items-center">
                                                                <h3 class="text-success" style="text-align: center;">Cita Finalizada</h3> 

                                                            </div>
                                                        </div>
                                                        <hr>

                                                        <a href="#" type="submit" onclick="nofin_citasecundaria({{ $proyecto->cita_retiro->id }})" class="btn btn-outline-dark btn-lg btn-block">
                                                             Cambiar a Cita No Finalizada
                                                        </a>

                                                        <a href="/proyectos/individual/{{$proyecto->id}}" type="submit" class="btn btn-dark btn-lg btn-block">
                                                            Documentar Entrega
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
									@include('config.documentacion.modal')
									<!--  -->



<!-- END: Content-->
@endsection
@section('css_vendor')
<link rel="stylesheet" type="text/css" href="{{ mix('/css/vendor/pickadate.css') }}">
<link rel="stylesheet" type="text/css" href="{{ mix('/css/vendor/swiper.min.css') }}">
@endsection

@section('css_page')
<link rel="stylesheet" type="text/css" href="{{ mix('/css/page/search.css') }}">
<link rel="stylesheet" type="text/css" href="{{ mix('/css/page/swiper.css') }}">
@endsection

@section('css_custom')
<link rel="stylesheet" type="text/css" href="{{ mix('/css/custom/daterangepicker.css') }}">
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
<script src="/acciones/citassecundarias.js"></script>
<script src="{{ mix('/js/custom/moment.min.js') }}"></script>
<script src="{{ mix('/js/custom/daterangepicker.js') }}"></script>
<script src="{{ mix('/js/vendor/picker.js') }}"></script>
<script src="{{ mix('/js/vendor/picker.date.js') }}"></script>
<script src="{{ mix('/js/vendor/picker.time.js') }}"></script>
<script>
(function(window, document, $) {
    
        $('input[name="fecha_agendada"]').daterangepicker({        
		singleDatePicker: true,
		opens: 'center',
		minDate: moment(),
		applyButtonClasses: "applyBtn btn btn-success",
    	cancelClass: "cancelBtn btn btn-danger",
		locale: {
			format: ('YYYY-MM-DD'),
            separator: " - ",
                    applyLabel: "Aplicar",
                    cancelLabel: "Cancelar",
                    fromLabel: "Desde",
                    toLabel: "Hasta",
                    customRangeLabel: "Custom",
                    daysOfWeek: [
                        "Do",
                        "Lu",
                        "Ma",
                        "Mi",
                        "Ju",
                        "Vi",
                        "Sa"
                    ],
                    monthNames: [
                        "Enero",
                        "Febrero",
                        "Marzo",
                        "Abril",
                        "Mayo",
                        "Junio",
                        "Julio",
                        "Agosto",
                        "Septiembre",
                        "Octubre",
                        "Noviembre",
                        "Diciembre"
                    ]
    }
  });


  var JsonHoras = {!! json_encode($horas) !!};

  let horas2 = [
            [12,0],
            [12,30],
        ];


  $( '.pickatime-min-max').pickatime({
    clear: "Limpiar",
    format: 'H:i',
        min: [8,0],
        max: [15,30],
        disable: horas2,
});
})(window, document, jQuery);

</script>


@endsection