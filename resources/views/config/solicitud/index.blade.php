@extends('admin.index')

@section('breadcrumb')
<nav aria-label="breadcrumb">
	<ol class="breadcrumb rounded-pill">
		<li class="breadcrumb-item"><a href="/"><i class="bx bx-home"></i></a></li>
		<li class="breadcrumb-item active" aria-current="page">Solicitudes</li>
	</ol>
</nav>
@endsection

@section('content')
<div class="row">
	<div class="col-12 col-sm-12">
		<div class="content-body">
			<div class="row">

				@if(auth()->user()->id_rol == 1)
				<div class="col-md-10">
					<section class="search-bar-wrapper">
						<div class="search-bar">
							{!! Form::open(['url'=>['solicitudes/find'], 'method'=>'get']) !!}
							<fieldset class="search-input form-group position-relative">
								{!! Form::text('search', request()->input('search'), ['class'=>'form-control rounded-right form-control-lg shadow pl-2', 'placeholder'=>'Buscar','autofocus','autocomplete'=>'off']) !!}
								<button class="btn btn-primary search-btn rounded" type="submit">
									<span class="d-none d-sm-block">Buscar</span>
									<i class="bx bx-search d-block d-sm-none"></i>
								</button>
							</fieldset>
							{!! Form::close() !!}
						</div>
					</section>
				</div>

				<div class="col-md-2">
                                <a href="#"  data-toggle="modal" data-target="#busqueda" type="submit" class="btn btn-outline-primary btn-lg btn-block">
                                  <span class="d-none d-sm-block">Filtrar</span>
                                </a>
                </div>

					@endif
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
						<th>Datos</th>
						
						<th>Descripción</th>
						<th>Validado Por</th>


											
						<th>Estado</th>
						<th>Acciones</th>

					</tr>
				</thead>
				<tbody>
					@foreach($solicitudes as $solicitud)
					<tr style="height: 0px">


						<td class="text-bold-1200">
						<a href="/proyectos/individual/{{ $solicitud->id_proyecto }}">
							 <strong>Cita:	 {{ $solicitud->proyecto->cita->numero_referencia }} <br>
									Proyecto:	 {{ $solicitud->proyecto->referencia }} <br>
								{!! $solicitud->tipo() !!}

									</a>
										</strong>

							</td>

						
						<td class="text-bold-1200">
							 <strong>	Usuario: {{ $solicitud->operador->name }} </strong> <br>
								{{ $solicitud->description }}
								
								{{ $solicitud->created_at->diffForHumans()  }}

						</td>

							
						<td class="text-bold-1200">
							 <strong>{{ $solicitud->validador ? $solicitud->validador->name : 'Sin Validar' }} </strong> <br>
							 <br>
							 {{ $solicitud->updated_at->diffForHumans()  }}

						</td>
	
	

						
						<td>{!! $solicitud->status() !!}</td>
						<td>{!! $solicitud->actions() !!}</td>


					</tr>
					@endforeach
				</tbody>
			</table>
		</div>
		<!-- datatable ends -->
	</div>
	{{ $solicitudes->appends(request()->input())->links() }}
</section>





<!-- modal admin y super admin -->

<div class="modal fade text-left" id="busqueda"  role="dialog" aria-labelledby="myModalLabel1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-scrollable" role="document">
                               <div class="modal-content">

                                                      <div class="modal-header">
                                                          <h3 class="modal-title" id="myModalLabel1">Selecciona un tipo de busqueda</h3>
                                                          <button type="button" class="close rounded-pill" data-dismiss="modal" aria-label="Close">
                                                              <i class="bx bx-x"></i>
                                                          </button>
                                                      </div>
                                        <div class="modal-body">
                                                      {!! Form::open(['url'=>['/solicitudes/find' ], 'method'=>'get']) !!}
                                                      {!! Form::hidden('estado',1) !!}
                                               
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
                                                
                                                    {!! Form::select('search',[],null,['class'=>'form-control', 'id'=>'search']) !!}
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

@section('js_page')
<script src="{{ mix('/js/page/swiper.min.js') }}"></script>
@endsection

@section('js_custom')
<script src="{{ mix('/js/custom/page-search.js') }}"></script>
<script src="/acciones/solicitud.js"></script>


<script>


$(document).ready(function(){
	updateTramite();
});

function updateTramite(){
	console.log(12312)
	$("select[name='search'] > option").remove();
	var cont = 0;
	var referencia_id = $("select[name='referencia_id']").val();

		if(referencia_id == 1){ //relleno estados
					$("select[name='search']").append($("<option/>", {'text':'Resueltas', 'value':1}));
					$("select[name='search']").append($("<option/>", {'text':'Sin Resolver', 'value':0}));
						cont += 1;

		}

if (cont < 1) {
	 $("select[name='search']").append($("<option/>", {'text':'No hay Registros', 'value':null}));
	}

}

</script>


@endsection