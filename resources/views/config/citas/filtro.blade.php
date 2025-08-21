@extends('admin.index')

@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb rounded-pill">
        <li class="breadcrumb-item"><a href="/"><i class="bx bx-home"></i></a></li>
		<li class="breadcrumb-item active" aria-current="page"><a href="/citas">Citas</a></li>
		

    </ol>
</nav>
@endsection

@section('content')
<div class="row">
	<div class="col-12 col-sm-12">
		<div class="content-body">
			<div class="row">
				<div class="col-md-8">
					<section class="search-bar-wrapper">
						<div class="search-bar">
							{!! Form::open(['url'=>['citas/find'], 'method'=>'get']) !!}
							<fieldset class="search-input form-group position-relative">
								{!! Form::text('search',request()->input('search'), ['class'=>'form-control rounded-right form-control-lg shadow pl-2', 'placeholder'=>'Buscar','autofocus','autocomplete'=>'off']) !!}
								<button class="btn btn-primary search-btn rounded" type="submit">
									<span class="d-none d-sm-block">Buscar</span>
									<i class="bx bx-search d-block d-sm-none"></i>
								</button>
							</fieldset>
							{!! Form::close() !!}
						</div>
					</section>
				</div>
				<div class="col-md-4">
                                <a href="#"  data-toggle="modal" data-target="#busqueda" type="submit" class="btn btn-outline-primary btn-lg btn-block">
                                  <span class="d-none d-sm-block">Busqueda Avanzada</span>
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
						<th>Creado por</th>
						<th>Asignado a</th>
						<th>Descripcion</th>
						<th>Estado</th>
						<th>Ver</th>
						<th>Acciones</th>
					</tr>
				</thead>
				<tbody>
					@foreach($proyectos as $proyecto)
					<tr style="height: 0px">
						<td class="text-bold-600">{{ $proyecto->name }} <br> <p style="font-size: smaller;">{{ $proyecto->referencia }}</p>  </td>

						<td class="text-bold-600">{{ $proyecto->created_by->name }}</td>
						<td class="text-bold-600">{!! resolutor_asignado2($proyecto->id) !!}</td>
						<td class="text-bold-600">{{ $proyecto->description }}</td>

						<td class="text-bold-600">{{ $proyecto->Historico->last()->estado->name }} por {{ $proyecto->Historico->last()->user->name }}
						<br>
						<p style="font-size: smaller;">
						{{ $proyecto->Historico->last()->estado->description }} 
						<br>
						*{{ $proyecto->Historico->last()->created_at->diffForHumans() }}
						</p>

						</td>

						

						<td>					
                            <div class="invoice-action">
                                <a href="/proyectos/individual/{{ $proyecto->id}}" class="invoice-action-view mr-1">
                                    <i class="bx bx-show-alt"></i>
                                </a>
                            </div>
                        </td>
						<td>{!! $proyecto->actions() !!}</td>
					</tr>
					@endforeach
				</tbody>
			</table>
		</div>
		<!-- datatable ends -->
	</div>
	{{ $proyectos->appends(request()->input())->links() }}
</section>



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
<script src="/acciones/proyectos.js"></script>

<script>

				var JsonEstados = {!! json_encode($estados->toArray()) !!};
				var JsonResolutores = {!! json_encode($resolutores->toArray()) !!};

				$(document).ready(function(){
					updateTramite();
				});

				function updateTramite(){
					$("select[name='search'] > option").remove();
					var cont = 0;
					var referencia_id = $("select[name='referencia_id']").val();

          if(referencia_id == 1){ //relleno estados
					$.each(JsonEstados, function(i, estado){
							$("select[name='search']").append($("<option/>", {'text':estado.name, 'value':estado.id}));
								cont += 1;
					});

          }else if(referencia_id == 2){
			$.each(JsonResolutores, function(i, user){
							$("select[name='search']").append($("<option/>", {'text':user.name, 'value':user.id}));
								cont += 1;
					});
		  }
      

					if (cont < 1) {
					 $("select[name='search']").append($("<option/>", {'text':'No hay Registros', 'value':null}));
					}
				}

			</script>


@endsection