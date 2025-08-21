@extends('admin.index')

@section('breadcrumb')
    <!-- <nav aria-label="breadcrumb">
        <ol class="breadcrumb rounded-pill">
            <li class="breadcrumb-item"><a href="/"><i class="bx bx-home"></i></a></li>
        </ol>
    </nav> -->
@endsection

@section('content')


            <div class="col-12 mt-1 mb-2">
          
            </div>

    <!-- Widgets Statistics start -->
    <section id="dashboard-ecommerce">
<h4>ESTADISTICAS: {{ strtoupper($fecha->isoFormat('MMMM')) }} </h4>
<hr>
    <div class="row">

		<!-- Greetings Content Starts -->
            <div  class="col-xl-6 col-12">
                <div class="card">
                    <div class="card-content">
                        <div class="card-body donut-chart-wrapper">
                            <div id="donut-chart" class="d-flex justify-content-center"></div>
                          
                        </div>
                    </div>
                </div>
            </div>




		<div class="col-xl-6 col-12 dashboard-users">
			<div class="row ">
				<!-- Statistics Cards Starts -->
				<div class="col-12">
					<div class="row">
					<div class="col-sm-4 col-12 dashboard-users-danger" data-toggle="tooltip" title="Proyectos Actuales">
							<div class="card text-center">
								<div class="card-content">
                                <div class="card-body py-1">
										<div class="badge-circle badge-circle-lg badge-circle-success mx-auto mb-50">
										<a href="/proyectos">	
											<i class="text-primary font-medium-5">	<h3 class="mb-0">{{ conteo('proyecto') }}</h3></i>
										</a>
										</div>
										<div class="text-muted line-ellipsis">Proyectos del mes</div>
									
									</div>
								</div>
							</div>
					</div>

                    <div class="col-sm-4 col-12 dashboard-users-success" data-toggle="tooltip" title="Resolutores Disponibles">
							<div class="card text-center">
								<div class="card-content">
									<div class="card-body py-1">
										<div class="badge-circle badge-circle-lg badge-circle-success mx-auto mb-50">
											<i class="text-primary font-medium-5">	<h3 class="mb-0">{{ conteo('resolutores')  }}</h3></i>
											
										</div>
										<div class="text-muted line-ellipsis">Resolutores</div>
									
									</div>
								</div>
							</div>
						</div>

                        <div class="col-sm-4 col-12 dashboard-users-success" data-toggle="tooltip" title="Administradores Disponibles">
							<div class="card text-center">
								<div class="card-content">
									<div class="card-body py-1">
										<div class="badge-circle badge-circle-lg badge-circle-success mx-auto mb-50">
											<i class="text-primary font-medium-5">	<h3 class="mb-0">{{ conteo('calidad')  }}</h3></i>
											
										</div>
										<div class="text-muted line-ellipsis">Calidad/Admin</div>
									
									</div>
								</div>
							</div>
						</div>


                        
                        <div class="col-sm-4 col-12 dashboard-users-success" data-toggle="tooltip" title="Citas Agendadas del Mes">
							<div class="card text-center">
								<div class="card-content">
									<div class="card-body py-1">
										<div class="badge-circle badge-circle-lg badge-circle-light-info mx-auto mb-50">
											<i class="text-primary font-medium-5">	<h3 class="mb-0">{{ conteo('agendadas') }}</h3></i>
											
										</div>
										<div class="text-muted line-ellipsis">Citas Agendadas</div>
									
									</div>
								</div>
							</div>
						</div>

                        
                        <div class="col-sm-4 col-12 dashboard-users-success" data-toggle="tooltip" title="Citas de Hoy">
							<div class="card text-center">
								<div class="card-content">
									<div class="card-body py-1">
										<div class="badge-circle badge-circle-lg badge-circle-light-info mx-auto mb-50">

                                        <a href="/citas/citas_hoy">	
											<i class="text-primary font-medium-5">	<h3 class="mb-0">{{ conteo('hoy') }}</h3></i>
										</a>
										
											
										</div>
										<div class="text-muted line-ellipsis">Citas de Hoy</div>
									
									</div>
								</div>
							</div>
						</div>
                        
                        <div class="col-sm-4 col-12 dashboard-users-success" data-toggle="tooltip" title="Citas Finalizadas del mes">
							<div class="card text-center">
								<div class="card-content">
									<div class="card-body py-1">
										<div class="badge-circle badge-circle-lg badge-circle-light-info mx-auto mb-50">
											<i class="text-primary font-medium-5">	<h3 class="mb-0">{{ conteo('finalizados') }}</h3></i>
											
										</div>
										<div class="text-muted line-ellipsis">Citas Finalizadas</div>
									
									</div>
								</div>
							</div>
						</div>
                        
                        <div class="col-sm-4 col-12 dashboard-users-success" data-toggle="tooltip" title="Proyectos Observados">
							<div class="card text-center">
								<div class="card-content">
									<div class="card-body py-1">
										<div class="badge-circle badge-circle-lg badge-circle-light-primary mx-auto mb-50">
											<i class="text-primary font-medium-5">	<h3 class="mb-0">{{ conteo('observados')  }}</h3></i>
											
										</div>
										<div class="text-muted line-ellipsis">Observaciones</div>
									
									</div>
								</div>
							</div>
						</div>
                        
                        <div class="col-sm-4 col-12 dashboard-users-success" data-toggle="tooltip" title="Retiros de Hoy">
							<div class="card text-center">
								<div class="card-content">
									<div class="card-body py-1">
										<div class="badge-circle badge-circle-lg badge-circle-light-primary mx-auto mb-50">
											<i class="text-primary font-medium-5">	<h3 class="mb-0">{{ conteo('retiros') }}</h3></i>
											
										</div>
										<div class="text-muted line-ellipsis">Retiros</div>
									
									</div>
								</div>
							</div>
						</div>
                        
                        <div class="col-sm-4 col-12 dashboard-users-success" data-toggle="tooltip" title="Asesorias Mensuales">
							<div class="card text-center">
								<div class="card-content">
									<div class="card-body py-1">
										<div class="badge-circle badge-circle-lg badge-circle-light-primary mx-auto mb-50">
											<i class="text-primary font-medium-5">	<h3 class="mb-0">{{ '0' }}</h3></i>
											
										</div>
										<div class="text-muted line-ellipsis">Asesorias</div>
									
									</div>
								</div>
							</div>
						</div>
                        



					</div>
				</div>
				<!-- Revenue Growth Chart Starts -->
			</div>
		</div>
	</div>

    
