@extends('admin.index')

@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb rounded-pill">
        <li class="breadcrumb-item"><a href="/"><i class="bx bx-home"></i></a></li>
		<li class="breadcrumb-item active" aria-current="page"><a href="/proyectos">Proyectos</a></li>
		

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
							{!! Form::open(['url'=>['proyectos/find'], 'method'=>'get']) !!}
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
                                  <span class="d-none d-sm-block">Filtrar</span>
                                </a>
                </div>
			</div>
		</div>
	</div>
</div>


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
                                                      {!! Form::open(['url'=>['/proyectos/find2' ], 'method'=>'get']) !!}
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
                                                
                                                    {!! Form::select('search',[],null,['class'=>'form-control select2', 'id'=>'search']) !!}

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



<div class="row">



					@foreach($proyectos as $proyecto)
                                <a href="/proyectos/individual/{{ $proyecto->id}}">

                                <div class="col-md-3"  data-toggle="tooltip" title="Ver Diligencia {{ $proyecto->name }}">
                                    <div class="card text-center">
                                        <div class="card-content">
                                            <div class="card-body">
                                                <div class="badge-circle badge-circle-lg badge-circle-light-info mx-auto my-1">
                                                    <i class="bx bx-file font-medium-5"></i>
                                                </div>
                                                <h5 class="mb-0"> <i class="bx bxs-copy"> </i> {{ $proyecto->referencia }} </h5>


                                                <p class="text-muted mb-0 line-ellipsis style="font-size: smaller;>
                                                {{ $proyecto->description }}
                                                <br>
                                                Asignado a {!! resolutor_asignado2($proyecto->id) !!}
                                                      <br>
                                                y                                    
                                               <b>{!! calidad_asignado2($proyecto->id) !!}</b>

                                                </p>

                                                <hr>
                                                <strong>
                                                <p class="text-muted mb-0 line-ellipsis"> {{ $proyecto->Historico->last()->estado->name }}
                                               <br> Actualizado  por: {{ $proyecto->Historico->last()->user->name }}</p></strong> 



                                                 <br>

                                                 {!! $proyecto->validacion() !!}

                                                 <hr>

                                                </a>

                                                <p style="font-size: smaller;">
                                                {{ $proyecto->Historico->last()->estado->description }} 
                                                <br>
                                                *{{ $proyecto->Historico->last()->created_at->diffForHumans() }}
                                                </p>
                                                <hr>
                                                
                                                <div class="dropdown">
                                                                    <span class="bx bx-dots-vertical-rounded font-medium-3 dropdown-toggle nav-hide-arrow cursor-pointer" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" role="menu"></span>
                                                                        <div class="dropdown-menu dropdown-menu-right" id="items">

                                                        <a class="dropdown-item" href="/proyectos/edit/{{ $proyecto->id }}">
                                                                                <i class="bx bx-edit-alt mr-1" ></i>Editar
                                                        </a>

                                                </div>
                                                </div>


                                            </div>
                                            

                                        </div>
                                    </div>
                                 </div>
                                 </a>

                    @endforeach
           
					</div>
					{{ $proyectos->appends(request()->input())->links() }}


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
				var JsonAdmins = {!! json_encode($admins->toArray()) !!};
				var JsonUrgencias = {!! json_encode($tipo_urgencias->toArray()) !!};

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

        }else if(referencia_id == 2){ //resolutores
			$.each(JsonResolutores, function(i, user){
							$("select[name='search']").append($("<option/>", {'text':user.name, 'value':user.id}));
								cont += 1;
					});
		  }else if(referencia_id == 3){ //urgencias 
			$.each(JsonUrgencias, function(i, urgencia){
							$("select[name='search']").append($("<option/>", {'text':urgencia.name, 'value':urgencia.id}));
								cont += 1;
					});
        }else if(referencia_id == 4){ //users calidad
			$.each(JsonAdmins, function(i, user){
							$("select[name='search']").append($("<option/>", {'text':user.name, 'value':user.id}));
								cont += 1;
					});
		  }else if(referencia_id == 5){ // proyecto validado
              $("select[name='search']").append($("<option/>", {'text':'Proyecto Observado', 'value':0}));
							$("select[name='search']").append($("<option/>", {'text':'Proyecto Validado', 'value':1}));
              $("select[name='search']").append($("<option/>", {'text':'Proyectos sin Validar',  'value':2}));

								cont += 1;
		  }
      




					if (cont < 1) {
					 $("select[name='search']").append($("<option/>", {'text':'No hay Registros', 'value':null}));
					}
				}

		</script>


@endsection