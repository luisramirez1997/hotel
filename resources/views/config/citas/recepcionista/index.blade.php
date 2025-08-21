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
				<div class="col-md-6">
					<section class="search-bar-wrapper">
						<div class="search-bar">
							<!-- {!! Form::open(['url'=>['citas/find'], 'method'=>'get']) !!} -->
							<fieldset class="search-input form-group position-relative">
								{!! Form::text('search', null, ['class'=>'form-control rounded-right form-control-lg shadow pl-2', 'placeholder'=>'Buscar','autofocus','autocomplete'=>'off', 'disabled']) !!}
								<button class="btn btn-primary search-btn rounded" type="submit">
									<!-- <span class="d-none d-sm-block">Buscar</span> -->
									<i class="bx bx-search d-block d-sm-none"></i>
								</button>
							</fieldset>
							<!-- {!! Form::close() !!} -->
						</div>
					</section>
				</div>
				<div class="col-md-2">
					@if(auth()->user()->rol->create)
						<a href="/citas/create" class="btn btn-outline-primary btn-lg btn-block">Crear</a>
					@endif
				</div>

				<div class="col-md-2">
                                <a href="#"  data-toggle="modal" data-target="#busqueda" type="submit" class="btn btn-outline-primary btn-lg btn-block">
                                  <span class="d-none d-sm-block">Buscar Fecha</span>
                                </a>
                </div>

                <div class="col-md-2">
                                <a href="#"  data-toggle="modal" data-target="#notificadas" type="submit" class="btn btn-outline-primary btn-lg btn-block">
                                  <span class="d-none d-sm-block">Filtrar</span>
                                </a>
                </div>

			</div>
		</div>
	</div>
</div>





<section id="table-success">
	<div class="card">
		<!-- datatable start -->
		<div class="table-responsive">
			<table id="table-extended-success" class="table mb-0">
				<thead>
					<tr>
						<th>Referencia</th>
						<th>Solicitante</th>
						<th>Cita</th>
						<th>Notificación</th>
						<th>Estado</th>
						<th>Ver</th>
						<th>Acciones</th>
					</tr>
				</thead>
				<tbody>
        @foreach($citas as $cita)
					<tr style="height: 0px">

						<td class="text-bold-600">{{ $cita->numero_referencia }} <br> <small>Tramites: {{ $cita->tramites->count() }}   </small> </td>
						

						<td class="text-bold-600">{{ $cita->correo_user }} <br> Telefono: {{ $cita->telefono }}</td>
						<td class="text-bold-600">{{ $cita->tipo_cita->name }}

						<br> <small> {!!filtro($cita->id) ? filtro($cita->id)->fecha_agendada : 'Sin agendar' !!} </small>

						</td>
						<td>{!! $cita->notificacion() !!}</td>

						<td class="text-bold-600">{{ $cita->estados->name }} {!! $cita->pagada() !!} </td>
						<td>					
                            <div class="invoice-action">
                                <a href="/citas/detalleunico/{{ $cita->id}}" class="invoice-action-view mr-1">
                                    <i class="bx bx-show-alt"></i>
                                </a>
                            </div>
                        </td>
						<td>{!! $cita->actions() !!}</td>
					</tr>
					@endforeach
          {{ $citas->appends(request()->input())->links() }}

          @foreach($citas_secundarias as $cita)
					<tr style="height: 0px">
						<td class="text-bold-600">{{ $cita->numero_referencia }} <br> <small>Tramites: {{ $cita->tramites ? $cita->tramites->count() : 0 }}   </small> </td>
						<td class="text-bold-600">Correo: {{ $cita->correo_user ? $cita->correo_user : $cita->proyecto->cita->correo_user }}
							 <br> Telefono: {{ $cita->telefono ? $cita->telefono : $cita->proyecto->cita->telefono }}</td>
						<td class="text-bold-600">{{ $cita->tipo_cita->name }} <br> -> {{ $cita->description  }} </td>
						<td>{!! $cita->notificacion() !!}</td>

						<td class="text-bold-600">{{ $cita->estados->name }} {!! $cita->pagada() !!} </td>
                          
						<td>{!! $cita->verlo() !!}</td>
						<td>{!! $cita->actions() !!}</td>
					</tr>
					@endforeach
				</tbody>
			</table>
</section>

{{ $citas_secundarias->appends(request()->input())->links() }}




