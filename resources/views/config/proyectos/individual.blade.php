@extends('admin.index')

@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb rounded-pill">
        <li class="breadcrumb-item"><a href="/"><i class="bx bx-home"></i></a></li>
		<li class="breadcrumb-item active"><a href="/proyectos"> Proyectos </a></li>
		<li class="breadcrumb-item active" aria-current="page">Detalle {{ $proyecto->referencia }}</li>

    </ol>
</nav>
@endsection

@section('content')

<section class="page-user-profile">
    <div class="row">
        <div class="col-12">
            <!-- user profile heading section start -->

            
            <div class="card">
                <div class="card-content ">
                    <!-- user profile nav tabs start -->
                    <div class="card-body">
                        <ul class="nav nav-tabs border-bottom-0 mb-0" role="tablist">
                            <li class="nav-item pb-0">
                                <a class=" nav-link d-flex px-1 active" id="feed-tab" href="/citas/detalleunico/{{ $proyecto->cita->id}}"aria-controls="feed" role="tab" aria-selected="true">
                                    <i class="bx bxs-coupon"></i>
                                    
                                    <span class="d-none d-md-block">
                                        Este proyecto fue creado a partir de la cita  #{{ $proyecto->cita->numero_referencia }} y asignado 
                                        a
                                        <b>{!! resolutor_asignado2($proyecto->id) !!}</b> y
                                        <b>{!! calidad_asignado2($proyecto->id) !!}</b>

                                    </span>



                                </a>
                            </li>
                        </ul>
                    </div>
                    <!-- user profile nav tabs ends -->
                </div>
            </div>

            <!-- user profile heading section ends -->
                <!-- user profile content section start -->
                <div class="row">
                    <!-- user profile nav tabs content start -->
                    <div class="col-lg-9">
                        <div class="tab-content">
                            <div class="tab-pane active" id="feed" aria-labelledby="feed-tab" role="tabpanel">
                                <!-- user profile nav tabs feed start -->
                                <div class="row">
                                    <!-- user profile nav tabs feed left section start -->
                                    <div class="col-lg-4">

                                                         <!-- condicional de card semaforo -->
                                              @if(historicoproyecto($proyecto->cita->id))

                                                        <div class="alert" style="color: black; background: {!! color($proyecto->referencia) !!};" role="alert">

                                                        <h4 class="alert-heading"> Dias trabajados: {!!fechainicio($proyecto->referencia) !!}</h4>
                                                             <p class="mb-0 blink"> 
                                                                     <strong>Este proyecto fue creado y asignado el:
                                                                         
                                                                     </strong>	{{ asueto($proyecto->created_at) }} a las  {{ hora($proyecto->created_at) }} 
                                                             </p>

                                                            <hr>
                                                        </div>

                                                @endif



                                                        <!-- fin de semaforo -->


                                        <!-- user profile nav tabs feed left section info card start -->
                                        <div class="card">                                                      
                                            <div class="card-content">
                                                <div class="card-body">
                                                    <h5 class="card-title mb-1">Información</h5>
                                                    <ul class="list-unstyled mb-0">
                                                        <li class="d-flex align-items-center mb-25">
                                                            <i class="bx bx-user mr-50 cursor-pointer"></i>
                                                            <span> {{ $proyecto->cita->nombre_interesado }}</span>
                                                        </li>
                                                        <li class="d-flex align-items-center mb-25">
                                                            <i class="bx bx-mail-send mr-50 cursor-pointer"></i> 
                                                            <span>{{ $proyecto->cita->correo_user }}</span>
                                                        </li>
                                                        <li class="d-flex align-items-center mb-25">
                                                            <i class="bx bx-phone mr-50 cursor-pointer"></i> 
                                                            <span>{{ $proyecto->cita->telefono }}</span>
                                                        </li>
                                                       
                                                    </ul>

                                                    <hr> 
                                                <h5 class="card-title mb-1">Costo </h5>

                                                    <ul class="list-unstyled mb-0">
                                                        <li class="d-flex align-items-center mb-25">
                                                            <span> PRECIO A PAGAR : {!! $proyecto->costo()  !!}</span>
                                                        </li>
                                                        </ul>

                                                        <li class="d-flex align-items-center mb-25">
                                                            <i class="bx bxs-coupon mr-50 cursor-pointer"></i> 
                                                            <span>{{ $proyecto->pgr ?  'PGR HABILITADO' : 'NO PGR'  }}</span>
                                                        </li>

                                                        <li class="d-flex align-items-center mb-25">
                                                            <i class="bx bx-terminal mr-50 cursor-pointer"></i> 
                                                            <span>Urgencia: {{ $proyecto->tipo_urgencia->name  }}</span>
                                                        </li>
                                                        
                                                  

                                                        <hr> 
                                                <h5 class="card-title mb-1">Notario </h5>
                                                    <ul class="list-unstyled mb-0">
                                                        <li class="d-flex align-items-center mb-25">
                                                            <span>{{ $proyecto->cita->nombre_notario }}</span>
                                                        </li>
                                                        </ul>

                                                        
                                                        <hr> 
                                                <h5 class="card-title mb-1">Tipo de Modelo </h5>
                                                    <ul class="list-unstyled mb-0">
                                                        <li class="d-flex align-items-center mb-25">
                                                            <span>{!! $proyecto->tipo_modelo() !!}</span>
                                                        </li>
                                                        </ul>

                                                </div>
                                            </div>
                                        </div>

                                        <!-- aca validamos que ya calidad y sra sindica valido o haya 
                                                    excepcion enviando el tipo 1 que es de notificacion  -->
                                                    @if(auth()->user()->id_rol <>  5)
                                                    {!!  $proyecto->notificacion_subsanar() !!} 
                                                    {!!  $proyecto->citatorio_retirar() !!} 
                                                    <br>
                                                    @endif
                   
   

                                        <div class="card">
                                            <div class="card-content">
                                                <div class="card-body">
                                                    <h5 class="card-title mb-1">Diligencia {{ $proyecto->referencia }}</h5>
                                              
                                                    <ul class="list-unstyled mb-0">
                                                        <li class="d-flex align-items-center mb-25">
                                                        <span>{{ $proyecto->name }}
                                                            <br> 
                                                            <span>{{ $proyecto->description }}  </span>

                                                        </li>
                                                    </ul>


                                                    <hr>


                                                    <div class="card" style="padding: 0; margin: 0;">
                                                        <div class="card-header" style="padding: 0;">
                                                                <h5 class="card-title my-1">Adjuntos</h5>
                                                                <a class="heading-elements-toggle">
                                                                    <i class="bx bx-dots-vertical font-medium-3"></i>
                                                                </a>
                                                                <div class="heading-elements">
                                                                    <ul class="list-inline mb-0">
                                                                        <li>
                                                                            <a data-action="collapse">
                                                                                <i class="bx bx-chevron-down"></i>
                                                                            </a>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                            </div>

                                                       

                                                        <div class="card-content collapse">
                                                            <div class="card-body" style="padding: 0;">
                                                            @forelse($adjuntos as $documento)                        
                                                                <a target="_blank" data-toggle="tooltip" title="DESCARGAR" href="/archivos/{{ $documento->archivo }}">{{ $documento->archivo }}</a>
                                                                <p>{{ $documento->description }}</p>
                                                                <!-- verifico que solo los admins y notificador puedan eliminar los adjuntos -->
                                                                    @if ( auth()->user()->id_rol == 1 || auth()->user()->id_rol == 2  || auth()->user()->id_rol == 3 )
                                                                <a href="/documentos/delete_archivo/{{$documento->id}}"  data-toggle="tooltip" title="BORRAR" class="btn btn-icon rounded-circle btn-danger mr-1 mb-1">
                                                                    <i class="bx bx-x"></i>
                                                                </a>
                                                                     @endif
                                                            <hr>
                                                            <br>
                                                            @empty

                                                            <ul class="list-unstyled mb-0">
                                                                <li class="d-flex align-items-center mb-25">
                                                                    <span style="text-align: center;" >Sin Adjuntos</span>
                                                                </li>
                                                            </ul>

                                                            @endforelse
                                                            </div>
                                                        </div>
                                                    </div>


                                                    <div class="card" style="padding: 0; margin: 0;">
                                                        <div class="card-header" style="padding: 0;">
                                                                <h5 class="card-title my-1">Partidas</h5>
                                                                <a class="heading-elements-toggle">
                                                                    <i class="bx bx-dots-vertical font-medium-3"></i>
                                                                </a>
                                                                <div class="heading-elements">
                                                                    <ul class="list-inline mb-0">
                                                                        <li>
                                                                            <a data-action="collapse">
                                                                                <i class="bx bx-chevron-down"></i>
                                                                            </a>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                            </div>

                                                       

                                                        <div class="card-content collapse">
                                                            <div class="card-body" style="padding: 0;">
                                                            @forelse($partidas as $value)                                                    
                                                            <table>
                                                                <tbody>
                                                                   
                                                                
                                                                <tr>
                                                                        <td> <span style="text-align: left;" ><b>Tipo:</b></span></td>
                                                                        <td><span style="font-size:small;text-align: center;" >{{ $value->principal ? 'Principal' : 'Secundaria' }}</span></td>
                                                                        
                                                                </tr>
                                                                    
                                                                    <tr>
                                                                        <td> <span style="text-align: left;" ><b>Nombre:</b></span></td>
                                                                        <td><span style="font-size:small;text-align: center;" >{{ $value->nombre_segun_partida }}</span></td>
                                                                        
                                                                    </tr>
                                                                    <tr>
                                                                        <td> <span style="text-align: left;" ><b>Libro:</b></span></td>
                                                                        <td><span style="font-size:small;text-align: center;" > {{ $value->libro }}</span></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td> <span style="text-align: left;" ><b>Folio:</b></span></td>
                                                                        <td><span style="font-size:small;text-align: center;" > {{ $value->folio }}</span></td>
           
                                                                    </tr>
                                                                    <tr>
                                                                        <td> <span style="text-align: left;" ><b>Año:</b></span></td>
                                                                        <td><span style="font-size:small;text-align: center;" > {{ $value->anio }}</span></td>
                                                                    </tr>
                                                                </tbody>

                                                            </table>    
                                                            <p style="font-size:small;font-style:italic"> {{ $value->description }}</p>

                                                            <br>
                                                            @empty

                                                            <ul class="list-unstyled mb-0">
                                                                <li class="d-flex align-items-center mb-25">
                                                                    <span style="text-align: center;" >Sin Partidas</span>
                                                                </li>
                                                            </ul>

                                                            @endforelse
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>

                                                    
                                        @if(auth()->user()->id_rol == 1 || auth()->user()->id_rol == 2 )                                                                    
                                        <div class="card">
                                            <div class="card-content">
                                                <div class="card-body">
                                                <p class="mb-0"> 
                                                            <strong>Resolutores Disponibles:</strong>	
                                                            </p>
                                                            <br>
                                                         {!! Form::select('id_resolutor',$resolutores,null,['class'=>'form-control','id'=>'id_resolutor']) !!}
                                                             <a href="#" type="submit" onclick="asignar_resolutor({{ $proyecto->id }})" class="btn btn-block btn-success mt-2" >Asignar</a>
                                                                                                                
                                                        <hr>

                                                        <p class="mb-0"> 
                                                            <strong>Calidad Disponibles:</strong>	
                                                            </p>
                                                            <br>
                                                         {!! Form::select('id_calidad',$calidades,null,['class'=>'form-control','id'=>'id_calidad']) !!}
                                                             <a href="#" type="submit" onclick="asignar_calidad({{ $proyecto->id }})" class="btn btn-block btn-success mt-2" >Asignar</a>
                                                                                                                
                                                        <hr>
                                                           
                                               </div>
                                            </div>
                                        </div>
                                        @endif



                                        <!-- user profile nav tabs feed left section trending card ends -->
                                    </div>
                                    <!-- user profile nav tabs feed left section ends -->
                                    <!-- user profile nav tabs feed middle section start -->
                                    <div class="col-lg-8">
                                        <!-- user profile nav tabs feed middle section post card start -->

                                        
                                        <div class="card">
                                            <div class="card-content">
                                                <div class="card-body">
                                                    
                                                    <div class="tab-content pl-0">
                                                        <div class="tab-pane active" id="user-status" aria-labelledby="user-status-tab" role="tabpanel">
                                                            <div class="row">
                                                                <div class="col-12">
                                                                    

                                                                    <br><br>                  	   
                                                                                

                                                                    {!! Form::textarea('comentario',null,['class'=>'form-control border-0 shadow-none','id'=>'comentario', 'cols'=>'3','rows'=>'3','placeholder'=>'Agregar Comentario']) !!}
                                                                
                                                                        <hr>
                                                                        <div class="col-12 d-flex justify-content-end ">
                                                                                    <a href="#" type="submit" class="btn btn-primary" onclick="observacion({{ $proyecto->id }})">Registrar Comentario</a>
                                                                                </div>
                

                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!-- user profile middle section blogpost nav tabs card ends -->
                                                </div>
                                            </div>
                                        </div>
                                        <!-- user profile nav tabs feed middle section post card ends -->
                                        <!-- user profile nav tabs feed middle section user-4 card starts -->
                                        <div class="card" style="margin-bottom: 0!important;">
                                            <div id="comments">
                                                <div class="card-content">
                                                @if(count($comentarios) > 0)
                                                <div class="card-body" style="padding-bottom: 0!important;;padding-left: 10px; padding-right: 10px; padding-top: 10px;">                                                    
                                                    <div class="tab-content pl-0">
                                                        <div class="tab-pane active" id="user-status" aria-labelledby="user-status-tab" role="tabpanel">
                                                            <div class="row">
                                                                <div class="col-12">

                                                                <section class="chat-window-wrapper">

                                                                <div class="card chat-wrapper shadow-none">
                                                                    <div class="card-content">
                                                                        <div class="card-body chat-container" style="background-color:#f1f1f1;background-image: none;">
                                                                            <div class="chat-content">
                                                                            <?php $user = 0 ?>
                                                                                <!-- chat card start -->
                                                                                    @foreach($comentarios as $comentario)
                                                                                        <div class="chat-content">
                                                                                        
                                                                                            @if($comentario->user->id == auth()->user()->id)
        
                                                                                                
                                                                                                    <div class="chat-avatar">                                                              
                                                                                                        <h6 class="mb-0 text-bold-500">Tú</h6>                                                                                                 
                                                                                                    </div>

                                                                                                <br>     
                                                                            
                                                                                                <div class="chat">                                                                
                                                                                                    <div class="chat-body">
                                                                                                        <div class="chat-message">
                                                                                                            <p>{{ $comentario->description }}</p>
                                                                                                            <span class="chat-time">{{ $comentario->created_at->diffForHumans() }}</span>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>                                                                             
            
                                                                                            @else                                                                      
                                                                                            
                                                                                                <div class="chat chat-left">
                            
                                                                                                    <div class="chat-avatar">
                                                                                                    
                                                                                                        <div class="d-inline-block mt-25">
                                                                                                            <h6 class="mb-0 text-bold-500">{{ $comentario->user->name}}</h6>                                                                        
                                                                                                        </div>
                                                                                                    
                                                                                                    </div>
                                                                                                    <br>                                                                        
                                                                                        
                                                                                                    <div class="chat-body">
                                                                                                        <div class="chat-message">
                                                                                                            <p>{{ $comentario->description}}</p>                                                                                    
                                                                                                            <span class="chat-time" style="text-align: right;">{{ $comentario->created_at->diffForHumans() }}</span>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>                 
                        
                                                                                            @endif
                                                                                            <?php $user = $comentario->user->id ?>
                                                                                        </div> 
                                                                                    @endforeach
                                                                                </div>
                                                
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                        
                                                        
                                                        <!-- chat card ends -->                                            
                                                    </section>
                                            
                                            
                                                                </div>
                                            
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                            @endif
                                                </div>
                                            </div>
                                        </div>
                                        <!-- user profile nav tabs feed middle section user-4 card ends -->
                                    </div>
                                    <!-- user profile nav tabs feed middle section ends -->
                                </div>
                                <!-- user profile nav tabs feed ends -->
                            </div>
                        </div>
                    </div>
                    <!-- user profile nav tabs content ends -->
                    <!-- user profile right side content start -->
                    <div class="col-lg-3">
                        <div class="card example-1 scrollbar-deep-purple bordered-deep-purple thin">

                                <div class="card-header">
                                    <h4 class="card-title">
                                        Historico
                                    </h4>
                                </div>
                                <div class="card-content">
                                    <div class="card-body">
                                        <ul class="widget-timeline mb-0">
                                          
                                        @forelse($historicos as $historico)
                                          <li class="timeline-items timeline-icon-primary active">
                                                <div class="timeline-time">{{ date('d-m-Y', strtotime($historico->created_at))}}</div>
                                                <h6 class="timeline-title">{{ $historico->estado->name }}</h6>
                                                <div class="timeline-content">
                                                <p class="timeline-text">{{ $historico->created_at->diffForHumans() }} por 
                                                    <strong>{{ $historico->user->name }}</strong> </p>
                                                </div>
                                            </li>
                                        @empty
                                       
                                        <p class="mb-0"> <strong>  Sin Recibir aun</strong></p>
                                        

                                        @endforelse
                                           
                                        </ul>

                                    </div>
                                </div>
                        </div>


                        <!-- user profile right side content birthday card start -->
                        <div class="card">
                            <div class="card-content">
                                <div class="card-body">
                                              
                                {!! Form::open(['url'=>['proyectos/estado'], 'method'=>'post']) !!}
                                                {!! Form::hidden('id_proyecto', $proyecto->id ) !!}

                                                
                                                <!-- botones de diligencia segun estado del proyect -->
        
       

                                                @if(auth()->user()->id_rol <> 4 )
                                                <hr>
                                                       
                                                    <label for="id_servicio">Estado</label>
                                                    <div class="position-relative has-icon-left">
                                                        {!! Form::select('id_estado',$estados,$proyecto->Historico->last()->estado->id,['class'=>'form-control','id'=>'id_estado','id'=>'basicSelect']) !!}
                                                        <div class="form-control-position">
                                                            <i class="bx bx-user-circle"></i>
                                                        </div>
                                                    </div>

                                                    <div class="col-12 d-flex justify-content-end ">
                                                    <button type="submit" class="btn btn-block btn-secondary mt-2" >Guardar</button>
                                                    </div>

                                                        {!! Form::close() !!}	

                                                  @else
                                                  <h5 class="card-title mb-1">Estado actual:</h5>
                                                    <div class="user-profile-event">
                                                        <div class="d-flex align-items-center">
                                                            <i class="cursor-pointer bx bx-radio-circle-marked text-red mr-25"></i>
                                                            <small>{{ $proyecto->Historico->last()->estado->name }}</small>
                                                        </div>
                                                        <!-- user profile likes avatar ends -->
                                                    </div>

                                                    
                                                  @endif


                                                 

                                                {!! Form::hidden('id_cita', $proyecto->id_cita ) !!}


                                               
                                                    @if(auth()->user()->id_rol == 1 || auth()->user()->id_rol == 2 )                           
                                               

                                                            @if($proyecto->status == 0)
                                                            <H4 style="color:red">PROYECTO ANULADO</H4>
                                                         
                                                            @endif

                                                            @if($proyecto->Historico()->count() <= 3)
                                                             <a href="#" type="submit" onclick="eliminar3({{ $proyecto->id }})" class="btn btn-block btn-outline-danger mt-2" >Eliminar</a>
                                                            @endif

                                                            <!-- este else es para los que no son administradores  -->
                                                         @else 
                                                            @if($proyecto->status == 0)
                                                            <H4 style="color:red">PROYECTO ANULADO</H4>
                                                            @endif
                                                    @endif
                                 

                                                        <!-- habilitamos que solo admins y notificador puedan cambiar el pgr y urgencia
                                                            deje alos notificadores porque ellos son los que reciben la documentacion y el pagare -->
                                                        @if(in_array (auth()->user()->id_rol ,[1,2,3]))
                                                        <hr>
                                                        <a href="#" type="submit" onclick="pgr({{ $proyecto->id }})" class="btn btn-block btn-outline-secondary mt-2" >
                                                        {!! $proyecto->pgr() !!} </a>
                                                        <br>

                                                        <label for="id_urgencia">Urgencia del Proyecto</label>

                                                        <div class="position-relative has-icon-left">
                                                            {!! Form::select('id_urgencia',$urgencias,$proyecto->id_tipourgencia,['class'=>'form-control','id'=>'id_urgencia']) !!}
                                                            <div class="col-12 d-flex justify-content-end ">

                                                                <a href="#" type="submit" onclick="urgencia({{ $proyecto->id }})" class="btn btn-block btn-secondary mt-2" >Cambiar</a>
                                                            {!! Form::close() !!}	

                                                            </div>

                                                            <div class="form-control-position">
                                                                <i class="bx bx-user-circle"></i>
                                                            </div>
                                                        </div>

                                                        
                                                        @endif 
                                                     <br><hr>

                                                    <!-- @if(in_array (auth()->user()->id_rol ,[1,2,5]))

                                                                                <div class="card">
                                                                                <div class="card-header" style="padding: 0;">
                                                                                        <h5 class="card-title my-1">Modelos</h5>
                                                                                        <a class="heading-elements-toggle">
                                                                                            <i class="bx bx-dots-vertical font-medium-3"></i>
                                                                                        </a>
                                                                                        <div class="heading-elements">
                                                                                            <ul class="list-inline mb-0">
                                                                                                <li>
                                                                                                    <a data-action="collapse">
                                                                                                        <i class="bx bx-chevron-down"></i>
                                                                                                    </a>
                                                                                                </li>
                                                                                            </ul>
                                                                                        </div>
                                                                                    </div>

                                                                                <div class="card-content collapse">
                                                                                    <div class="card-body" >


                                                                    <a href="/proyectos/observar/{{ $proyecto->id}}" target="blank" class="btn btn-block btn btn-outline-primary">
                                                                    Modelo de resolución Observado
                                                                    </a> 

                                                                    <a href="/proyectos/resuelto/{{ $proyecto->id}}" target="blank" class="btn btn-block btn btn-outline-primary">
                                                                    Modelo de resolución Resuelto
                                                                    </a>   

                                                                    <a href="/proyectos/oposicion/{{ $proyecto->id}}" target="blank" class="btn btn-block btn btn-outline-primary">
                                                                    Modelo de resolución de Oposición
                                                                    </a>

                                                    @endif -->


                                                            </div>
                                                        </div>
                                                    </div>
                                             
                                                    <!-- este  form closees para evitar error  -->
                                                    {!! Form::close() !!}	

                                                    <a class="btn btn-block btn-secondary mt-2" href="#"  data-toggle="modal" data-target="#solicitud" type="submit">
                                                    Enviar Solicitud</a>


                                                    <!-- este if es para que solo admins y resolutores puedan cambiar el tipo de modelo -->
                                                    @if(in_array (auth()->user()->id_rol ,[1,2,5]))
                                                            {!! Form::open(['url'=>['proyectos/tipo_modelo'], 'method'=>'post']) !!}
                                                                {!! Form::hidden('id_proyecto', $proyecto->id ) !!}

                                                                        <hr>
                                                                            
                                                                            <label for="id_servicio">Tipo de Modelo</label>
                                                                            <div class="position-relative has-icon-left">
                                                                                {!! Form::select('tipo_modelo',$tipos_modelo,$proyecto->tipo_modelo,['class'=>'form-control','id'=>'tipo_modelo','id'=>'basicSelect']) !!}
                                                                                <div class="form-control-position">
                                                                                    <i class="bx bx-user-circle"></i>
                                                                                </div>
                                                                            </div>

                                                                            <div class="col-12 d-flex justify-content-end ">
                                                                            <button type="submit" class="btn btn-block btn-secondary mt-2" >Guardar</button>

                                                                    

                                                                            </div>
                                                            
                                                            {!! Form::close() !!}	
                                                           
                                                                    {!! $proyecto->modelo() !!}

                                                    @endif



                            </div>
                        </div>


                        
          
                        <!-- user profile right side content birthday card ends -->
                        

                    </div>

                    
                    <!-- user profile right side content ends -->
                </div>
                <!-- user profile content section start -->
            </div>
        </div>

  
    </section>

            <!-- modal para añadir partida a cita -->
            <div class="modal fade text-left" id="solicitud"  role="dialog" aria-labelledby="myModalLabel1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-scrollable" role="document">
                                    <div class="modal-content">

                                                      <div class="modal-header">
                                                          <h3 class="modal-title" id="myModalLabel1">Añadiendo Solicitud</h3>
                                                          <button type="button" class="close rounded-pill" data-dismiss="modal" aria-label="Close">
                                                              <i class="bx bx-x"></i>
                                                          </button>
                                                      </div>
                                                 <div class="modal-body">
                                                      {!! Form::open(['url'=>['/proyectos/solicitud' ], 'method'=>'POST']) !!}
                                                      {!! Form::hidden('id_proyecto', $proyecto->id) !!}
                                               

                                                                                <!-- validamos que solo admins puedan cambiar la soliciutdes  -->
                                                        <div class="col-md-6 form-group ">
                                                                <label for="tipo">Tipo de Solicitud</label>
                                                                
                                                                        <select data-placeholder="Select a state..." name="tipo" class="select2-icons form-control" id="tipo">

                                                                                <option value="0" >Cambio de Urgencia</option>
                                                                                <option value="1">Envio de Notificación</option>

                                                                        </select>

                                                          
                                                        </div>
                                
													<div class="col-md-12 form-group ">
														<label for="description">Breve Nota</label>
														<div class="position-relative has-icon-left">
															{!! Form::textarea('description',null,['class'=>'form-control','id'=>'description', 'cols'=>'3','rows'=>'3','placeholder'=>'Breve nota', 'required']) !!}
															<div class="form-control-position">
																<i class="bx bx-list-ul" id="view-icon"></i>
															</div>
														</div>
														@error('description')
														<p class="text-danger">{{ $message }}</p>
														@enderror
													</div>


										

												<div class="modal-footer">
																<button type="submit" class="btn btn-primary ml-1">
																	<i class="bx bx-check d-block d-sm-none"></i>
																	<span class="d-none d-sm-block">Guardar</span>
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


 





