@extends('admin.index')

@section('breadcrumb')
    <!-- <nav aria-label="breadcrumb">
        <ol class="breadcrumb rounded-pill">
            <li class="breadcrumb-item"><a href="/"><i class="bx bx-home"></i></a></li>
        </ol>
    </nav> -->
@endsection

@section('content')
    <!-- Widgets Statistics start -->
    <section id="widgets-Statistics">


        <div class="row">
            <div class="col-12 mt-1 mb-2">
                <h4>Estadisticas de: {{ $fecha->isoFormat('MMMM') }} </h4>
                <hr>
            </div>
        </div>


       
				<!-- Statistics Cards Starts -->
				<div>
					<div class="row" class="col-xl-6 col-12">
					<div class="col-sm-3 col-12 dashboard-users-danger">
							<div class="card text-center">
								<div class="card-content">
									<div class="card-body py-1">
										<div class="badge-circle badge-circle-lg badge-circle-light-danger mx-auto mb-50">
											<i class="bx bx-user font-medium-5"></i>
										</div>
										<div class="text-muted line-ellipsis">Resolutores Registrados</div>
										<h3 class="mb-0">{{ resolutores_disponibles() }}</h3>
									</div>
								</div>
							</div>
					</div>
						<div class="col-sm-3 col-12 dashboard-users-success">
							<div class="card text-center">
								<div class="card-content">
									<div class="card-body py-1">
										<div class="badge-circle badge-circle-lg badge-circle-light-warning mx-auto mb-50">
											<i class="bx bx-stats text-warning font-medium-5"></i>
											
										</div>
										<div class="text-muted line-ellipsis">Citas de Hoy</div>
										<h3 class="mb-0">{{ 1 }}</h3>
									</div>
								</div>
							</div>
						</div>
						<div class="col-sm-3 col-12 dashboard-users-success">
							<div class="card text-center">
								<div class="card-content">
									<div class="card-body py-1">
										<div class="badge-circle badge-circle-lg badge-circle-light-success mx-auto mb-50">
											<i class="bx bx-briefcase-alt font-medium-5"></i>
										</div>
										<div class="text-muted line-ellipsis">Proyectos</div>
										<h3 class="mb-0">{{ 22 }}</h3>
									</div>
								</div>
							</div>
						</div>
						<div class="col-sm-3 col-12 dashboard-users-danger">
							<div class="card text-center">
								<div class="card-content">
									<div class="card-body py-1">
										<div class="badge-circle badge-circle-lg badge-circle-light-info mx-auto mb-50">
											<i class="bx bx-bar-chart-alt-2 text-primary font-medium-5"></i>
										</div>
										<div class="text-muted line-ellipsis">Observaciones</div>
										<h3 class="mb-0">{{ 2 }}</h3>
									</div>
								</div>
							</div>
						</div>
                        

					</div>
				<!-- Revenue Growth Chart Starts -->
								<div  class="col-xl-6 col-6">
                                    <div class="card">
                                        <div class="card-content">
                                            <div class="card-body donut-chart-wrapper">
                                                <div id="donut-chart" class="d-flex justify-content-center"></div>
                                                <ul class="list-inline d-flex justify-content-around mb-0">
                                                    <li> <span class="bullet bullet-xs bullet-warning mr-50"></span>Search</li>
                                                    <li> <span class="bullet bullet-xs bullet-info mr-50"></span>Email</li>
                                                    <li> <span class="bullet bullet-xs bullet-primary mr-50"></span>Social</li>
                                                </ul>
                                            </div>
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


<script src="/acciones/donut3.js"></script>

<script>


var citas = {!! json_encode($js->toArray()) !!};


function Getcitas(){
    var ScheduleList = [];
    
    $.each(citas, function(i, cita){
        var add_minutes =  function (dt, minutes) {
        return new Date(dt.getTime() + minutes*60000);
        }        
        
        this.id = cita.id,
        this.calendarId = ''+cita.id_tipocita+'',
        this.title = cita.numero_referencia,
        this.body = cita.description,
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
<script src="/js/page/calendar/app-calendars.js"></script>
@endsection
