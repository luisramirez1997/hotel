@extends('admin.index')

@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb rounded-pill">
        <li class="breadcrumb-item"><a href="/"><i class="bx bx-home"></i></a></li>

		<li class="breadcrumb-item"><a href="/citatorios">Citatorios</a></li>
		<li class="breadcrumb-item active" aria-current="page">Creando Citatorio tipo:  {{ $tipo->name }}</li>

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
							{!! Form::open(['url'=>['citatorios/find'], 'method'=>'get']) !!}
							<fieldset class="search-input form-group position-relative">
								{!! Form::text('search',null, ['class'=>'form-control rounded-right form-control-lg shadow pl-2', 'placeholder'=>'Buscar','autofocus','autocomplete'=>'off', 'disabled']) !!}
								<!-- <button class="btn btn-primary search-btn rounded" type="submit">
									<span class="d-none d-sm-block">Buscar</span>
									<i class="bx bx-search d-block d-sm-none"></i>
								</button> -->
							</fieldset>
                            
                              {!! Form::hidden('id_tipo', $tipo->id ) !!}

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


<!-- modal  para filtrar los citatorios -->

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
                                                      {!! Form::open(['url'=>['/citatorios/find' ], 'method'=>'get']) !!}
                                                      {!! Form::hidden('estado',1) !!}
                                                      {!! Form::hidden('tipo',$tipo->id) !!}
                                               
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



<div class="row">



@forelse($proyectos as $proyecto)
                                <a href="/proyectos/individual/{{ $proyecto->id}}">

                                <div class="col-md-3"   data-toggle="tooltip" title="Ver Diligencia {{ $proyecto->name }}">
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
                                                Asignado a : {!! resolutor_asignado2($proyecto->id) !!}
                                                </p>

                                                <hr>
                                                <strong>
                                                <p class="text-muted"> {{ $proyecto->Historico->last()->estado->name }}
                                               <br> Actualizado  por: {{ $proyecto->Historico->last()->user->name }}</p></strong> 

                                                 <hr>
                                                </a>

                                                    <!-- condicional para revisar si ya se notifico esta diligencia de proyecto_subsanar o no  -->
                                                        
                                                    @if($proyecto->tipo_modelo == 1)

                                                        @if( contar_notificaciones($proyecto->id) >= 1 )

                                                        <p style="font-size: smaller;">
                                                        <h3 class="text-secondary" style="text-align: center; margin-top: 15;">Observación Notificada</h3>                                             
                                                        <P class="text-secondary" style="text-align: center; margin-top: 15;"> {{ $proyecto->ver_notificaciones->created_at  }}  </P>
                                                        
                                                        </p>

                                                        @else

                                                        <h3 class="text-warning" style="text-align: center; margin-top: 15;">Observación No Notificada</h3>         

                                                        <a href="/citatorios/notificacion_subsanar/{{$proyecto->id}}" >
                                                            Notificar Observación
                                                        </a><p></p>
                                                        
                                                        @endif
                                                    @endif



                                                                <p style="font-size: smaller;">
                                                                    {{ $proyecto->Historico->last()->estado->description }} 
                                                                    <br>
                                                                    *{{ $proyecto->Historico->last()->created_at->diffForHumans() }}
                                                                </p>

                                                <!-- este es de correccion osea observacion xq el tipo modelo es subsanar -->
                                                @if($tipo->id == 1)

                                             


                                                                <hr>
                                                                <a href="/citatorios/subsanar/{{ $proyecto->id}}"  target="blank" class="btn btn-outline-primary btn-lg btn-block">
                                                                Obtener Citatorio</a>
                                                                <hr>
                                                             
                                                       
                                                        <!-- 10 de observado/subsanacion -->
                                                        @if(proyectEstado($proyecto->referencia) == 10 ) 
                                                       <a href="/proyectos/observacion/{{ $proyecto->id}}" target="blank" class="btn btn-primary">
                                                       DILIGENCIA SUBSANADA
                                                        </a>
                                                        @else
                                                       
                                                        @endif


                                                     <!-- este tipo modelo es de retiro -->

                                                @elseif($tipo->id == 2)
                                            

                                                    <a href="/citatorios/retirar/{{ $proyecto->id}}"target="blank" class="btn btn-outline-primary btn-lg btn-block">CITATORIO RETIRO</a>
                                                    <hr>
                                                            @if(proyectEstado($proyecto->referencia) == 10 ) 
                                                         
                                                                 <a href="/proyectos/resuelto/{{ $proyecto->id}}" target="blank" class="btn btn-primary">
                                                                 DILIGENCIA RESUELTA</a>


                                                            @elseif(proyectEstado($proyecto->referencia) == 13)

                                                            
                                                            <a href="/proyectos/oposicion/{{ $proyecto->id}}" target="blank" class="btn btn-primary">
                                                                 DILIGENCIA OPOSICION</a>

                    

                                                                @endif

                          
                                                @endif


                                            </div>
                                            

                                        </div>
                                    </div>
                                 </div>
                                 </a>

                    @empty
                    <h1>Sin Proyectos</h1>
                    @endforelse
           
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


$(document).ready(function(){
    updateTramite();
});

function updateTramite(){
    $("select[name='search'] > option").remove();
    var cont = 0;
    var referencia_id = $("select[name='referencia_id']").val();


        if(referencia_id == 1){ // citatorios segun estado
            $("select[name='search']").append($("<option/>", {'text':'Subsanación Notificada', 'value':1}));
            $("select[name='search']").append($("<option/>", {'text':'Subsanación Sin Notificar', 'value':0}));
                cont += 1;
            }





    if (cont < 1) {
     $("select[name='search']").append($("<option/>", {'text':'No hay Registros', 'value':null}));
    }
}

</script>
<script src="/acciones/proyectos.js"></script>

@endsection