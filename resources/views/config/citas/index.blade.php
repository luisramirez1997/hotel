@extends('admin.index')

@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb rounded-pill">
        <li class="breadcrumb-item"><a href="/"><i class="bx bx-home"></i></a></li>
		<li class="breadcrumb-item active" aria-current="page">Citas</li>
    </ol>
</nav>
@endsection

@section('content')
    <!-- calendar Wrapper  -->
	
	<div class="col-12 col-sm-12">
		<div class="content-body">
			<div class="row">
				<div class="col-md-8">
					<section class="search-bar-wrapper">
						<div class="search-bar">
							<!-- {!! Form::open(['url'=>['citas/find'], 'method'=>'get']) !!} -->
							<fieldset class="search-input form-group position-relative">
								{!! Form::text('search', request()->input('search'), ['class'=>'form-control rounded-right form-control-lg shadow pl-2', 'placeholder'=>'Buscar','autofocus','autocomplete'=>'off', 'disabled']) !!}
								<button class="btn btn-primary search-btn rounded" type="submit">
									<!-- <span class="d-none d-sm-block">Buscar</span> -->
									<!-- <i class="bx bx-search d-block d-sm-none"></i> -->
								</button>
							</fieldset>
							<!-- {!! Form::close() !!} -->
						</div>
					</section>
				</div>
				<div class="col-md-4">
					@if(auth()->user()->rol->create)
						<a href="/citas/create" class="btn btn-outline-primary btn-lg btn-block">Crear</a>
					@endif
				</div>

			</div>
		</div>
	</div>



<div class="row">

@foreach($tipocitas as $tipo)

	  <div class="col-md-3">
		<div class="card text-center">
			<div class="card-content">
				<div class="card-body">
					<div class="badge-circle badge-circle-lg badge-circle-light-info mx-auto my-1">
						<i class="bx bx-file font-medium-5"></i>
					</div>
					<p class="text-muted mb-0 line-ellipsis"></strong> {{ $tipo->name }}</p>
					<br> 
					</h5>

                    <a href="/citas/detallecitasver/{{ $tipo->id}}/2">
					<h5 class="mb-0"> <i class="bx bxs-copy"> </i> Agendadas:
					{{ $tipo->mis_citas($tipo->id)->where('id_estado',2)->count()}}
					</h5>
                    </a>

                    <hr>

                    <a href="/citas/detallecitasver/{{ $tipo->id}}/1">
					<h5 class="mb-0"> <i class="bx bxs-copy"> </i> Solicitadas:
					{{ $tipo->mis_citas($tipo->id)->where('id_estado',1)->count()}}
					</h5>
                    </a>


				</div>
                
						<!-- <div class="col-xl-12 col-12 justify-content-center">    

						<a href="/citas/detallecitas/{{ $tipo->id}}"  class="btn btn-icon btn-primary glow mr-1 mb-1"><i class="bx bx-export"></i> Ver</a>
						
						</div> -->

				<!-- <div class="card-footer">
					<p class="text-muted mb-0 line-ellipsis"><small>Proxima cita {{ date('d-m-Y', strtotime($tipo->updated_at ))}}</small></p>
				</div> -->
			</div>
		</div>
	</div>
@endforeach
	
</div>



<!-- <div class="calendar-wrapper position-relative" style="max-height: 600px"> -->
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
<link rel="stylesheet" type="text/css" href="{{ mix('/css/vendor/swiper.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ mix('/css/vendor/calendar/calendars/tui-time-picker.css') }}">
<link rel="stylesheet" type="text/css" href="{{ mix('/css/vendor/calendar/calendars/tui-date-picker.css') }}">
<link rel="stylesheet" type="text/css" href="{{ mix('/css/vendor/calendar/calendars/tui-calendar.min.css') }}">

@endsection

@section('css_page')
<link rel="stylesheet" type="text/css" href="{{ mix('/css/page/search.css') }}">
<link rel="stylesheet" type="text/css" href="{{ mix('/css/page/swiper.css') }}">

<link rel="stylesheet" type="text/css" href="{{ mix('/css/page/calendar/app-calendar.css') }}">
@endsection

@section('css_custom')
<link rel="stylesheet" type="text/css" href="{{ mix('/css/custom/daterangepicker.css') }}">
@endsection

@section('js_vendor')

<script src="{{ mix('/js/vendor/tui-code-snippet.min.js') }}"></script>
<script src="{{ mix('/js/vendor/tui-dom.js') }}"></script>
<script src="{{ mix('/js/vendor/tui-time-picker.min.js') }}"></script>
<script src="{{ mix('/js/vendor/tui-date-picker.min.js') }}"></script>
<script src="{{ mix('/js/vendor/moment.min.js') }}"></script>
<script src="{{ mix('/js/vendor/chance.min.js') }}"></script>
<script src="{{ mix('/js/vendor/tui-calendar.min.js') }}"></script>

@endsection


@section('js_custom')
<script src="{{ mix('/js/custom/moment.min.js') }}"></script>
<script src="{{ mix('/js/custom/daterangepicker.js') }}"></script>

<script>
$(function() {
    $('#fecha_agendada').daterangepicker({
		singleDatePicker: true,
		opens: 'center',
		minDate: moment(),
		applyButtonClasses: "applyBtn btn btn-success",
    	cancelClass: "cancelBtn btn btn-danger",
		locale: {
			format: ('YYYY/MM/DD'),
    }
  });
});
</script>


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
<script src="/js/page/calendar/app-calendars.js"></script>

<script>

    $(document).ready(function(){
        updateTramite();
    });

    function updateTramite(){
        $("select[name='search'] > option").remove();
        var cont = 0;
        var referencia_id = $("select[name='referencia_id']").val();

    if(referencia_id == 1){ //relleno estados
                $("select[name='search']").append($("<option/>", {'text':'Sin Notificar', 'value':0}));
                $("select[name='search']").append($("<option/>", {'text':'Notificadas', 'value':1}));
                    cont += 1;

    }else if(referencia_id == 2){
                 $("select[name='search']").append($("<option/>", {'text':'Finalizada', 'value':1}));
                $("select[name='search']").append($("<option/>", {'text':'Sin Finalizar', 'value':0}));
                    cont += 1;

      }

        if (cont < 1) {
         $("select[name='search']").append($("<option/>", {'text':'No hay Registros', 'value':null}));
        }
    }

</script>
@endsection