</section>
    <!-- Widgets Statistics End -->

    <!-- calendar view   -->

    <div style="max-height: 600px">

    <div class="calendar-view">
        <div class="calendar-action d-flex align-items-center flex-wrap">
            <!-- dropdown button to change calendar-view -->
            <div class="dropdown d-inline mr-75">
                <button id="dropdownMenu-calendarType" class="btn btn-action dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                    <i id="calendarTypeIcon" class="bx bx-calendar-alt"></i>
                    <span id="calendarTypeName">Lista</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-right" role="menu" aria-labelledby="dropdownMenu-calendarType">
                    <li role="presentation">
                        <a class="dropdown-menu-title dropdown-item" role="menuitem" data-action="toggle-daily">
                            <i class="bx bx-calendar-alt mr-50"></i>
                            <span>Dia</span>
                        </a>
                    </li>
                    <li role="presentation">
                        <a class="dropdown-menu-title dropdown-item" role="menuitem" data-action="toggle-weekly">
                            <i class='bx bx-calendar-event mr-50'></i>
                            <span>Semana</span>
                        </a>
                    </li>
                    <li role="presentation">
                        <a class="dropdown-menu-title dropdown-item" role="menuitem" data-action="toggle-monthly">
                            <i class="bx bx-calendar mr-50"></i>
                            <span>Mes</span>
                        </a>
                    </li>                                   
                    
                    
                </ul>
            </div>
            <!-- calenadar next and previous navigate button -->
            <span id="menu-navi" class="menu-navigation">
                <button type="button" class="btn btn-action move-today mr-50 px-75" data-action="move-today">Hoy</button>
                <button type="button" class="btn btn-icon btn-action  move-day mr-50 px-50" data-action="move-prev">
                    <i class="bx bx-chevron-left" data-action="move-prev"></i>
                </button>
                <button type="button" class="btn btn-icon btn-action move-day mr-50 px-50" data-action="move-next">
                    <i class="bx bx-chevron-right" data-action="move-next"></i>
                </button>
            </span>
            <span id="renderRange" class="render-range"></span>
        </div>
        <!-- calendar view  -->
        <div id="calendar" class="calendar-content"></div>
    </div>
    <!-- calendar view end  -->
    </div>