@endsection
@section('css_vendor')
<link rel="stylesheet" type="text/css" href="{{ mix('/css/vendor/swiper.min.css') }}">
<!-- ahi guardo el css demi scroll bar -->
<link rel="stylesheet" type="text/css" href="/acciones/css/scrollbar.css">



@endsection

@section('css_page')
<link rel="stylesheet" type="text/css" href="{{ mix('/css/page/search.css') }}">
<link rel="stylesheet" type="text/css" href="{{ mix('/css/page/swiper.css') }}">
<link rel="stylesheet" type="text/css" href="{{ mix('/css/page/app-chat.css') }}">
<style>
    @-webkit-keyframes blinker {
  from {opacity: 5.0;}
  to {opacity: 0.0;}
}
.blink{
	text-decoration: blink;
	-webkit-animation-name: blinker;
	-webkit-animation-duration: 1.5s;
	-webkit-animation-iteration-count:infinite;
	-webkit-animation-timing-function:ease-in-out;
	-webkit-animation-direction: alternate;
}
</style>
@endsection

@section('js_page')
<script src="{{ mix('/js/page/swiper.min.js') }}"></script>
<script src="{{ mix('/js/page/app-chat.js') }}"></script>
@endsection

@section('js_custom')
<script>
    var token = '{{csrf_token()}}';
    var id_cita = '{{$proyecto->id_cita}}';
    var id_proyecto = '{{$proyecto->id}}';
    var referencia_tramite = '{{$proyecto->referencia}}';

    
    
</script>


<script src="{{ mix('/js/custom/page-search.js') }}"></script>
<script src="/acciones/proyectounico.js"></script>

@endsection