<!-- modal -->
  <!-- MODAL PARTE -->
  
  <div class="modal fade text-left" id="busqueda"  role="dialog" aria-labelledby="myModalLabel1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-scrollable" role="document">
                               <div class="modal-content">

                                                      <div class="modal-header">
                                                          <h3 class="modal-title" id="myModalLabel1">Filtro por fecha</h3>
                                                          <button type="button" class="close rounded-pill" data-dismiss="modal" aria-label="Close">
                                                              <i class="bx bx-x"></i>
                                                          </button>
                                                      </div>
                                        <div class="modal-body">
                                                      {!! Form::open(['url'=>['/citas/filtro' ], 'method'=>'get']) !!}


                                               
                                              <label for="referencia_id">Inicio</label>
                                                <div class="position-relative has-icon-left">
                                                {!! Form::date('inicio',null,['class'=>'form-control','id'=>'name','placeholder'=>'FECHA','required']) !!}

                                                  <div class="form-control-position">
                                                    <i class='bx bx-calendar-check'></i>
                                                  </div>
                                                </div>    

												<br>

                                              <label for="titulo">Fin</label>
                                                <div class="position-relative has-icon-left">
                                                {!! Form::date('fin',null,['class'=>'form-control','id'=>'name','placeholder'=>'FECHA','required']) !!}
                                                <div class="form-control-position">
                                                    <i class='bx bx-calendar-check'></i>
                                                  </div>
                                                </div>




                                        </div>

                                    <div class="modal-footer">
                                                      <button type="submit" class="btn btn-primary ml-1">
                                                          <i class="bx bx-check d-block d-sm-none"></i>
                                                          <span class="d-none d-sm-block">Buscar</span>
                                                      </button>

                                                      <button type="button" class="btn btn-light-secondary" data-dismiss="modal">
                                                          <i class="bx bx-x d-block d-sm-none"></i>
                                                          <span class="d-none d-sm-block">Cancelar</span>
                                                      </button>
                                                      
                                                    {!! Form::close() !!}
                                    </div>                                                                
                              </div>
                            </div>
                              
	</div>


	<!-- otro modal para notificadas -->
	<div class="modal fade text-left" id="notificadas"  role="dialog" aria-labelledby="myModalLabel1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-scrollable" role="document">
                               <div class="modal-content">

                                                      <div class="modal-header">
                                                          <h3 class="modal-title" id="myModalLabel1">Selecciona opción</h3>
                                                          <button type="button" class="close rounded-pill" data-dismiss="modal" aria-label="Close">
                                                              <i class="bx bx-x"></i>
                                                          </button>
                                                      </div>
                                        <div class="modal-body">
                                                      {!! Form::open(['url'=>['/citas/filtro' ], 'method'=>'get']) !!}
                                                      {!! Form::hidden('estado',3) !!}


                                                      <label for="referencia_id">Referencias</label>
                                                <div class="position-relative has-icon-left">
                                                {!! Form::select('referencia_id',$referencias,null,['class'=>'form-control', 'OnChange'=>'updateTramite()']) !!}
                                                  <div class="form-control-position">
                                                    <i class="bx bx-user-circle"></i>
                                                  </div>
                                                </div>    
											                        	<br>
                                              <label for="titulo">Titulo</label>
                                                <div class="position-relative has-icon-left">
                                                
                                                    {!! Form::select('search',[],null,['class'=>'form-control select', 'id'=>'search']) !!}
                                                </div>


                                        </div>

                                    <div class="modal-footer">
                                                      <button type="submit" class="btn btn-primary ml-1">
                                                          <i class="bx bx-check d-block d-sm-none"></i>
                                                          <span class="d-none d-sm-block">Buscar</span>
                                                      </button>

                                                      <button type="button" class="btn btn-light-secondary" data-dismiss="modal">
                                                          <i class="bx bx-x d-block d-sm-none"></i>
                                                          <span class="d-none d-sm-block">Cancelar</span>
                                                      </button>
                                                      
                                                    {!! Form::close() !!}
                                    </div>                                                                
                              </div>
                            </div>
                              
	</div>


<!-- fin modal -->


@endsection
@section('css_vendor')
<link rel="stylesheet" type="text/css" href="{{ mix('/css/vendor/swiper.min.css') }}">

@endsection

@section('css_page')
<link rel="stylesheet" type="text/css" href="{{ mix('/css/page/search.css') }}">
<link rel="stylesheet" type="text/css" href="{{ mix('/css/page/swiper.css') }}">
@endsection

@section('css_custom')
<link rel="stylesheet" type="text/css" href="{{ mix('/css/custom/daterangepicker.css') }}">
@endsection



@section('js_page')
<script src="{{ mix('/js/page/swiper.min.js') }}"></script>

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


<script src="{{ mix('/js/custom/page-search.js') }}"></script>
<script src="/acciones/citas.js"></script>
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