@endsection


@section('css_vendor')
<link rel="stylesheet" type="text/css" href="{{ mix('/css/vendor/calendar/calendars/tui-date-picker.css') }}">
<link rel="stylesheet" type="text/css" href="{{ mix('/css/vendor/calendar/calendars/tui-calendar.min.css') }}">


<link rel="stylesheet" type="text/css" href="{{ mix('/css/vendor/charts/apexcharts.css') }}">

@endsection

@section('css_page')

<link rel="stylesheet" type="text/css" href="{{ mix('/css/page/calendar/app-calendar.css') }}">
@endsection

@section('js_vendor')

<script src="{{ mix('/js/vendor/tui-code-snippet.min.js') }}"></script>
<script src="{{ mix('/js/vendor/tui-dom.js') }}"></script>
<script src="{{ mix('/js/vendor/tui-time-picker.min.js') }}"></script>
<script src="{{ mix('/js/vendor/tui-date-picker.min.js') }}"></script>
<script src="{{ mix('/js/vendor/moment.min.js') }}"></script>
<script src="{{ mix('/js/vendor/chance.min.js') }}"></script>
<script src="{{ mix('/js/vendor/tui-calendar.min.js') }}"></script>


<script src="{{ mix('/js/vendor/chart.min.js') }}"></script>
<script src="{{ mix('/js/vendor/apexcharts.min.js') }}"></script>


@endsection


@section('js_custom')
<script src="{{ mix('/js/custom/moment.min.js') }}"></script>

<script>
var JsonConteo = {!! json_encode($proyectos_inventario) !!};
var JsonLista = {!! json_encode($list) !!};


</script>
<script src="/acciones/donut3.js"></script>

<script>

var citas = {!! json_encode($js->toArray()) !!};
var citas_secundarias = {!! json_encode($js2->toArray()) !!};


function Getcitas(){
    var ScheduleList = [];
  

     if(citas.length > 0 ){

        $.each(citas, function(i, cita){
        var add_minutes =  function (dt, minutes) {
        return new Date(dt.getTime() + minutes*60000);
        }     
        var diligencias = [];
        var tramites = citas[i].tramites
        
        $.each(tramites, function(i, tra){
            diligencias.push(tra.referencia);
        });

        
        this.id = cita.id,
        this.calendarId = ''+ cita.id_tipocita +'',  // CALENDARS-DATA.JS GUARDA LOS NOMBRES REVISAR EN CASO DE CAMBIOS
        this.title = cita.numero_referencia,


        this.body = 'Tramites: ' + tramites.length,
        this.body += ' -> ' +diligencias,
        
        this.category = 'time',
        this.dueDateClass = '',
        this.start = cita.fecha_agendada,
        this.end = add_minutes(new Date(cita.fecha_agendada), 30).toString(),
        ScheduleList.push(this);
        
    
    });
    }
    


    $.each(citas_secundarias, function(i, cita){
        var add_minutes =  function (dt, minutes) {
        return new Date(dt.getTime() + minutes*60000);
        }     
        ///por el momento no lleva tramites las diligencias
       //   var diligencias = [];
        //var tramites = citas[i].tramites
        
        // $.each(tramites, function(i, tra){
        //     diligencias.push(tra.referencia);
        // });

        this.id = cita.id,
        this.calendarId = ''+ cita.id_tipocita +'',  // CALENDARS-DATA.JS GUARDA LOS NOMBRES REVISAR EN CASO DE CAMBIOS
        this.title = cita.numero_referencia,

        //this.body = 'Tramites: ' + tramites.length,
       // this.body += ' -> ' +diligencias,
        
        this.category = 'time',
        this.dueDateClass = '',
        this.start = cita.fecha_agendada,
        this.end = add_minutes(new Date(cita.fecha_agendada), 30).toString(),
        ScheduleList.push(this);
        
    
    });

    cal.createSchedules(ScheduleList);

    // console.log(ScheduleList);
}

</script>




<script src="{{ mix('/js/custom/page-search.js') }}"></script>

@endsection

@section('js_page')

<script src="{{ mix('/js/page/swiper.min.js') }}"></script>
<script src="/js/page/calendar/calendars-datas.js"></script>
<script src="/js/page/calendar/schedules2.js"></script>

<!-- aca esta la configuracion del calendario -->
<script src="/js/page/calendar/app-calendars.js"></script> 
@endsection
